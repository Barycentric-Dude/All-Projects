<?php
return [
    'host' => getenv('DB_HOST') ?: 'db',
    'dbname' => getenv('DB_NAME') ?: 'society_erp',
    'username' => getenv('DB_USER') ?: 'society_user',
    'password' => getenv('DB_PASS') ?: 'soc@pass123',
    'charset' => 'utf8mb4',
];
