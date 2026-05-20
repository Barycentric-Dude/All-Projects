<?php
try {
    $conn = new PDO("mysql:host=localhost", "root", "!!Dr@2026!!");
    echo "Connected to MySQL!";
} catch(Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>