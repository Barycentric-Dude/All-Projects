<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= getSetting('institution_name', SITE_NAME) ?> - <?= SITE_TAGLINE ?></title>
    <meta name="description" content="<?= getSetting('institution_tagline', 'Empowering education through technology') ?>">
    <link rel="icon" type="image/x-icon" href="<?= assetUrl('images/favicon.ico') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hero-section {
            background: linear-gradient(135deg, #1a237e 0%, #4a148c 50%, #6a1b9a 100%);
            color: #fff;
            padding: 120px 0 100px;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .hero-content { position: relative; z-index: 1; }
        .hero-title { font-size: 3.2rem; font-weight: 800; line-height: 1.2; }
        .hero-subtitle { font-size: 1.2rem; opacity: 0.9; line-height: 1.8; }
        .section-title { font-weight: 700; color: #1a237e; position: relative; margin-bottom: 2rem; }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #4a148c, #6a1b9a);
            border-radius: 2px;
        }
        .text-center .section-title::after { left: 50%; transform: translateX(-50%); }
        .card-course { border: none; border-radius: 12px; overflow: hidden; transition: transform 0.3s, box-shadow 0.3s; }
        .card-course:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.12); }
        .card-course .card-img-top { height: 200px; object-fit: cover; }
        .event-date-badge {
            background: linear-gradient(135deg, #1a237e, #4a148c);
            color: #fff;
            width: 60px;
            height: 60px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            flex-shrink: 0;
        }
        .testimonial-card {
            background: #f8f9fa;
            border: none;
            border-radius: 12px;
            padding: 2rem;
        }
        .testimonial-img { width: 60px; height: 60px; border-radius: 50%; object-fit: cover; }
        .gallery-img { height: 250px; width: 100%; object-fit: cover; border-radius: 10px; transition: transform 0.3s; }
        .gallery-img:hover { transform: scale(1.03); }
        .newsletter-section { background: linear-gradient(135deg, #1a237e, #4a148c); }
        .stat-item h3 { font-size: 2.5rem; font-weight: 800; }
        .navbar-brand i { font-size: 1.5rem; }
        footer a { color: rgba(255,255,255,0.7); text-decoration: none; }
        footer a:hover { color: #fff; }
        .carousel-indicators [data-bs-target] { width: 12px; height: 12px; border-radius: 50%; }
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
                    <li class="nav-item"><a class="nav-link active" href="<?= baseUrl() ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('page/about') ?>">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('news') ?>">News</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('events') ?>">Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('gallery') ?>">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('contact') ?>">Contact</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-light btn-sm rounded-pill px-3" href="<?= baseUrl('login') ?>"><i class="fas fa-sign-in-alt me-1"></i>Portal</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="hero-title mb-4">Shape the Future of Education</h1>
                    <p class="hero-subtitle mb-4"><?= getSetting('institution_tagline', 'Empowering students with world-class education and innovative learning experiences that prepare them for tomorrow\'s challenges.') ?></p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?= baseUrl('admissions') ?>" class="btn btn-light btn-lg rounded-pill px-4 fw-semibold"><i class="fas fa-arrow-right me-2"></i>Admissions</a>
                        <a href="<?= baseUrl('page/about') ?>" class="btn btn-outline-light btn-lg rounded-pill px-4"><i class="fas fa-info-circle me-2"></i>Explore More</a>
                    </div>
                </div>
                <div class="col-lg-5 text-center mt-5 mt-lg-0">
                    <img src="<?= assetUrl('images/hero-illustration.svg') ?>" alt="Education" class="img-fluid" style="max-height: 350px;" onerror="this.style.display='none'">
                </div>
            </div>
        </div>
    </section>

    <?php if (isset($featured_news) && count($featured_news) > 0): ?>
    <section class="py-5">
        <div class="container">
            <h2 class="section-title mb-4">Featured Courses & News</h2>
            <div class="row g-4">
                <?php foreach ($featured_news as $item): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-course shadow-sm h-100">
                        <?php if (!empty($item->featured_image)): ?>
                        <img src="<?= baseUrl($item->featured_image) ?>" class="card-img-top" alt="<?= htmlspecialchars($item->title) ?>">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-primary me-2"><?= htmlspecialchars($item->category ?? 'Featured') ?></span>
                                <small class="text-muted"><i class="far fa-calendar-alt me-1"></i><?= formatDate($item->created_at ?? $item->date) ?></small>
                            </div>
                            <h5 class="card-title"><?= htmlspecialchars($item->title) ?></h5>
                            <p class="card-text text-muted flex-grow-1"><?= truncate(strip_tags($item->excerpt ?? $item->content), 120) ?></p>
                            <a href="<?= baseUrl('news/' . ($item->slug ?? $item->id)) ?>" class="btn btn-outline-primary rounded-pill btn-sm">Read More <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if (isset($upcoming_events) && count($upcoming_events) > 0): ?>
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title mb-4">Upcoming Events</h2>
            <div class="row g-4">
                <?php foreach ($upcoming_events as $event): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100 rounded-4">
                        <div class="card-body d-flex gap-3 p-4">
                            <div class="event-date-badge">
                                <span class="fw-bold fs-5 lh-1"><?= date('d', strtotime($event->event_date ?? $event->start_date)) ?></span>
                                <span class="small lh-1"><?= date('M', strtotime($event->event_date ?? $event->start_date)) ?></span>
                            </div>
                            <div>
                                <h5 class="card-title mb-1"><?= htmlspecialchars($event->title) ?></h5>
                                <p class="text-muted small mb-2">
                                    <i class="far fa-clock me-1"></i><?= formatDateTime($event->event_date ?? $event->start_date) ?>
                                    <?php if (!empty($event->location)): ?><span class="ms-2"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($event->location) ?></span><?php endif; ?>
                                </p>
                                <p class="card-text text-muted small"><?= truncate(strip_tags($event->description ?? ''), 100) ?></p>
                                <a href="<?= baseUrl('events/' . ($event->slug ?? $event->id)) ?>" class="text-decoration-none fw-semibold small">View Details <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="<?= baseUrl('events') ?>" class="btn btn-outline-primary rounded-pill px-4">View All Events <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if (isset($testimonials) && count($testimonials) > 0): ?>
    <section class="py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">What Our Community Says</h2>
            <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators position-static mb-3">
                    <?php foreach ($testimonials as $i => $t): ?>
                    <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>" style="background:#4a148c"></button>
                    <?php endforeach; ?>
                </div>
                <div class="carousel-inner">
                    <?php foreach ($testimonials as $i => $t): ?>
                    <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="testimonial-card text-center shadow-sm">
                                    <img src="<?= baseUrl($t->avatar ?? 'assets/images/avatar-placeholder.png') ?>" alt="<?= htmlspecialchars($t->name) ?>" class="testimonial-img mb-3" onerror="this.src='https://ui-avatars.com/api/?name='+encodeURIComponent('<?= htmlspecialchars($t->name) ?>')+'&background=4a148c&color=fff'">
                                    <p class="text-muted fst-italic mb-3">"<?= htmlspecialchars($t->content ?? $t->testimonial) ?>"</p>
                                    <h6 class="fw-bold mb-0"><?= htmlspecialchars($t->name) ?></h6>
                                    <small class="text-muted"><?= htmlspecialchars($t->designation ?? $t->role ?? '') ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if (isset($gallery) && count($gallery) > 0): ?>
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title mb-4">Our Gallery</h2>
            <div class="row g-3">
                <?php foreach (array_slice($gallery, 0, 6) as $item): ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="<?= baseUrl($item->image_path ?? $item->image) ?>" target="_blank">
                        <img src="<?= baseUrl($item->image_path ?? $item->image) ?>" alt="<?= htmlspecialchars($item->title ?? 'Gallery') ?>" class="gallery-img shadow-sm" onerror="this.style.display='none'">
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <?php if (count($gallery) > 6): ?>
            <div class="text-center mt-4">
                <a href="<?= baseUrl('gallery') ?>" class="btn btn-outline-primary rounded-pill px-4">View Full Gallery <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <section class="newsletter-section py-5">
        <div class="container text-center text-white">
            <h3 class="fw-bold mb-2">Stay Connected</h3>
            <p class="mb-4 opacity-75">Subscribe to our newsletter for the latest updates and news.</p>
            <form class="row g-2 justify-content-center" method="post" action="<?= baseUrl('newsletter/subscribe') ?>">
                <div class="col-sm-5 col-md-4">
                    <input type="email" class="form-control form-control-lg rounded-pill" name="email" placeholder="Your email address" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-light btn-lg rounded-pill px-4 fw-semibold"><i class="fas fa-paper-plane me-2"></i>Subscribe</button>
                </div>
            </form>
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
