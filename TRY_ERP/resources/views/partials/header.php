<nav class="navbar navbar-expand-lg navbar-dark bg-primary px-3">
    <div class="container-fluid">
        <button class="btn btn-outline-light btn-sm me-2 d-lg-none" type="button" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>
        <a class="navbar-brand fw-bold d-flex align-items-center" href="/dashboard">
            <i class="bi bi-calculator-fill me-2"></i>TRY ERP
            <?php if (isset($currentEntity) && $currentEntity): ?>
            <span class="badge bg-light text-dark ms-2 small px-2 py-1">
                <i class="bi bi-building me-1"></i><?= e($currentEntity->company_name) ?>
            </span>
            <?php endif; ?>
        </a>
        <div class="d-flex align-items-center">
            <?php if (isset($currentEntityId)): ?>
                <div class="dropdown me-3">
                    <button class="btn btn-outline-light btn-sm dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown" title="Switch Entity">
                        <i class="bi bi-building me-1"></i>
                        <span class="small fw-bold"><?= e($currentEntity->company_name ?? 'Select Entity') ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" style="min-width: 250px;">
                        <li><h6 class="dropdown-header"><i class="bi bi-building me-1"></i>Legal Entities</h6></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php
                        $entityDb = \App::getInstance()->getDatabase();
                        $allEntities = $entityDb->query("SELECT id, company_name, base_currency FROM legal_entities WHERE is_active = 1 ORDER BY company_name")->fetchAll();
                        foreach ($allEntities as $e):
                        ?>
                        <li>
                            <form method="POST" action="/entities/select" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="entity_id" value="<?= $e->id ?>">
                                <button type="submit" class="dropdown-item <?= $e->id == $currentEntityId ? 'active fw-bold' : '' ?>">
                                    <i class="bi bi-<?= $e->id == $currentEntityId ? 'check-circle-fill' : 'circle' ?> me-2"></i>
                                    <?= e($e->company_name) ?>
                                    <small class="text-muted ms-1">(<?= e($e->base_currency) ?>)</small>
                                </button>
                            </form>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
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
