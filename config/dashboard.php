<?php

use App\Dashboard\Conditions\NowPlayingScreenCondition;

return [
    /*
     * The dashboard supports these themes:
     *
     * - light: always use light mode
     * - dark: always use dark mode
     * - device: follow the OS preference for determining light or dark mode
     * - auto: use light mode when the sun is up, dark mode when the sun is down
     */
    'theme' => 'auto',

    /*
     * When the dashboard uses the `auto` theme, these coordinates will be used
     * to determine whether the sun is up or down
     */
    'auto_theme_location' => [
        'lat' => 51.260197,
        'lng' => 4.402771,
    ],

    /*
     * ISO-8601 weekday number, using the configured timezone.
     * Monday = 1, Sunday = 7.
     */
    'weekplanning' => [
        'day_of_week' => (int) env('WEEKPLANNING_DAY_OF_WEEK', 1),
        'start_time' => env('WEEKPLANNING_START_TIME', '12:00'),
        'end_time' => env('WEEKPLANNING_END_TIME', '12:15'),
        'timezone' => env('WEEKPLANNING_TIMEZONE', 'Europe/Brussels'),
    ],

    /*
     * Tiles only fetch fresh data on these days and hours, so the app can
     * hibernate at night and in the weekend. These are cron fields because
     * Laravel Cloud wakes the app based on the cron expressions alone:
     * filters like `between()` would still wake it every minute.
     *
     * The hours are in UTC, not Brussels time. Laravel Cloud converts the
     * expressions to UTC only once, at deploy time, so Brussels hours would
     * drift by an hour after every DST change until the next deploy. Each
     * window is one hour wider than the Brussels window it has to cover, so it
     * covers it both in summer (UTC+2) and in winter (UTC+1).
     *
     * Days: Monday = 1, Friday = 5.
     * Hours: 4-20 covers 06:00 until 21:59 in Brussels
     * (06:00 until 22:59 in summer, 05:00 until 21:59 in winter).
     * Office hours: 6-16 covers 08:00 until 17:59 in Brussels
     * (08:00 until 18:59 in summer, 07:00 until 17:59 in winter).
     */
    'fetch_window' => [
        'days' => '1-5',
        'hours' => '4-20',
        'office_hours' => '6-16',
        'timezone' => 'UTC',
    ],

    'default_duration_in_seconds' => 60,

    'screens' => [
        'main' => [
            'view' => 'dashboard.screens.main',
        ],
        'mailcoach' => [
            'view' => 'dashboard.screens.productAnalytics',
            'grid_columns' => 3,
            'grid_rows' => 20,
            'product' => [
                'name' => 'Mailcoach',
                'emoji' => '📯',
                'site_id' => 'GSENXMLW',
            ],
        ],
        'flare' => [
            'view' => 'dashboard.screens.productAnalytics',
            'grid_columns' => 3,
            'grid_rows' => 20,
            'product' => [
                'name' => 'Flare',
                'emoji' => '🎆',
                'site_id' => 'LBABKDJB',
            ],
        ],
        'spatie' => [
            'view' => 'dashboard.screens.productAnalytics',
            'grid_columns' => 3,
            'grid_rows' => 20,
            'product' => [
                'name' => 'Spatie',
                'emoji' => '🔵',
                'site_id' => 'OMNDKUTR',
            ],
        ],
        'there-there' => [
            'view' => 'dashboard.screens.productAnalytics',
            'grid_columns' => 3,
            'grid_rows' => 20,
            'product' => [
                'name' => 'There There',
                'emoji' => '🎫',
                'site_id' => 'UJQKGGUH',
            ],
        ],
        'now-playing' => [
            'url' => 'https://liveat.spatie.be/now-playing',
            'condition' => NowPlayingScreenCondition::class,
        ],
        'youtube' => [
            'url' => 'https://www.youtube.com/embed/2wYtJwDkKIk?autoplay=1&mute=1&loop=1&playlist=2wYtJwDkKIk',
            'load_when_active' => true,
        ],
    ],

    'schedule' => [
        [
            'screen' => 'main',
            'duration_in_seconds' => 90,
        ],
        [
            'screen' => 'now-playing',
            'duration_in_seconds' => 60,
        ],
        [
            'screen' => 'youtube',
            'duration_in_seconds' => 60,
        ],
        /* Statistics screens are temporarily out of rotation.
        [
            'screen' => 'mailcoach',
            'duration_in_seconds' => 20,
        ],
        [
            'screen' => 'now-playing',
            'duration_in_seconds' => 60,
        ],
        [
            'screen' => 'flare',
            'duration_in_seconds' => 20,
        ],
        [
            'screen' => 'now-playing',
            'duration_in_seconds' => 60,
        ],
        [
            'screen' => 'spatie',
            'duration_in_seconds' => 20,
        ],
        [
            'screen' => 'now-playing',
            'duration_in_seconds' => 60,
        ],
        [
            'screen' => 'there-there',
            'duration_in_seconds' => 20,
        ],
        [
            'screen' => 'now-playing',
            'duration_in_seconds' => 60,
        ],
        */
    ],

    'tiles' => [
        'attendances' => [
            'emails' => [
                'sebastian@spatie.be',
                'freek@spatie.be',
                'alex@spatie.be',
                'ruben@spatie.be',
                'rias@spatie.be',
                'jef@spatie.be',
                'wouter@spatie.be',
                'niels@spatie.be',
                'tim@spatie.be',
            ],
            'keywords' => [
                'home' => ['thuis', 'verlof', 'ziek'],
                'office' => ['kantoor'],
            ],
            'missingKeywordMeansAtOffice' => false,
        ],

        'calendar' => [
            'ids' => [env('GOOGLE_CALENDAR_ID')],
            'refresh_interval_in_seconds' => 900,
        ],

        'twitter' => [
            'configurations' => [
                'default' => [
                    'consumer_key' => env('TWITTER_CONSUMER_KEY'),
                    'consumer_secret' => env('TWITTER_CONSUMER_SECRET'),
                    'access_token' => env('TWITTER_ACCESS_TOKEN'),
                    'access_token_secret' => env('TWITTER_ACCESS_TOKEN_SECRET'),
                    'listen_for' => ['spatie.be', '@spatie_be', 'github.com/spatie'],
                ],
            ],
        ],

        'velo' => [
            'stations' => explode(',', env('VELO_STATIONS', '')),
        ],

        'belgian_trains' => [
            'connections' => [
                [
                    'departure' => 'Antwerpen-Centraal',
                    'destination' => 'Gent-Dampoort',
                    'label' => 'Gent',
                ],
                [
                    'departure' => 'Antwerpen-Centraal',
                    'destination' => 'Noorderkempen (Brecht)',
                    'label' => 'Brecht',
                ],
                [
                    'departure' => 'Antwerpen-Berchem',
                    'destination' => 'Puurs',
                    'label' => 'Puurs',
                ],
            ],
        ],

        'officient' => [
            'wfh_keywords' => ['thuiswerk', 'thuis', 'home', 'wfh', 'work from home'],
        ],

        'time_weather' => [
            'open_weather_map_key' => env('OPEN_WEATHER_MAP_KEY'),
            'open_weather_map_city' => 'Antwerp',
            'buienradar_latitude' => env('BUIENRADAR_LATITUDE'),
            'buienradar_longitude' => env('BUIENRADAR_LONGITUDE'),
            'timezone' => 'Europe/Brussels',
        ],
    ],
];
