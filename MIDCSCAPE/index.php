<?php
require_once 'config.php';
session_start();

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$allowed_pages = ['home', 'about', 'contact', 'services', 'faq', 'login', 'register', 'dashboard', 'admin', 'logout'];

if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

if (in_array($page, ['dashboard', 'admin']) && !isLoggedIn()) {
    header('Location: ?page=login');
    exit;
}

if ($page === 'admin' && !isAdmin()) {
    header('Location: ?page=login');
    exit;
}

include 'templates/header.php';

if (file_exists('templates/' . $page . '.php')) {
    include 'templates/' . $page . '.php';
} else {
    include 'templates/home.php';
}

include 'templates/footer.php';