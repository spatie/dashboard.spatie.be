<?php

namespace App\Tiles\Statistics\Commands;

use Illuminate\Console\Command;
use App\Services\GitHub\GitHubApi;
use App\Tiles\Statistics\StatisticsStore;

class FetchGitHubTotalsCommand extends Command
{
    protected $signature = 'dashboard:fetch-github-totals';

    protected $description = 'Fetch GitHub totals';

    public function handle(GitHubApi $gitHub): void
    {
        $this->info('Fetching GitHub totals');

        $userName = config('services.github.username');

        $repositories = $gitHub->fetchPublicRepositories($userName)->values()->collect();
        $stars = $repositories->sum('stargazers_count');
        $store = StatisticsStore::make();
        $store->setGitHubTotals(['stars' => $stars, 'contributors' => $store->gitHubContributors()]);

        $contributors = $repositories->sum(fn (array $repo): int => $gitHub->countContributors(
            $userName, $repo['name'], $repo['default_branch'],
        ));

        StatisticsStore::make()->setGitHubTotals(compact('stars', 'contributors'));

        $this->info('All done!');
    }
}
