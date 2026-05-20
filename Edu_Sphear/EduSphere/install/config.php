<?php

function checkEnvironment(): array
{
    $checks = [];

    // PHP Version
    $phpVersion = phpversion();
    $checks['php_version'] = [
        'label' => 'PHP Version (8.0+)',
        'value' => $phpVersion,
        'status' => version_compare($phpVersion, '8.0.0', '>=') ? 'pass' : 'fail',
        'required' => '8.0.0',
    ];

    // Required Extensions
    $extensions = [
        'pdo' => 'PDO',
        'pdo_mysql' => 'PDO MySQL',
        'gd' => 'GD',
        'mbstring' => 'MBString',
        'json' => 'JSON',
        'fileinfo' => 'Fileinfo',
        'openssl' => 'OpenSSL',
        'curl' => 'cURL',
        'xml' => 'XML',
        'zip' => 'ZIP',
    ];

    foreach ($extensions as $ext => $label) {
        $checks['ext_' . $ext] = [
            'label' => $label . ' Extension',
            'value' => extension_loaded($ext) ? 'Loaded' : 'Missing',
            'status' => extension_loaded($ext) ? 'pass' : 'fail',
        ];
    }

    // Directory Permissions
    $dirs = [
        'uploads/' => 'Uploads Directory',
        'logs/' => 'Logs Directory',
        'temp/' => 'Temp Directory',
        'backups/' => 'Backups Directory',
    ];

    foreach ($dirs as $dir => $label) {
        $fullPath = dirname(__DIR__) . '/' . $dir;
        if (!is_dir($fullPath)) {
            $checks['dir_' . str_replace('/', '_', $dir)] = [
                'label' => $label,
                'value' => 'Not Found',
                'status' => 'warning',
            ];
            continue;
        }
        $writable = is_writable($fullPath);
        $checks['dir_' . str_replace('/', '_', $dir)] = [
            'label' => $label . ' (Writable)',
            'value' => $writable ? 'Writable' : 'Not Writable',
            'status' => $writable ? 'pass' : 'fail',
        ];
    }

    // mod_rewrite
    $rewriteEnabled = false;
    if (function_exists('apache_get_modules')) {
        $rewriteEnabled = in_array('mod_rewrite', apache_get_modules());
    } elseif (isset($_SERVER['HTTP_MOD_REWRITE'])) {
        $rewriteEnabled = $_SERVER['HTTP_MOD_REWRITE'] === 'On';
    }
    $checks['mod_rewrite'] = [
        'label' => 'mod_rewrite',
        'value' => $rewriteEnabled ? 'Enabled' : 'Disabled / Unknown',
        'status' => $rewriteEnabled ? 'pass' : 'warning',
    ];

    // allow_url_fopen
    $allowFopen = (bool) ini_get('allow_url_fopen');
    $checks['allow_url_fopen'] = [
        'label' => 'allow_url_fopen',
        'value' => $allowFopen ? 'Enabled' : 'Disabled',
        'status' => $allowFopen ? 'pass' : 'warning',
    ];

    // max_upload_size
    $maxUpload = ini_get('upload_max_filesize');
    $maxUploadBytes = returnBytes($maxUpload);
    $checks['upload_max_filesize'] = [
        'label' => 'Max Upload Size (>= 50M)',
        'value' => $maxUpload,
        'status' => $maxUploadBytes >= 52428800 ? 'pass' : 'fail',
        'required' => '50M',
    ];

    // memory_limit
    $memoryLimit = ini_get('memory_limit');
    $memoryLimitBytes = returnBytes($memoryLimit);
    $checks['memory_limit'] = [
        'label' => 'Memory Limit (>= 256M)',
        'value' => $memoryLimit,
        'status' => $memoryLimitBytes >= 268435456 && $memoryLimit !== '-1' ? 'pass' : 'warning',
        'required' => '256M',
    ];

    // max_execution_time
    $maxExecTime = ini_get('max_execution_time');
    $checks['max_execution_time'] = [
        'label' => 'Max Execution Time (>= 180)',
        'value' => $maxExecTime . 's',
        'status' => $maxExecTime >= 180 || $maxExecTime === '0' ? 'pass' : 'warning',
        'required' => '180s',
    ];

    // post_max_size
    $postMax = ini_get('post_max_size');
    $postMaxBytes = returnBytes($postMax);
    $checks['post_max_size'] = [
        'label' => 'POST Max Size (>= 50M)',
        'value' => $postMax,
        'status' => $postMaxBytes >= 52428800 ? 'pass' : 'fail',
        'required' => '50M',
    ];

    return $checks;
}

function returnBytes(string $value): int
{
    $value = trim($value);
    $last = strtolower($value[strlen($value) - 1]);
    $numericValue = (int) $value;

    switch ($last) {
        case 'g':
            $numericValue *= 1024;
        case 'm':
            $numericValue *= 1024;
        case 'k':
            $numericValue *= 1024;
    }

    return $numericValue;
}

function hasFailures(array $checks): bool
{
    foreach ($checks as $check) {
        if ($check['status'] === 'fail') {
            return true;
        }
    }
    return false;
}

function getCheckSummary(array $checks): array
{
    $summary = ['pass' => 0, 'fail' => 0, 'warning' => 0];
    foreach ($checks as $check) {
        $summary[$check['status']]++;
    }
    return $summary;
}
