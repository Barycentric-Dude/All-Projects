<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($event->meta_title ?? $event->title) ?> - <?= getSetting('institution_name', SITE_NAME) ?></title>
    <meta name="description" content="<?= htmlspecialchars($event->meta_description ?? strip_tags(substr($event->description ?? '', 0, 160))) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($event->title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($event->meta_description ?? '') ?>">
    <meta property="og:image" content="<?= !empty($event->image) ? baseUrl($event->image) : '' ?>">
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
        .event-detail-image { width: 100%; max-height: 450px; object-fit: cover; border-radius: 16px; }
        .info-card {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 1.5rem;
            border: none;
        }
        .info-card .info-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #1a237e, #4a148c);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            flex-shrink: 0;
        }
        .event-content { line-height: 1.9; font-size: 1.05rem; }
        .event-content h2, .event-content h3 { color: #1a237e; margin-top: 2rem; }
        .event-content img { max-width: 100%; height: auto; border-radius: 12px; }
        .register-btn {
            background: linear-gradient(135deg, #1a237e, #4a148c);
            border: none;
            border-radius: 12px;
            padding: 0.8rem 2rem;
            color: #fff;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .register-btn:hover { transform: translateY(-2px); color: #fff; }
        .navbar-brand i { font-size: 1.5rem; }
        footer a { color: rgba(255,255,255,0.7); text-decoration: none; }
        footer a:hover { color: #fff; }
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
                    <li class="nav-item"><a class="nav-link active" href="<?= baseUrl('events') ?>">Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('gallery') ?>">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('contact') ?>">Contact</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-light btn-sm rounded-pill px-3" href="<?= baseUrl('login') ?>"><i class="fas fa-sign-in-alt me-1"></i>Portal</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="page-header">
        <div class="container">
            <span class="badge bg-light text-dark mb-2"><?= htmlspecialchars($event->category ?? 'Event') ?></span>
            <h1 class="fw-bold mb-2"><?= htmlspecialchars($event->title) ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= baseUrl() ?>" class="text-white-50 text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= baseUrl('events') ?>" class="text-white-50 text-decoration-none">Events</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page"><?= htmlspecialchars($event->title) ?></li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <?php if (!empty($event->image)): ?>
                    <img src="<?= baseUrl($event->image) ?>" class="event-detail-image mb-4 shadow-sm" alt="<?= htmlspecialchars($event->title) ?>">
                    <?php endif; ?>
                    <div class="event-content">
                        <?= $event->description ?? $event->content ?? '' ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card info-card shadow-sm">
                        <div class="card-body">
                            <h5 class="fw-bold mb-4">Event Details</h5>
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <div class="info-icon"><i class="fas fa-calendar-alt"></i></div>
                                <div>
                                    <small class="text-muted d-block">Date & Time</small>
                                    <span class="fw-medium"><?= formatDateTime($event->event_date ?? $event->start_date) ?></span>
                                    <?php if (!empty($event->end_date)): ?>
                                    <br><span class="fw-medium">to <?= formatDateTime($event->end_date) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if (!empty($event->location)): ?>
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                                <div>
                                    <small class="text-muted d-block">Location</small>
                                    <span class="fw-medium"><?= htmlspecialchars($event->location) ?></span>
                                </div>
                            </div>
                            <?php endif; ?>
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <div class="info-icon"><i class="fas fa-tag"></i></div>
                                <div>
                                    <small class="text-muted d-block">Category</small>
                                    <span class="fw-medium"><?= htmlspecialchars($event->category ?? 'General') ?></span>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <div class="info-icon"><i class="fas fa-users"></i></div>
                                <div>
                                    <small class="text-muted d-block">Organizer</small>
                                    <span class="fw-medium"><?= htmlspecialchars($event->organizer ?? getSetting('institution_name', SITE_NAME)) ?></span>
                                </div>
                            </div>
                            <?php if ($event->registration_url ?? $event->registration_link ?? false): ?>
                            <a href="<?= htmlspecialchars($event->registration_url ?? $event->registration_link) ?>" target="_blank" class="register-btn w-100 text-center d-block mt-4"><i class="fas fa-clipboard-check me-2"></i>Register Now</a>
                            <?php endif; ?>
                            <a href="<?= baseUrl('events') ?>" class="btn btn-outline-secondary rounded-pill w-100 mt-2"><i class="fas fa-arrow-left me-1"></i>Back to Events</a>
                        </div>
                    </div>
                </div>
            </div>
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
