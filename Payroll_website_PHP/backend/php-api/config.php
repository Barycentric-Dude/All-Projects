<?php
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'payroll_db');
define('DB_USER', getenv('DB_USER') ?: 'payroll_user');
define('DB_PASS', getenv('DB_PASS') ?: 'payroll_secure_password');

define('JWT_SECRET', getenv('JWT_SECRET_KEY') ?: 'jwt-secret-key-change-in-production');
define('JWT_ACCESS_EXPIRY', 3600);
define('JWT_REFRESH_EXPIRY', 2592000);

define('UPLOAD_DIR', dirname(__DIR__) . '/uploads');
define('PAYSLIP_DIR', UPLOAD_DIR . '/payslips');

define('COMPANY_NAME', getenv('COMPANY_NAME') ?: 'Your Company Pvt Ltd');
define('COMPANY_PAN', getenv('COMPANY_PAN') ?: '');
define('COMPANY_TAN', getenv('COMPANY_TAN') ?: '');

define('PAGE_SIZE', intval(getenv('PAGE_SIZE') ?: 20));
