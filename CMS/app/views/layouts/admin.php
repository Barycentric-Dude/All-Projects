<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'CMS Framework' ?> - <?= htmlspecialchars((new Setting())->get('site_name', 'general', 'CMS Framework')) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= View::asset('css/admin.css') ?>">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <div class="admin-wrapper">
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-header">
                <a href="<?= BASE_URL ?>admin/dashboard" class="sidebar-brand">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                        <path d="M2 17l10 5 10-5"/>
                        <path d="M2 12l10 5 10-5"/>
                    </svg>
                    <span class="ms-2">CMS</span>
                </a>
                <button class="sidebar-toggle d-md-none" onclick="toggleSidebar()">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <span class="nav-section-title">Main</span>
                    <a href="<?= BASE_URL ?>admin/dashboard" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], '/dashboard') ? 'active' : '' ?>">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                <div class="nav-section">
                    <span class="nav-section-title">Content</span>
                    <a href="<?= BASE_URL ?>admin/pages" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], '/pages') ? 'active' : '' ?>">
                        <i class="bi bi-file-text"></i>
                        <span>Pages</span>
                    </a>
                    <a href="<?= BASE_URL ?>admin/pages" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], '/pages/builder') ? 'active' : '' ?>">
                        <i class="bi bi-collection"></i>
                        <span>Page Builder</span>
                    </a>
                    <a href="#" class="nav-item disabled">
                        <i class="bi bi-layout-text-window"></i>
                        <span>Form Builder</span>
                        <span class="badge bg-secondary ms-auto">Phase 4</span>
                    </a>
                </div>
                <div class="nav-section">
                    <span class="nav-section-title">Management</span>
                    <a href="<?= BASE_URL ?>admin/users" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], '/users') ? 'active' : '' ?>">
                        <i class="bi bi-people"></i>
                        <span>Users</span>
                    </a>
                    <a href="<?= BASE_URL ?>admin/audit-logs" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], '/audit-logs') ? 'active' : '' ?>">
                        <i class="bi bi-journal-text"></i>
                        <span>Audit Logs</span>
                    </a>
                    <a href="<?= BASE_URL ?>admin/settings" class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], '/settings') ? 'active' : '' ?>">
                        <i class="bi bi-gear"></i>
                        <span>Settings</span>
                    </a>
                    <a href="#" class="nav-item disabled">
                        <i class="bi bi-images"></i>
                        <span>Media Library</span>
                        <span class="badge bg-secondary ms-auto">Phase 6</span>
                    </a>
                </div>
                <div class="nav-section">
                    <span class="nav-section-title">System</span>
                    <a href="#" class="nav-item disabled">
                        <i class="bi bi-palette"></i>
                        <span>Themes</span>
                        <span class="badge bg-secondary ms-auto">Phase 5</span>
                    </a>
                    <a href="#" class="nav-item disabled">
                        <i class="bi bi-pencil-square"></i>
                        <span>Blog</span>
                        <span class="badge bg-secondary ms-auto">Phase 6</span>
                    </a>
                </div>
            </nav>
            <div class="sidebar-footer">
                <a href="<?= BASE_URL ?>admin/logout" class="nav-item">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <main class="admin-main">
            <header class="admin-navbar">
                <button class="navbar-toggle d-md-none" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <div class="navbar-search d-none d-md-block">
                    <i class="bi bi-search"></i>
                    <span class="text-muted">Search...</span>
                </div>
                <div class="navbar-right">
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                            <div class="avatar avatar-sm" style="background: #4361ee; color: #fff;">
                                <?= strtoupper(substr(Session::get('username'), 0, 1)) ?>
                            </div>
                            <span class="d-none d-md-inline"><?= htmlspecialchars(Session::get('user_name')) ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text text-muted small"><?= htmlspecialchars(Session::get('role_name')) ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>admin/profile"><i class="bi bi-person me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>admin/settings"><i class="bi bi-gear me-2"></i>Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>admin/logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                </div>
            </header>

            <div class="admin-content">
                <?php if ($flash_error = Session::flash('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show"><?= htmlspecialchars($flash_error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                <?php endif; ?>
                <?php if ($flash_success = Session::flash('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($flash_success) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                <?php endif; ?>
                <?= $content ?? '' ?>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= View::asset('js/admin.js') ?>"></script>
</body>
</html>
