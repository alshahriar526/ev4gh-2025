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

    // New Year photo card admin pages (see App\Http\Middleware\NewYearCardAdmin)
    'nycard' => [
        // campaign: the home page popup and the header "New Year Card" button show between these dates
        'year' => (int) env('NYCARD_YEAR', 2027),
        'starts' => env('NYCARD_STARTS', '2026-12-20 00:00:00'),
        'ends' => env('NYCARD_ENDS', '2027-01-20 23:59:59'),
        'admin_user' => env('NYCARD_ADMIN_USER'),
        'admin_password' => env('NYCARD_ADMIN_PASSWORD'),
    ],

];
