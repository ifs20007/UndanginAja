<?php

return [
    'provider' => env('AI_PROVIDER', 'gemini'),
    'api_key' => env('AI_API_KEY'),
    'model' => env('AI_MODEL', 'gemini-2.0-flash'),
    'timeout' => (int) env('AI_TIMEOUT', 15),
    'daily_limit_per_invitation' => (int) env('AI_LOVE_STORY_DAILY_LIMIT', 10),
    'allow_local_fallback' => (bool) env('AI_ALLOW_LOCAL_FALLBACK', true),
];
