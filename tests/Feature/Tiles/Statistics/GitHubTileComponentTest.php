<?php

namespace Tests\Feature\Tiles\Statistics;

use Tests\TestCase;
use Livewire\Livewire;
use App\Tiles\Statistics\StatisticsStore;
use App\Tiles\Statistics\GitHubTileComponent;
use App\Tiles\Statistics\StatisticsTileComponent;
use Illuminate\Foundation\Testing\RefreshDatabase;

class GitHubTileComponentTest extends TestCase
{
    use RefreshDatabase;

    public function testItExcludesOpenPullRequestsFromTheIssueCount(): void
    {
        StatisticsStore::setGitHubOpenCounts(16, 1234);
        StatisticsStore::make()->setGitHubTotals(['stars' => 50, 'contributors' => 9]);

        Livewire::test(GitHubTileComponent::class, ['position' => 'b1:c6'])
            ->assertSeeInOrder(['Open PRs', '16', 'Open issues', '1,234']);

        Livewire::test(StatisticsTileComponent::class, ['position' => 'c7:c15'])
            ->assertSeeInOrder(['Issues', '1 234', 'Pull Requests', '16']);
    }

    public function testItDistinguishesMissingTotalsFromZero(): void
    {
        $tile = Livewire::test(GitHubTileComponent::class, ['position' => 'b1:c6'])
            ->assertSeeInOrder(['Open PRs', '—', 'Open issues', '—']);

        StatisticsStore::setGitHubOpenCounts(0, 0);

        $tile->call('$refresh')->assertSeeInOrder(['Open PRs', '0', 'Open issues', '0']);
    }
}
