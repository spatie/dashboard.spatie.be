<?php

namespace App\Tiles\Statistics\Commands;

use Illuminate\Console\Command;
use App\Services\GitHub\GitHubApi;
use App\Tiles\Statistics\StatisticsStore;

class FetchGitHubOpenCountsCommand extends Command
{
    protected $signature = 'dashboard:fetch-github-open-counts';

    protected $description = 'Fetch open pull request and issue counts for public repositories';

    public function handle(GitHubApi $gitHub): void
    {
        $organization = config('services.github.username');

        StatisticsStore::setGitHubOpenCounts(
            $gitHub->countOpenItems($organization, 'pr'),
            $gitHub->countOpenItems($organization, 'issue'),
        );
    }
}
