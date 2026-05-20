<?php
$hosts = ['127.0.0.1', 'localhost', 'mysql'];
foreach ($hosts as $host) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=DrAppointment", 'root', '!!April@2026!!');
        echo "HOST=$host: CONNECTED OK\n";
    } catch (PDOException $e) {
        echo "HOST=$host: " . $e->getMessage() . "\n";
    }
}
