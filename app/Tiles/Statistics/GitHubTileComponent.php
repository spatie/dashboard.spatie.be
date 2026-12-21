<?php

namespace App\Tiles\Statistics;

use Illuminate\Contracts\View\View;
use Spatie\Dashboard\Components\BaseTileComponent;

class GitHubTileComponent extends BaseTileComponent
{
    public function render(): View
    {
        $store = StatisticsStore::make();

        return view('components.tiles.github', [
            'pullRequests' => $store->gitHubTotals() ? $store->gitHubPullRequests() : null,
            'issues' => $store->gitHubTotals() ? $store->gitHubIssues() : null,
        ]);
    }
}
