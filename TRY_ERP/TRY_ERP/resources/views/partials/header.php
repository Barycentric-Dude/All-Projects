<nav class="navbar navbar-expand-lg navbar-dark bg-primary px-3">
    <div class="container-fluid">
        <button class="btn btn-outline-light btn-sm me-2 d-lg-none" type="button" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>
        <a class="navbar-brand fw-bold" href="/dashboard">
            <i class="bi bi-calculator-fill me-2"></i>TRY ERP
        </a>
        <div class="d-flex align-items-center">
            <?php if (isset($currentEntityId)): ?>
                <span class="text-white-50 me-3 small">
                    <i class="bi bi-building me-1"></i>
                    <?= $currentEntity->company_name ?? 'Select Entity' ?>
                </span>
            <?php endif; ?>
            <a href="/notifications" class="btn btn-outline-light btn-sm me-2 position-relative" title="Notifications">
                <i class="bi bi-bell"></i>
                <?php
                $notifCount = 0;
                if (isset($auth) && $auth->check()):
                    $notifDb = \App::getInstance()->getDatabase();
                    $notifRow = $notifDb->query("SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0", [$auth->id()])->fetch();
                    $notifCount = $notifRow->cnt ?? 0;
                endif;
                ?>
                <?php if ($notifCount > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;"><?= $notifCount ?></span>
                <?php endif; ?>
            </a>
            <div class="dropdown">
                <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-1"></i>
                    <?= e($currentUser->first_name ?? 'User') ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item" href="/settings"><i class="bi bi-gear me-2"></i>Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="/logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>
