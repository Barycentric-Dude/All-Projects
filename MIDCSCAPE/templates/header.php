<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="?page=home">
                <img src="" alt="Logo" class="logo-placeholder" id="nav-logo">
                Appointment Booking System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="?page=home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="?page=about">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="?page=services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="?page=faq">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="?page=contact">Contact</a></li>
                    <?php if (isLoggedIn()): ?>
                        <?php if (isAdmin()): ?>
                            <li class="nav-item"><a class="nav-link" href="?page=admin">Admin</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="?page=dashboard">My Appointments</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="?page=logout">Logout (<?= htmlspecialchars($_SESSION['user_name']) ?>)</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="?page=login">Sign In</a></li>
                        <li class="nav-item"><a class="nav-link" href="?page=register">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <main class="py-4">