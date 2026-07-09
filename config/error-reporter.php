<?php

return [
    'enabled' => env('ERROR_REPORTER_ENABLED', false),
    'driver' => env('ERROR_REPORTER_DRIVER', 'null'),
    'options' => json_decode(env('ERROR_REPORTER_OPTIONS', '{}'), true) ?: [],
    'throttle_seconds' => (int) env('ERROR_REPORTER_THROTTLE_SECONDS', 300),
];
