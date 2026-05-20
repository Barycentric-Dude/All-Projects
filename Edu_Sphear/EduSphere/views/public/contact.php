<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - <?= getSetting('institution_name', SITE_NAME) ?></title>
    <meta name="description" content="Get in touch with <?= getSetting('institution_name', SITE_NAME) ?>. Contact us for admissions, inquiries, and support.">
    <link rel="icon" type="image/x-icon" href="<?= assetUrl('images/favicon.ico') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .page-header {
            background: linear-gradient(135deg, #1a237e 0%, #4a148c 100%);
            color: #fff;
            padding: 100px 0 60px;
        }
        .contact-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #1a237e, #4a148c);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            flex-shrink: 0;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 0.7rem 1rem;
            border: 2px solid #e9ecef;
            transition: border-color 0.2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #4a148c;
            box-shadow: 0 0 0 0.2rem rgba(74, 20, 140, 0.1);
        }
        .btn-submit {
            background: linear-gradient(135deg, #1a237e, #4a148c);
            border: none;
            border-radius: 10px;
            padding: 0.7rem 2rem;
            color: #fff;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .btn-submit:hover { transform: translateY(-2px); color: #fff; }
        .navbar-brand i { font-size: 1.5rem; }
        footer a { color: rgba(255,255,255,0.7); text-decoration: none; }
        footer a:hover { color: #fff; }
        .map-container { border-radius: 12px; overflow: hidden; }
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
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('gallery') ?>">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link active" href="<?= baseUrl('contact') ?>">Contact</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-light btn-sm rounded-pill px-3" href="<?= baseUrl('login') ?>"><i class="fas fa-sign-in-alt me-1"></i>Portal</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="page-header">
        <div class="container">
            <h1 class="fw-bold mb-2">Contact Us</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= baseUrl() ?>" class="text-white-50 text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Contact</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-7">
                    <h3 class="fw-bold mb-4">Send Us a Message</h3>
                    <?php if (isset($success_message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?= $success_message ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>
                    <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?= $error_message ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>
                    <form method="post" action="<?= baseUrl('contact') ?>">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($old_input['name'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($old_input['email'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Phone Number</label>
                                <input type="tel" class="form-control" name="phone" value="<?= htmlspecialchars($old_input['phone'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Subject <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="subject" value="<?= htmlspecialchars($old_input['subject'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Inquiry Type</label>
                                <select class="form-select" name="type">
                                    <option value="general" <?= (isset($old_input['type']) && $old_input['type'] === 'general') ? 'selected' : '' ?>>General Inquiry</option>
                                    <option value="admissions" <?= (isset($old_input['type']) && $old_input['type'] === 'admissions') ? 'selected' : '' ?>>Admissions</option>
                                    <option value="academic" <?= (isset($old_input['type']) && $old_input['type'] === 'academic') ? 'selected' : '' ?>>Academic</option>
                                    <option value="support" <?= (isset($old_input['type']) && $old_input['type'] === 'support') ? 'selected' : '' ?>>Technical Support</option>
                                    <option value="feedback" <?= (isset($old_input['type']) && $old_input['type'] === 'feedback') ? 'selected' : '' ?>>Feedback</option>
                                    <option value="other" <?= (isset($old_input['type']) && $old_input['type'] === 'other') ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="message" rows="5" required><?= htmlspecialchars($old_input['message'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-submit"><i class="fas fa-paper-plane me-2"></i>Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-5">
                    <h3 class="fw-bold mb-4">Get in Touch</h3>
                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="contact-icon"><i class="fas fa-map-marker-alt fs-5"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Our Address</h6>
                            <p class="text-muted mb-0"><?= nl2br(htmlspecialchars(getSetting('institution_address', '123 Education Lane, Academic City, AC 10001'))) ?></p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="contact-icon"><i class="fas fa-phone fs-5"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Phone Number</h6>
                            <p class="text-muted mb-0"><?= htmlspecialchars(getSetting('institution_phone', SITE_PHONE)) ?></p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="contact-icon"><i class="fas fa-envelope fs-5"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Email Address</h6>
                            <p class="text-muted mb-0"><?= htmlspecialchars(getSetting('institution_email', SITE_EMAIL)) ?></p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="contact-icon"><i class="fas fa-clock fs-5"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Office Hours</h6>
                            <p class="text-muted mb-0"><?= nl2br(htmlspecialchars(getSetting('institution_hours', 'Mon - Fri: 8:00 AM - 4:00 PM'))) ?></p>
                        </div>
                    </div>
                    <?php if (getSetting('institution_map_embed')): ?>
                    <div class="map-container mt-4">
                        <?= getSetting('institution_map_embed') ?>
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
