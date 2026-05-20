<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - <?= getSetting('institution_name', SITE_NAME) ?></title>
    <meta name="description" content="Upcoming and past events at <?= getSetting('institution_name', SITE_NAME) ?>">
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
        .event-card {
            border: none;
            border-radius: 16px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .event-card:hover { transform: translateY(-4px); box-shadow: 0 12px 35px rgba(0,0,0,0.1); }
        .event-date-box {
            background: linear-gradient(135deg, #1a237e, #4a148c);
            color: #fff;
            width: 80px;
            height: 80px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            flex-shrink: 0;
        }
        .event-date-box .day { font-size: 1.8rem; font-weight: 800; line-height: 1; }
        .event-date-box .month { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; }
        .nav-tabs .nav-link {
            border: none;
            color: #6c757d;
            font-weight: 600;
            padding: 0.8rem 1.5rem;
            border-radius: 10px;
            transition: all 0.2s;
        }
        .nav-tabs .nav-link.active {
            background: linear-gradient(135deg, #1a237e, #4a148c);
            color: #fff;
        }
        .nav-tabs .nav-link:hover:not(.active) { background: #f8f9fa; }
        .event-image { height: 180px; object-fit: cover; border-radius: 12px 12px 0 0; }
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
            <h1 class="fw-bold mb-2">Events</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= baseUrl() ?>" class="text-white-50 text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Events</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <ul class="nav nav-tabs mb-4 border-0 gap-2" id="eventsTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#upcoming" type="button" role="tab">
                        <i class="fas fa-calendar-day me-1"></i>Upcoming Events
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="past-tab" data-bs-toggle="tab" data-bs-target="#past" type="button" role="tab">
                        <i class="fas fa-calendar-check me-1"></i>Past Events
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="eventsTabContent">
                <div class="tab-pane fade show active" id="upcoming" role="tabpanel">
                    <?php if (isset($upcoming_events) && count($upcoming_events) > 0): ?>
                    <div class="row g-4">
                        <?php foreach ($upcoming_events as $event): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card event-card shadow-sm h-100">
                                <?php if (!empty($event->image)): ?>
                                <img src="<?= baseUrl($event->image) ?>" class="event-image" alt="<?= htmlspecialchars($event->title) ?>">
                                <?php endif; ?>
                                <div class="card-body d-flex gap-3 p-4">
                                    <div class="event-date-box">
                                        <span class="day"><?= date('d', strtotime($event->event_date ?? $event->start_date)) ?></span>
                                        <span class="month"><?= date('M', strtotime($event->event_date ?? $event->start_date)) ?></span>
                                    </div>
                                    <div>
                                        <h5 class="card-title fw-bold mb-1"><?= htmlspecialchars($event->title) ?></h5>
                                        <p class="text-muted small mb-2">
                                            <i class="far fa-clock me-1"></i><?= formatDateTime($event->event_date ?? $event->start_date) ?>
                                        </p>
                                        <?php if (!empty($event->location)): ?>
                                        <p class="text-muted small mb-2"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($event->location) ?></p>
                                        <?php endif; ?>
                                        <p class="card-text text-muted small"><?= truncate(strip_tags($event->description ?? ''), 120) ?></p>
                                        <a href="<?= baseUrl('events/' . ($event->slug ?? $event->id)) ?>" class="btn btn-outline-primary rounded-pill btn-sm">View Details <i class="fas fa-arrow-right ms-1"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-day text-muted" style="font-size:3.5rem;"></i>
                        <h5 class="mt-3 text-muted">No Upcoming Events</h5>
                        <p class="text-muted">Check back soon for upcoming events.</p>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="tab-pane fade" id="past" role="tabpanel">
                    <?php if (isset($past_events) && count($past_events) > 0): ?>
                    <div class="row g-4">
                        <?php foreach ($past_events as $event): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card event-card shadow-sm h-100">
                                <?php if (!empty($event->image)): ?>
                                <img src="<?= baseUrl($event->image) ?>" class="event-image" alt="<?= htmlspecialchars($event->title) ?>">
                                <?php endif; ?>
                                <div class="card-body d-flex gap-3 p-4">
                                    <div class="event-date-box" style="background: linear-gradient(135deg, #6c757d, #adb5bd);">
                                        <span class="day"><?= date('d', strtotime($event->event_date ?? $event->start_date)) ?></span>
                                        <span class="month"><?= date('M', strtotime($event->event_date ?? $event->start_date)) ?></span>
                                    </div>
                                    <div>
                                        <h5 class="card-title fw-bold mb-1"><?= htmlspecialchars($event->title) ?></h5>
                                        <p class="text-muted small mb-2">
                                            <i class="far fa-clock me-1"></i><?= formatDateTime($event->event_date ?? $event->start_date) ?>
                                        </p>
                                        <?php if (!empty($event->location)): ?>
                                        <p class="text-muted small mb-2"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($event->location) ?></p>
                                        <?php endif; ?>
                                        <p class="card-text text-muted small"><?= truncate(strip_tags($event->description ?? ''), 120) ?></p>
                                        <a href="<?= baseUrl('events/' . ($event->slug ?? $event->id)) ?>" class="btn btn-outline-secondary rounded-pill btn-sm">View Details <i class="fas fa-arrow-right ms-1"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-check text-muted" style="font-size:3.5rem;"></i>
                        <h5 class="mt-3 text-muted">No Past Events</h5>
                        <p class="text-muted">No past events recorded.</p>
                    </div>
                    <?php endif; ?>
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
