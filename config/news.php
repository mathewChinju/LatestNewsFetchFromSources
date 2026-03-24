<?php

return [
    /*
    |--------------------------------------------------------------------------
    | News Integration Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration options for the news integration system.
    |
    */

    'api' => [
        'version' => 'v1',
        'prefix' => 'api/news',
        'middleware' => ['api', 'throttle:60,1'], // 60 requests per minute
    ],

    'sync' => [
        'default_limit' => 5,
        'max_articles_per_source' => 10,
        'auto_cleanup_hours' => 24,
        'sync_timeout' => 60, // seconds
    ],

    'cache' => [
        'enabled' => true,
        'ttl' => 300, // 5 minutes
        'prefix' => 'news_integration',
    ],

    'widget' => [
        'default_limit' => 5,
        'max_limit' => 20,
        'auto_refresh' => false,
        'refresh_interval' => 300000, // 5 minutes in milliseconds
    ],

    'ai' => [
        'service' => 'gemini',
        'model' => 'gemini-3.1-flash-lite-preview',
        'max_tokens' => 2048,
        'temperature' => 0.1,
    ],

    'sources' => [
        'default_active' => true,
        'validation_rules' => [
            'name' => 'required|string|max:255',
            'url' => 'required|url|unique:sources',
            'is_active' => 'boolean',
        ],
    ],

    'articles' => [
        'validation_rules' => [
            'title' => 'required|string|max:255',
            'link' => 'required|url|unique:articles',
            'summary' => 'required|string|max:1000',
            'published_at' => 'required|date',
        ],
    ],
];
