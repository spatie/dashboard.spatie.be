<?php

namespace Tests\Feature\Tiles\Statistics;

use Tests\TestCase;
use Livewire\Livewire;
use App\Tiles\Statistics\StatisticsStore;
use App\Tiles\Statistics\GitHubTileComponent;
use Illuminate\Foundation\Testing\RefreshDatabase;

class GitHubTileComponentTest extends TestCase
{
    use RefreshDatabase;

    public function testItExcludesOpenPullRequestsFromTheIssueCount(): void
    {
        StatisticsStore::make()->setGitHubTotals(['issues' => 1250, 'pullRequests' => 16]);

        Livewire::test(GitHubTileComponent::class, ['position' => 'b1:c6'])
            ->assertSeeInOrder(['Open PRs', '16', 'Open issues', '1,234']);
    }

    public function testItDistinguishesMissingTotalsFromZero(): void
    {
        $tile = Livewire::test(GitHubTileComponent::class, ['position' => 'b1:c6'])
            ->assertSeeInOrder(['Open PRs', '—', 'Open issues', '—']);

        StatisticsStore::make()->setGitHubTotals(['issues' => 0, 'pullRequests' => 0]);

        $tile->call('$refresh')->assertSeeInOrder(['Open PRs', '0', 'Open issues', '0']);
    }
}
