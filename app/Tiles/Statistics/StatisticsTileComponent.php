<?php

namespace App\Tiles\Statistics;

use Illuminate\Contracts\View\View;
use Spatie\Dashboard\Components\BaseTileComponent;

class StatisticsTileComponent extends BaseTileComponent
{
    public function render(): View
    {
        $statisticsStore = StatisticsStore::make();
        $counts = StatisticsStore::gitHubOpenCounts();

        return view('components.tiles.statistics', [
            'gitHubStars' => $statisticsStore->gitHubStars(),
            'gitHubContributors' => $statisticsStore->gitHubContributors(),
            'gitHubIssues' => $counts['issues'] ?? 0,
            'gitHubPullRequests' => $counts['pullRequests'] ?? 0,
            'packagistMonthly' => $statisticsStore->packagistMonthly(),
            'packagistTotal' => $statisticsStore->packagistTotal(),
        ]);
    }
}
