<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? APP_NAME ?> - <?= SITE_NAME ?></title>
    <meta name="csrf-token" content="<?= $csrf_token ?? '' ?>">
    <link rel="icon" type="image/x-icon" href="<?= assetUrl('images/favicon.ico') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="<?= assetUrl('css/app.css') ?>" rel="stylesheet">
    <?php if (isset($extra_css)): foreach ((array)$extra_css as $css): ?>
    <link href="<?= $css ?>" rel="stylesheet">
    <?php endforeach; endif; ?>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand" href="<?= baseUrl() ?>">
                    <i class="fas fa-graduation-cap me-2"></i><?= SITE_NAME ?>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto">
                        <?php if ($logged_in): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= baseUrl('dashboard') ?>"><i class="fas fa-tachometer-alt me-1"></i>Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= baseUrl('profile') ?>"><i class="fas fa-user me-1"></i>Profile</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= baseUrl('logout') ?>"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
                        <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?= baseUrl('login') ?>"><i class="fas fa-sign-in-alt me-1"></i>Login</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
        <main class="container py-4">
