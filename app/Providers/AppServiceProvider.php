<?php

namespace App\Providers;

use App\Models\User;
use App\Support\GoogleCalendarCredentials;
use App\Tiles\BelgianTrains\ResilientIRailApi;
use Livewire\Livewire;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Broadcast;
use App\Tiles\Climate\ClimateTileComponent;
use App\Tiles\Statistics\GitHubTileComponent;
use App\Tiles\CookieClub\CookieClubTileComponent;
use App\Tiles\Officient\OfficientTileComponent;
use App\Livewire\ProductAnalyticsScreenComponent;
use App\Livewire\ScreenConditionCheckerComponent;
use App\Tiles\NowPlaying\NowPlayingTileComponent;
use App\Tiles\OhDear\OhDearMessagesTileComponent;
use App\Tiles\Statistics\StatisticsTileComponent;
use App\Tiles\TeamMember\TeamMemberTileComponent;
use Spatie\OhDearUptimeTile\OhDearUptimeTileComponent;
use Spatie\BelgianTrainsTile\IRailApi;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(IRailApi::class, ResilientIRailApi::class);
    }

    public function boot(): void
    {
        OhDearUptimeTileComponent::showTile(fn (array $downSites) => count($downSites));

        Livewire::component('team-member-tile', TeamMemberTileComponent::class);
        Livewire::component('statistics-tile', StatisticsTileComponent::class);
        Livewire::component('github-tile', GitHubTileComponent::class);
        Livewire::component('product-analytics-screen', ProductAnalyticsScreenComponent::class);
        Livewire::component('screen-condition-checker', ScreenConditionCheckerComponent::class);
        Livewire::component('now-playing-tile', NowPlayingTileComponent::class);
        Livewire::component('officient-tile', OfficientTileComponent::class);
        Livewire::component('oh-dear-messages-tile', OhDearMessagesTileComponent::class);
        Livewire::component('climate-tile', ClimateTileComponent::class);
        Livewire::component('cookie-club-tile', CookieClubTileComponent::class);

        Broadcast::routes();

        Broadcast::channel('dashboard', function (User $user) {
            return true;
        });

        app(GoogleCalendarCredentials::class)->writeFromEnvironment();
    }
}
