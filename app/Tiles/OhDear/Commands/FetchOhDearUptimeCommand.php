<?php

namespace App\Tiles\OhDear\Commands;

use App\Models\OhDearMessage;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Spatie\Dashboard\Models\Tile;

class FetchOhDearUptimeCommand extends Command
{
    protected $signature = 'dashboard:fetch-oh-dear-uptime';

    protected $description = 'Refresh Oh Dear downtime and clear recovered alerts';

    private const array AlertChecks = ['uptime', 'application_health', 'cron', 'lighthouse'];

    public function handle(): int
    {
        $token = config('services.oh_dear.token');

        if (! is_string($token) || trim($token) === '') {
            $this->error('No Oh Dear API token is configured.');

            return self::FAILURE;
        }

        $downSites = [];
        $successfulChecks = [];
        $page = 1;

        try {
            do {
                $response = Http::acceptJson()
                    ->withToken($token)
                    ->connectTimeout(5)
                    ->timeout(15)
                    ->withoutRedirecting()
                    ->get('https://ohdear.app/api/monitors', ['page' => ['number' => $page]])
                    ->throw();

                $payload = $response->json();

                $data = Validator::make(is_array($payload) && $response->successful() ? $payload : [], [
                    'data' => ['present', 'array', 'list'],
                    'data.*.url' => ['required', 'string'],
                    'data.*.checks' => ['present', 'array', 'list'],
                    'data.*.checks.*.type' => ['required', 'string'],
                    'data.*.checks.*.enabled' => ['required', 'boolean:strict'],
                    'data.*.checks.*.latest_run_ended_at' => ['nullable', 'date'],
                    'data.*.checks.*.latest_run_result' => [
                        'present',
                        'nullable',
                        Rule::in(['succeeded', 'failed', 'warning', 'pending', 'errored-or-timed-out']),
                    ],
                    'meta.current_page' => ['required', 'integer', Rule::in([$page])],
                    'meta.last_page' => ['required', 'integer', "min:{$page}"],
                ])->validate();

                foreach ($data['data'] as $monitor) {
                    foreach ($monitor['checks'] as $check) {
                        if ($check['type'] === 'uptime' && $check['enabled'] && $check['latest_run_result'] === 'failed') {
                            $downSites[] = $monitor['url'];
                        }

                        if (! $check['enabled'] || ! in_array($check['type'], self::AlertChecks, true)) {
                            continue;
                        }

                        if ($check['latest_run_result'] !== 'succeeded' || empty($check['latest_run_ended_at'])) {
                            continue;
                        }

                        $successfulChecks[$monitor['url']][$check['type']] = Carbon::parse($check['latest_run_ended_at'], 'UTC');
                    }
                }

                $page++;
            } while ($page <= $data['meta']['last_page']);
        } catch (ConnectionException|RequestException|ValidationException $exception) {
            Log::warning('Oh Dear uptime refresh failed; keeping existing downtime data.', [
                'reason' => $exception::class,
                'status' => $exception instanceof RequestException ? $exception->response->status() : null,
            ]);

            $this->error('Could not refresh Oh Dear uptime; keeping existing downtime data.');

            return self::FAILURE;
        }

        Tile::firstOrCreateForName('ohDearUptime')->putData('downSites', array_values(array_unique($downSites)));

        $this->clearRecoveredAlerts($successfulChecks);

        $this->comment('Oh Dear uptime updated and recovered alerts cleared.');

        return self::SUCCESS;
    }

    /** @param array<string, array<string, Carbon>> $successfulChecks */
    private function clearRecoveredAlerts(array $successfulChecks): void
    {
        if (! $successfulChecks) {
            return;
        }

        $recovered = OhDearMessage::query()
            ->whereIn('check_type', self::AlertChecks)
            ->orWhere('event_type', 'cronFailedNotification')
            ->get(['id', 'site', 'check_type', 'occurred_at', 'payload->monitor->url as monitor_url'])
            ->filter(function (OhDearMessage $message) use ($successfulChecks): bool {
                // Older cron failures only have the monitor URL in the webhook payload.
                $site = $message->site ?? $message->monitor_url;
                $checkType = $message->check_type ?: 'cron';
                $succeededAt = $successfulChecks[$site][$checkType] ?? null;

                return $succeededAt && $message->occurred_at->lte($succeededAt);
            });

        if ($recovered->isNotEmpty()) {
            OhDearMessage::query()->whereKey($recovered->modelKeys())->delete();
        }
    }
}
