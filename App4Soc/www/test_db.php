<?php
$db = new PDO('mysql:host=db;dbname=society_erp;charset=utf8mb4', 'society_user', 'soc@pass123');

// Check tables
$tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
echo "Tables: " . implode(', ', $tables) . "\n\n";

// Check data counts
foreach ($tables as $table) {
    $count = $db->query("SELECT COUNT(*) FROM $table")->fetchColumn();
    echo "$table: $count rows\n";
}

echo "\n--- Check society ---\n";
$s = $db->query("SELECT * FROM societies")->fetchAll(PDO::FETCH_ASSOC);
echo "Societies: " . count($s) . "\n";
if (count($s) > 0) print_r($s[0]);

echo "\n--- Check roles ---\n";
$r = $db->query("SELECT * FROM roles")->fetchAll(PDO::FETCH_ASSOC);
echo "Roles: " . count($r) . "\n";
print_r($r);
