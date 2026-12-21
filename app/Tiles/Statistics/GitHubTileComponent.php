<?php

namespace App\Tiles\Statistics;

use Illuminate\Contracts\View\View;
use Spatie\Dashboard\Components\BaseTileComponent;

class GitHubTileComponent extends BaseTileComponent
{
    public function render(): View
    {
        $counts = StatisticsStore::gitHubOpenCounts();

        return view('components.tiles.github', [
            'pullRequests' => $counts['pullRequests'] ?? null,
            'issues' => $counts['issues'] ?? null,
        ]);
    }
}
