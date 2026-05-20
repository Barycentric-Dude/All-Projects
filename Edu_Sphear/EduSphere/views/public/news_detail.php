<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article->meta_title ?? $article->title) ?> - <?= getSetting('institution_name', SITE_NAME) ?></title>
    <meta name="description" content="<?= htmlspecialchars($article->meta_description ?? strip_tags(substr($article->content, 0, 160))) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($article->title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($article->meta_description ?? '') ?>">
    <meta property="og:image" content="<?= !empty($article->featured_image) ? baseUrl($article->featured_image) : '' ?>">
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
        .article-content { line-height: 1.9; font-size: 1.05rem; }
        .article-content h2, .article-content h3 { color: #1a237e; margin-top: 2rem; }
        .article-content img { max-width: 100%; height: auto; border-radius: 12px; margin: 1.5rem 0; }
        .article-content blockquote {
            border-left: 4px solid #4a148c;
            padding-left: 1.5rem;
            margin: 1.5rem 0;
            font-style: italic;
            color: #6c757d;
        }
        .featured-image { width: 100%; max-height: 450px; object-fit: cover; border-radius: 12px; }
        .share-btn {
            width: 40px; height: 40px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 50%;
            color: #fff;
            text-decoration: none;
            transition: transform 0.2s;
        }
        .share-btn:hover { transform: scale(1.1); color: #fff; }
        .related-card { border: none; border-radius: 12px; overflow: hidden; transition: transform 0.3s; }
        .related-card:hover { transform: translateY(-3px); }
        .related-card img { height: 180px; object-fit: cover; }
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
                    <li class="nav-item"><a class="nav-link active" href="<?= baseUrl('news') ?>">News</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('events') ?>">Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('gallery') ?>">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('contact') ?>">Contact</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-light btn-sm rounded-pill px-3" href="<?= baseUrl('login') ?>"><i class="fas fa-sign-in-alt me-1"></i>Portal</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="page-header">
        <div class="container">
            <span class="badge bg-light text-dark mb-2"><?= htmlspecialchars($article->category ?? 'News') ?></span>
            <h1 class="fw-bold mb-2"><?= htmlspecialchars($article->title) ?></h1>
            <div class="d-flex flex-wrap align-items-center text-white-50 small gap-3">
                <span><i class="far fa-calendar-alt me-1"></i><?= formatDate($article->created_at ?? $article->date) ?></span>
                <span><i class="far fa-user me-1"></i><?= htmlspecialchars($article->author ?? 'Admin') ?></span>
                <span><i class="far fa-clock me-1"></i><?= timeAgo($article->created_at ?? $article->date) ?></span>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <?php if (!empty($article->featured_image)): ?>
                    <img src="<?= baseUrl($article->featured_image) ?>" class="featured-image mb-4 shadow-sm" alt="<?= htmlspecialchars($article->title) ?>">
                    <?php endif; ?>
                    <div class="article-content">
                        <?= $article->content ?>
                    </div>
                    <hr class="my-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <span class="fw-medium me-2">Share:</span>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(currentUrl()) ?>" target="_blank" class="share-btn bg-primary"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://twitter.com/intent/tweet?url=<?= urlencode(currentUrl()) ?>&text=<?= urlencode($article->title) ?>" target="_blank" class="share-btn bg-info"><i class="fab fa-twitter"></i></a>
                            <a href="https://www.linkedin.com/shareArticle?url=<?= urlencode(currentUrl()) ?>" target="_blank" class="share-btn bg-secondary"><i class="fab fa-linkedin-in"></i></a>
                            <a href="mailto:?subject=<?= urlencode($article->title) ?>&body=<?= urlencode(currentUrl()) ?>" class="share-btn bg-dark"><i class="fas fa-envelope"></i></a>
                        </div>
                        <a href="<?= baseUrl('news') ?>" class="btn btn-outline-primary rounded-pill"><i class="fas fa-arrow-left me-1"></i>Back to News</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if (isset($related_news) && count($related_news) > 0): ?>
    <section class="py-5 bg-light">
        <div class="container">
            <h3 class="fw-bold mb-4">Related Articles</h3>
            <div class="row g-4">
                <?php foreach ($related_news as $related): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card related-card shadow-sm h-100">
                        <?php if (!empty($related->featured_image)): ?>
                        <img src="<?= baseUrl($related->featured_image) ?>" class="card-img-top" alt="<?= htmlspecialchars($related->title) ?>">
                        <?php endif; ?>
                        <div class="card-body">
                            <small class="text-muted"><i class="far fa-calendar-alt me-1"></i><?= formatDate($related->created_at ?? $related->date) ?></small>
                            <h6 class="card-title mt-1"><?= htmlspecialchars($related->title) ?></h6>
                            <a href="<?= baseUrl('news/' . ($related->slug ?? $related->id)) ?>" class="stretched-link text-decoration-none">Read More <i class="fas fa-arrow-right ms-1 small"></i></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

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
