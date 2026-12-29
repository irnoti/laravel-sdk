<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Access key
    |--------------------------------------------------------------------------
    |
    | The per-account access key minted from the API keys page of your irnoti panel (irn_live_… for production,
    | irn_test_… for the free sandbox). Treat it like a password: never commit it, only read it from the environment.
    |
    */
    'key' => env('IRNOTI_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Base URL
    |--------------------------------------------------------------------------
    |
    | The root of the irnoti API without the "/v1" suffix (the client appends it). Override for a staging panel.
    |
    */
    'base_url' => env('IRNOTI_API_BASE_URL', 'https://api.irnoti.com'),

    /*
    |--------------------------------------------------------------------------
    | Timeout and retries
    |--------------------------------------------------------------------------
    |
    | Timeout in seconds for every call. `retries` are extra attempts (network errors and 5xx only for calls that are
    | safe to repeat, and a short 429 for any call); see docs/RELIABILITY.md.
    |
    */
    'timeout' => (int) env('IRNOTI_API_TIMEOUT', 15),
    'retries' => (int) env('IRNOTI_API_RETRIES', 1),

];
