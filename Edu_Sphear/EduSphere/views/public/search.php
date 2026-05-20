<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - <?= getSetting('institution_name', SITE_NAME) ?></title>
    <meta name="description" content="Search results for <?= htmlspecialchars($query ?? '') ?>">
    <meta name="robots" content="noindex, follow">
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
        .search-form .form-control {
            border-radius: 50px 0 0 50px;
            padding: 0.8rem 1.5rem;
            border: 2px solid #e9ecef;
            font-size: 1.05rem;
        }
        .search-form .form-control:focus { border-color: #4a148c; box-shadow: none; }
        .search-form .btn-search {
            border-radius: 0 50px 50px 0;
            padding: 0.8rem 2rem;
            background: linear-gradient(135deg, #1a237e, #4a148c);
            color: #fff;
            border: none;
            font-weight: 600;
        }
        .search-form .btn-search:hover { opacity: 0.9; color: #fff; }
        .result-item {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .result-item:hover { transform: translateX(5px); box-shadow: 0 5px 20px rgba(0,0,0,0.08); }
        .result-type {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .result-type-news { background: #e8eaf6; color: #1a237e; }
        .result-type-event { background: #f3e5f5; color: #4a148c; }
        .result-type-page { background: #e0f2f1; color: #00695c; }
        .result-type-gallery { background: #fff3e0; color: #e65100; }
        .highlight { background: #fff3cd; padding: 0 2px; }
        .no-results-icon { font-size: 4rem; opacity: 0.3; }
        .navbar-brand i { font-size: 1.5rem; }
        footer a { color: rgba(255,255,255,0.7); text-decoration: none; }
        footer a:hover { color: #fff; }
        .pagination .page-link { border-radius: 50px !important; margin: 0 2px; }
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
                    <li class="nav-item"><a class="nav-link" href="<?= baseUrl('contact') ?>">Contact</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-light btn-sm rounded-pill px-3" href="<?= baseUrl('login') ?>"><i class="fas fa-sign-in-alt me-1"></i>Portal</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="page-header">
        <div class="container">
            <h1 class="fw-bold mb-2">Search</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= baseUrl() ?>" class="text-white-50 text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Search</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <form class="search-form mb-5" method="get" action="<?= baseUrl('search') ?>">
                        <div class="input-group">
                            <input type="text" class="form-control" name="q" placeholder="Search news, events, pages..." value="<?= htmlspecialchars($query ?? '') ?>" required>
                            <button type="submit" class="btn-search"><i class="fas fa-search me-1"></i>Search</button>
                        </div>
                    </form>

                    <?php if (!empty($query)): ?>
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h5 class="fw-bold mb-0">
                            <?php if (isset($results) && count($results) > 0): ?>
                            <i class="fas fa-check-circle text-success me-2"></i><?= $pagination['total'] ?? count($results) ?> result(s) for "<?= htmlspecialchars($query) ?>"
                            <?php else: ?>
                            <i class="fas fa-search me-2"></i>No results for "<?= htmlspecialchars($query) ?>"
                            <?php endif; ?>
                        </h5>
                    </div>

                    <?php if (isset($results) && count($results) > 0): ?>
                    <div class="d-flex gap-2 mb-4 flex-wrap">
                        <a href="<?= baseUrl('search?q=' . urlencode($query)) ?>" class="btn btn-sm <?= empty($type) ? 'btn-dark' : 'btn-outline-dark' ?> rounded-pill">All</a>
                        <a href="<?= baseUrl('search?q=' . urlencode($query) . '&type=news') ?>" class="btn btn-sm <?= ($type ?? '') === 'news' ? 'btn-primary' : 'btn-outline-primary' ?> rounded-pill">News</a>
                        <a href="<?= baseUrl('search?q=' . urlencode($query) . '&type=events') ?>" class="btn btn-sm <?= ($type ?? '') === 'events' ? 'btn-primary' : 'btn-outline-primary' ?> rounded-pill">Events</a>
                        <a href="<?= baseUrl('search?q=' . urlencode($query) . '&type=pages') ?>" class="btn btn-sm <?= ($type ?? '') === 'pages' ? 'btn-primary' : 'btn-outline-primary' ?> rounded-pill">Pages</a>
                        <a href="<?= baseUrl('search?q=' . urlencode($query) . '&type=gallery') ?>" class="btn btn-sm <?= ($type ?? '') === 'gallery' ? 'btn-primary' : 'btn-outline-primary' ?> rounded-pill">Gallery</a>
                    </div>

                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($results as $result): ?>
                        <div class="card result-item shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="result-type result-type-<?= htmlspecialchars($result->type ?? 'page') ?>">
                                        <i class="fas fa-<?= $result->type === 'news' ? 'newspaper' : ($result->type === 'event' ? 'calendar-alt' : ($result->type === 'gallery' ? 'images' : 'file-alt')) ?> me-1"></i>
                                        <?= htmlspecialchars(ucfirst($result->type ?? 'page')) ?>
                                    </span>
                                    <small class="text-muted"><i class="far fa-calendar-alt me-1"></i><?= formatDate($result->date ?? $result->created_at ?? $result->updated_at) ?></small>
                                </div>
                                <h5 class="card-title fw-bold">
                                    <a href="<?= baseUrl($result->url ?? ($result->type === 'news' ? 'news/' : ($result->type === 'event' ? 'events/' : ($result->type === 'gallery' ? 'gallery/' : ''))) . ($result->slug ?? $result->id)) ?>" class="text-decoration-none text-dark stretched-link">
                                        <?= htmlspecialchars($result->title) ?>
                                    </a>
                                </h5>
                                <p class="card-text text-muted mb-0"><?= truncate(strip_tags($result->excerpt ?? $result->content ?? $result->description ?? ''), 200) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
                    <div class="mt-5">
                        <?= renderPagination($pagination, baseUrl('search?q=' . urlencode($query) . (!empty($type) ? '&type=' . $type : ''))) ?>
                    </div>
                    <?php endif; ?>

                    <?php elseif (!empty($query)): ?>
                    <div class="text-center py-5">
                        <div class="no-results-icon mb-3"><i class="fas fa-search text-muted"></i></div>
                        <h5 class="text-muted">No results found</h5>
                        <p class="text-muted">Try different keywords or browse our site sections.</p>
                        <div class="d-flex justify-content-center gap-3 mt-3">
                            <a href="<?= baseUrl('news') ?>" class="btn btn-outline-primary rounded-pill">Browse News</a>
                            <a href="<?= baseUrl('events') ?>" class="btn btn-outline-primary rounded-pill">Browse Events</a>
                            <a href="<?= baseUrl('gallery') ?>" class="btn btn-outline-primary rounded-pill">Browse Gallery</a>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-search text-muted" style="font-size:4rem; opacity:0.3;"></i>
                        <h4 class="mt-3 text-muted">Search the Site</h4>
                        <p class="text-muted">Enter a keyword above to search through news, events, pages, and gallery.</p>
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
