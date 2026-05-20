<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($album->meta_title ?? $album->title) ?> - <?= getSetting('institution_name', SITE_NAME) ?></title>
    <meta name="description" content="<?= htmlspecialchars($album->meta_description ?? 'Photo album: ' . $album->title) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($album->title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($album->description ?? '') ?>">
    <meta property="og:image" content="<?= !empty($album->cover_image) ? baseUrl($album->cover_image) : '' ?>">
    <meta property="og:url" content="<?= currentUrl() ?>">
    <link rel="icon" type="image/x-icon" href="<?= assetUrl('images/favicon.ico') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .page-header {
            background: linear-gradient(135deg, #1a237e 0%, #4a148c 100%);
            color: #fff;
            padding: 100px 0 60px;
        }
        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            cursor: pointer;
        }
        .gallery-item img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.4s;
        }
        .gallery-item:hover img { transform: scale(1.08); }
        .gallery-item .overlay {
            position: absolute;
            inset: 0;
            background: rgba(26, 35, 126, 0.7);
            opacity: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: opacity 0.3s;
            color: #fff;
            padding: 1rem;
            text-align: center;
            border-radius: 12px;
        }
        .gallery-item:hover .overlay { opacity: 1; }
        .gallery-item .overlay i { font-size: 2rem; margin-bottom: 0.5rem; }
        .gallery-item .overlay small { opacity: 0.8; }
        .navbar-brand i { font-size: 1.5rem; }
        footer a { color: rgba(255,255,255,0.7); text-decoration: none; }
        footer a:hover { color: #fff; }
        .album-description { font-size: 1.1rem; line-height: 1.8; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= baseUrl() ?>">
                <i class="fas fa-graduation-cap me-2"></i><?= getSetting('institution_name', SITE_NAME) ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl() ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('page/about') ?>">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('news') ?>">News</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('events') ?>">Events</a></li>
                    <li class="nav-item"><a class="nav-link active" href="<?= baseUrl('gallery') ?>">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('contact') ?>">Contact</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-light btn-sm rounded-pill px-3" href="<?= baseUrl('login') ?>"><i class="fas fa-sign-in-alt me-1"></i>Portal</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="page-header">
        <div class="container">
            <h1 class="fw-bold mb-2"><?= htmlspecialchars($album->title) ?></h1>
            <p class="text-white-50 mb-2"><?= htmlspecialchars($album->description ?? '') ?></p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= baseUrl() ?>" class="text-white-50 text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= baseUrl('gallery') ?>" class="text-white-50 text-decoration-none">Gallery</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page"><?= htmlspecialchars($album->title) ?></li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <?php if (isset($images) && count($images) > 0): ?>
            <div class="row g-3">
                <?php foreach ($images as $image): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="gallery-item shadow-sm">
                        <a href="<?= baseUrl($image->image_path ?? $image->image) ?>" target="_blank" class="text-decoration-none">
                            <img src="<?= baseUrl($image->image_path ?? $image->image) ?>" alt="<?= htmlspecialchars($image->title ?? $image->caption ?? 'Album photo') ?>" loading="lazy" onerror="this.style.display='none'">
                            <div class="overlay">
                                <i class="fas fa-search-plus"></i>
                                <?php if (!empty($image->caption)): ?>
                                <small><?= htmlspecialchars($image->caption) ?></small>
                                <?php endif; ?>
                            </div>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
            <div class="mt-5">
                <?= renderPagination($pagination, baseUrl('gallery/album/' . ($album->slug ?? $album->id))) ?>
            </div>
            <?php endif; ?>
            <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-images text-muted" style="font-size:4rem;"></i>
                <h4 class="mt-3 text-muted">No Photos in This Album</h4>
                <a href="<?= baseUrl('gallery') ?>" class="btn btn-outline-primary rounded-pill mt-3"><i class="fas fa-arrow-left me-1"></i>Back to Gallery</a>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-graduation-cap me-2"></i><?= getSetting('institution_name', SITE_NAME) ?></h5>
                    <p class="small text-white-50"><?= getSetting('institution_tagline', SITE_TAGLINE) ?></p>
                    <div class="d-flex gap-3">
                        <a href="<?= getSetting('social_facebook', '#') ?>" class="text-white-50 fs-5"><i class="fab fa-facebook"></i></a>
                        <a href="<?= getSetting('social_twitter', '#') ?>" class="text-white-50 fs-5"><i class="fab fa-twitter"></i></a>
                        <a href="<?= getSetting('social_instagram', '#') ?>" class="text-white-50 fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="<?= getSetting('social_linkedin', '#') ?>" class="text-white-50 fs-5"><i class="fab fa-linkedin"></i></a>
                        <a href="<?= getSetting('social_youtube', '#') ?>" class="text-white-50 fs-5"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="<?= baseUrl() ?>" class="text-white-50 text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="<?= baseUrl('page/about') ?>" class="text-white-50 text-decoration-none">About Us</a></li>
                        <li class="mb-2"><a href="<?= baseUrl('news') ?>" class="text-white-50 text-decoration-none">News</a></li>
                        <li class="mb-2"><a href="<?= baseUrl('events') ?>" class="text-white-50 text-decoration-none">Events</a></li>
                        <li class="mb-2"><a href="<?= baseUrl('gallery') ?>" class="text-white-50 text-decoration-none">Gallery</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="fw-bold mb-3">Links</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="<?= baseUrl('contact') ?>" class="text-white-50 text-decoration-none">Contact</a></li>
                        <li class="mb-2"><a href="<?= baseUrl('admissions') ?>" class="text-white-50 text-decoration-none">Admissions</a></li>
                        <li class="mb-2"><a href="<?= baseUrl('page/privacy-policy') ?>" class="text-white-50 text-decoration-none">Privacy Policy</a></li>
                        <li class="mb-2"><a href="<?= baseUrl('page/terms') ?>" class="text-white-50 text-decoration-none">Terms of Service</a></li>
                        <li class="mb-2"><a href="<?= baseUrl('login') ?>" class="text-white-50 text-decoration-none">Staff Portal</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="fw-bold mb-3">Contact Info</h6>
                    <ul class="list-unstyled small text-white-50">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i><?= getSetting('institution_address', '123 Education Lane') ?></li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i><?= getSetting('institution_phone', SITE_PHONE) ?></li>
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i><?= getSetting('institution_email', SITE_EMAIL) ?></li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="text-center small text-white-50">
                &copy; <?= date('Y') ?> <?= getSetting('institution_name', SITE_NAME) ?>. All rights reserved. Powered by <?= APP_NAME ?>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= assetUrl('js/app.js') ?>"></script>
</body>
</html>
