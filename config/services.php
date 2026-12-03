<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Stripe, Mailgun, SparkPost and others. This file provides a sane
    | default location for this type of information, allowing packages
    | to have a conventional place to find your various credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
    ],

    'ses' => [
        'key'    => env('SES_KEY'),
        'secret' => env('SES_SECRET'),
        'region' => 'us-east-1',
    ],

    'sparkpost' => [
        'secret' => env('SPARKPOST_SECRET'),
    ],

    'stripe' => [
        'model'  => App\User::class,
        'key'    => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Sales & inventory integrations
    |--------------------------------------------------------------------------
    */

    'laracarte' => [
        'url'         => env('LARACARTE_POS_URL'),
        'catalog_url' => env('LARACARTE_POS_CATALOG_URL')
            ?: (strpos((string) env('LARACARTE_POS_URL'), 'catalog') !== false
                ? env('LARACARTE_POS_URL')
                : 'http://18.219.244.186/pos-integration/catalog'),
        'token'       => env('LARACARTE_POS_TOKEN'),
    ],

    'brew_bake' => [
        'activity_url' => env('BREW_BAKE_ACTIVITY_URL'),
        'token'        => env('BREW_BAKE_API_TOKEN'),
    ],

];
