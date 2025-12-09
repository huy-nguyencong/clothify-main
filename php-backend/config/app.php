<?php

// Load environment variables first
require_once __DIR__ . '/env.php';

// App configuration
return [
    'env' => getenv('APP_ENV') ?: null,
    'debug' => (getenv('APP_DEBUG') === 'true'),
    'url' => getenv('APP_URL') ?: null,
    'frontend_url' => getenv('FRONTEND_URL') ?: null,

    'db' => [
        'host' => getenv('DB_HOST') ?: null,
        'user' => getenv('DB_USER') ?: null,
        'password' => getenv('DB_PASS') ?: null,
        'name' => getenv('DB_NAME') ?: null,
        'charset' => getenv('DB_CHARSET') ?: null,
    ]
];

