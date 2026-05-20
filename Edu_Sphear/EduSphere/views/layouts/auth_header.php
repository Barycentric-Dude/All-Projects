<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? APP_NAME ?> - <?= SITE_NAME ?></title>
    <link rel="icon" type="image/x-icon" href="<?= assetUrl('images/favicon.ico') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= assetUrl('css/auth.css') ?>" rel="stylesheet">
</head>
<body class="auth-body">
    <div class="auth-wrapper">
        <div class="auth-container">
            <?php if (isset($settings['logo']) && $settings['logo']): ?>
            <div class="text-center mb-4">
                <img src="<?= baseUrl($settings['logo']) ?>" alt="<?= SITE_NAME ?>" height="60">
            </div>
            <?php endif; ?>
            <div class="text-center mb-4">
                <h1 class="auth-title"><?= SITE_NAME ?></h1>
                <p class="auth-subtitle"><?= SITE_TAGLINE ?></p>
            </div>
