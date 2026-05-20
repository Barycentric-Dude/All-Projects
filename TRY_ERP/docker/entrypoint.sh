#!/bin/bash
set -e

echo "Waiting for MySQL..."
until php -r "
try {
    \$pdo = new PDO('mysql:host=db;port=3306;dbname=try_erp;charset=utf8mb4', 'root', '!!April@2026!!', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    echo 'OK';
} catch (Exception \$e) { echo \$e->getMessage(); exit(1); }
" 2>/dev/null; do
  sleep 2
done

echo "MySQL is ready. Starting Apache..."
exec apache2-foreground
