<?php
// Test 1: PDO with 127.0.0.1:3306
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=DrAppointment', 'root', '!!April@2026!!');
    echo "PDO 127.0.0.1:3306: OK\n";
} catch (Exception $e) {
    echo "PDO 127.0.0.1:3306: " . $e->getMessage() . "\n";
}

// Test 2: PDO with localhost (uses pipe)
try {
    $pdo = new PDO('mysql:host=localhost;dbname=DrAppointment', 'root', '!!April@2026!!');
    echo "PDO localhost: OK\n";
} catch (Exception $e) {
    echo "PDO localhost: " . $e->getMessage() . "\n";
}

// Test 3: PDO with localhost:3306
try {
    $pdo = new PDO('mysql:host=localhost;port=3306;dbname=DrAppointment', 'root', '!!April@2026!!');
    echo "PDO localhost:3306: OK\n";
} catch (Exception $e) {
    echo "PDO localhost:3306: " . $e->getMessage() . "\n";
}

// Test 4: PDO with . (named pipe)
try {
    $pdo = new PDO('mysql:host=.;dbname=DrAppointment', 'root', '!!April@2026!!');
    echo "PDO dot: OK\n";
} catch (Exception $e) {
    echo "PDO dot: " . $e->getMessage() . "\n";
}
