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
        'url' => env('LARACARTE_POS_URL') ?: 'http://18.219.244.186:8080/api/v1',
        'catalog_url' => env('LARACARTE_POS_URL') ?: 'http://18.219.244.186:8080/api/v1',
        'token' => env('LARACARTE_POS_TOKEN') ?: '2|8vQAR6CgdDBV6RJtqbHsP6c2vDAMr480fZxC7mFd06af9ccf',
    ],

    'brew_bake' => [
        'activity_url' => env('BREW_BAKE_ACTIVITY_URL'),
        'token' => env('BREW_BAKE_API_TOKEN'),
    ],

    'quickbuy' => [
        'stream_url' => env('QUICKBUY_BASE_URL') ?: 'http://184.198.194.44/api/v1',
        'token' => env('QUICKBUY_TOKEN') ?: '4|6h318Ns4kDgEyfjv63Es9idlzo4A7JusffewGE50236e7837',
    ],

];
