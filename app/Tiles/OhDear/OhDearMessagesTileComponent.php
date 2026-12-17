<?php

namespace App\Tiles\OhDear;

use App\Models\OhDearMessage;
use Illuminate\Contracts\View\View;
use Spatie\Dashboard\Components\BaseTileComponent;

class OhDearMessagesTileComponent extends BaseTileComponent
{
    public function render(): View
    {
        $messages = OhDearMessage::query()
            ->where('occurred_at', '>=', now()->subDay())
            ->select('id', 'severity', 'title', 'site', 'occurred_at')
            ->selectRaw('COUNT(*) OVER (PARTITION BY group_key) as message_count')
            ->selectRaw('ROW_NUMBER() OVER (PARTITION BY group_key ORDER BY occurred_at DESC, id DESC) as message_rank');

        $groups = OhDearMessage::query()
            ->fromSub($messages, 'messages')
            ->where('message_rank', 1)
            ->withCasts(['message_count' => 'integer'])
            ->orderByRaw("CASE WHEN severity = 'error' THEN 0 ELSE 1 END")
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (OhDearMessage $message) => [
                'severity' => $message->severity,
                'title' => $message->title,
                'site' => $message->site,
                'count' => $message->message_count,
                'latest_at' => $message->occurred_at,
            ]);

        return view('components.tiles.ohDearMessages', [
            'groups' => $groups,
        ]);
    }
}
