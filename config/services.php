<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'github' => [
        'token' => env('GITHUB_TOKEN'),
        'hook_secret' => env('GITHUB_HOOK_SECRET'),
        'username' => env('GITHUB_USERNAME') ?: 'spatie',
    ],

    'last-fm' => [
        'api_key' => env('LAST_FM_API_KEY'),
        'users' => explode(',', env('LAST_FM_USERS') ?? ''),
    ],

    'packagist' => [
        'vendor' => env('PACKAGIST_VENDOR'),
    ],

    'slack' => [
        'app_token' => env('SLACK_APP_TOKEN'),
    ],

    'apple-music' => [
        'token' => env('APPLE_MUSIC_TOKEN'),
        'rias' => env('APPLE_MUSIC_RIAS'),
        'freek' => env('APPLE_MUSIC_FREEK'),
        'willem' => env('APPLE_MUSIC_WILLEM'),
    ],

    'fathom' => [
        'token' => env('FATHOM_API_TOKEN'),
    ],

    'spatie' => [
        'token' => env('SPATIE_API_TOKEN'),
    ],

    'climate' => [
        'token' => env('CLIMATE_API_TOKEN'),
    ],

    'cookie_club' => [
        'overview_url' => 'https://cookie-club.spatie.be/api/public/overview',
    ],

    'officient' => [
        'token' => env('OFFICIENT_API_TOKEN'),
    ],

    'oh_dear' => [
        'token' => env('OH_DEAR_API_TOKEN'),
    ],

];
