<?php

return [
    'api_key' => env('TERMII_API_KEY'),
    'sender_id' => env('TERMII_SENDER_ID'),
    'base_url' => env('TERMII_BASE_URL', 'https://v3.api.termii.com'),
    'channel' => env('TERMII_CHANNEL', 'generic'),
];
