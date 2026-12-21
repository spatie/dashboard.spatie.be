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

        $stars = 0;
        $defaultBranches = [];

        foreach ($gitHub->fetchPublicRepositories($userName) as $repo) {
            $stars += $repo['stargazers_count'];
            $defaultBranches[$repo['name']] = $repo['default_branch'];
        }

        $store = StatisticsStore::make();
        $store->setGitHubTotals(['stars' => $stars, 'contributors' => $store->gitHubContributors()]);

        $contributors = 0;

        foreach ($defaultBranches as $repoName => $defaultBranch) {
            $contributors += $gitHub->countContributors($userName, $repoName, $defaultBranch);
        }

        StatisticsStore::make()->setGitHubTotals(compact('stars', 'contributors'));

        $this->info('All done!');
    }
}
