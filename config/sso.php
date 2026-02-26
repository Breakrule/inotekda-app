<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SSO Secret Key
    |--------------------------------------------------------------------------
    | Must match the Master Web's SSO_SECRET. Used to verify incoming JWT tokens.
    */
    'secret' => env('SSO_SECRET', 'change-this-to-a-random-64-char-string'),

    /*
    |--------------------------------------------------------------------------
    | Master Web URL
    |--------------------------------------------------------------------------
    | The URL of the Master Web portal for redirects.
    */
    'master_url' => env('SSO_MASTER_URL', 'http://kotabaru.site'),

    /*
    |--------------------------------------------------------------------------
    | This App's Slug
    |--------------------------------------------------------------------------
    | Must match the key in the Master Web's config/sso.php apps array.
    */
    'app_slug' => 'inotekda',
];
