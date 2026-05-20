<?php
require_once __DIR__ . '/database.php';
$db = new Database();
$conn = $db->getConnection();
if ($conn) {
    echo "Connected OK";
} else {
    echo "Failed";
}
