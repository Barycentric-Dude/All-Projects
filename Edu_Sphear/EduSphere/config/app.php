<?php
define('APP_NAME', 'EduSphere ERP');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost:5679');
define('APP_ENV', 'development');
define('APP_TIMEZONE', 'UTC');
define('APP_LANG', 'en');
define('APP_DEBUG', true);
define('CHARSET', 'UTF-8');

define('SITE_NAME', 'EduSphere ERP');
define('SITE_TAGLINE', 'Enterprise School & College Management System');
define('SITE_EMAIL', 'admin@edusphere.com');
define('SITE_PHONE', '+1-555-EDUSPHERE');

define('DATE_FORMAT', 'Y-m-d');
define('TIME_FORMAT', 'H:i:s');
define('DATETIME_FORMAT', 'Y-m-d H:i:s');

define('CURRENCY', 'USD');
define('CURRENCY_SYMBOL', '$');
define('TIMEZONE', 'America/New_York');

define('PAGINATION_LIMIT', 25);
define('UPLOAD_MAX_SIZE', 52428800);
define('ALLOWED_EXTENSIONS', 'jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx,ppt,pptx');
define('SESSION_TIMEOUT', 3600);
define('REMEMBER_ME_DAYS', 30);
define('MAX_LOGIN_ATTEMPTS', 5);
define('RECAPTCHA_SITE_KEY', '');
define('RECAPTCHA_SECRET_KEY', '');

define('MAIL_DRIVER', 'smtp');
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', '');
define('MAIL_PASSWORD', '');
define('MAIL_ENCRYPTION', 'tls');
define('MAIL_FROM_ADDRESS', 'noreply@edusphere.com');
define('MAIL_FROM_NAME', 'EduSphere ERP');

define('DEFAULT_ROLE', 'Student');
define('DEFAULT_PASSWORD', 'Welcome@123');

define('ROLE_SUPER_ADMIN', 1);
define('ROLE_ADMIN', 2);
define('ROLE_TEACHER', 3);
define('ROLE_COORDINATOR', 4);
define('ROLE_STUDENT', 5);
define('ROLE_STAFF', 6);
define('ROLE_PARENT', 7);
