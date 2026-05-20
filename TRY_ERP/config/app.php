<?php
// ============================================================
// TRY ERP - Application Configuration
// ============================================================

return [
    'app' => [
        'name' => getenv('APP_NAME') ?: 'TRY ERP',
        'env' => getenv('APP_ENV') ?: 'development',
        'debug' => filter_var(getenv('APP_DEBUG'), FILTER_VALIDATE_BOOLEAN) ?: false,
        'url' => getenv('APP_URL') ?: 'http://localhost:9876',
        'timezone' => getenv('TIMEZONE') ?: 'Asia/Kolkata',
        'key' => getenv('APP_KEY') ?: '5a8f9d3e2c1b7a4f6e8d0c3b9a2f5e7d',
    ],
    'session' => [
        'lifetime' => (int)(getenv('SESSION_LIFETIME') ?: 120),
        'name' => getenv('SESSION_NAME') ?: 'tryerp_session',
    ],
    'upload' => [
        'max_size' => (int)(getenv('UPLOAD_MAX_SIZE') ?: 10485760),
        'path' => getenv('UPLOAD_PATH') ?: 'public/uploads',
    ],
    'financial' => [
        'base_currency' => getenv('BASE_CURRENCY') ?: 'INR',
        'fiscal_year_start' => getenv('FISCAL_YEAR_START') ?: '2025-04-01',
        'fiscal_year_end' => getenv('FISCAL_YEAR_END') ?: '2026-03-31',
    ],
    'jwt' => [
        'secret' => getenv('JWT_SECRET') ?: 'zX9mP4kL7qR2vW8nB1jH5tY3cF6eA0dS',
        'expiry' => (int)(getenv('JWT_EXPIRY') ?: 3600),
    ],
];
