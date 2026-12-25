<?php

return [
    /*
    |--------------------------------------------------------------------------
    | FixNear Application Configuration
    |--------------------------------------------------------------------------
    |
    | Environment variables are read here so the application remains
    | compatible with cached configuration.
    */

    'admin_email' => env('ADMIN_EMAIL', 'fixnearAdmin@fixnear.com'),
    'admin_password' => env('ADMIN_PASSWORD'),

    'display_timezone' => 'Africa/Cairo',

    'image_max_kb' => 2048,
    'image_mimes' => 'jpg,jpeg,png,webp',

    'per_page_default' => 10,
    'per_page_max' => 20,

    'home_latest_count' => 6,
];
