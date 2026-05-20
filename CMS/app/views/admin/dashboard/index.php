<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Dashboard</h4>
            <p class="text-muted mb-0">Welcome back, <?= htmlspecialchars($current_user['first_name'] ?: $current_user['username']) ?>!</p>
        </div>
        <div>
            <span class="badge bg-primary bg-opacity-10 text-primary p-2 px-3 rounded-pill">
                <i class="bi bi-clock me-1"></i><?= date('M d, Y') ?>
            </span>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">Total Users</p>
                            <h3 class="fw-bold mb-0"><?= $total_users ?></h3>
                        </div>
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                    </div>
                    <div class="mt-2">
                        <small class="text-success"><i class="bi bi-check-circle"></i> <?= $active_users ?> active</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">Total Pages</p>
                            <h3 class="fw-bold mb-0"><?= $total_pages ?></h3>
                        </div>
                        <div class="stat-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-file-text fs-4"></i>
                        </div>
                    </div>
                    <div class="mt-2">
                        <small class="text-muted"><?= $published_pages ?> pub / <?= $draft_pages ?> draft</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">Your Role</p>
                            <h3 class="fw-bold mb-0"><?= htmlspecialchars($current_user['role_name'] ?? 'N/A') ?></h3>
                        </div>
                        <div class="stat-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-shield-check fs-4"></i>
                        </div>
                    </div>
                    <div class="mt-2">
                        <small class="text-muted"><?= htmlspecialchars($site_name) ?></small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">System</p>
                            <h3 class="fw-bold mb-0">v1.0.0</h3>
                        </div>
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-hdd-stack fs-4"></i>
                        </div>
                    </div>
                    <div class="mt-2">
                        <small class="text-muted">PHP <?= $php_version ?> / <?= $db_driver ?></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <a href="<?= BASE_URL ?>admin/pages/create" class="btn btn-outline-primary w-100 py-3">
                                <i class="bi bi-file-plus fs-4 d-block mb-1"></i>
                                <small>New Page</small>
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="<?= BASE_URL ?>admin/users/create" class="btn btn-outline-primary w-100 py-3">
                                <i class="bi bi-person-plus fs-4 d-block mb-1"></i>
                                <small>Add User</small>
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="<?= BASE_URL ?>admin/settings" class="btn btn-outline-secondary w-100 py-3">
                                <i class="bi bi-gear fs-4 d-block mb-1"></i>
                                <small>Settings</small>
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <button class="btn btn-outline-secondary w-100 py-3 disabled">
                                <i class="bi bi-layout-text-window fs-4 d-block mb-1"></i>
                                <small>Form Builder</small>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Recent Activity</h6>
                    <a href="<?= BASE_URL ?>admin/audit-logs" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php foreach ($recent_activity as $log): ?>
                        <div class="list-group-item py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="activity-icon">
                                    <?php if ($log['action'] === 'create'): ?>
                                        <span class="badge bg-success rounded-circle p-2"><i class="bi bi-plus" style="font-size:10px"></i></span>
                                    <?php elseif ($log['action'] === 'update'): ?>
                                        <span class="badge bg-info rounded-circle p-2"><i class="bi bi-pencil" style="font-size:10px"></i></span>
                                    <?php elseif ($log['action'] === 'delete'): ?>
                                        <span class="badge bg-danger rounded-circle p-2"><i class="bi bi-trash" style="font-size:10px"></i></span>
                                    <?php elseif ($log['action'] === 'login'): ?>
                                        <span class="badge bg-primary rounded-circle p-2"><i class="bi bi-box-arrow-in-right" style="font-size:10px"></i></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary rounded-circle p-2"><i class="bi bi-circle" style="font-size:10px"></i></span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="mb-0 small">
                                        <strong><?= htmlspecialchars($log['first_name'] ?: $log['username']) ?></strong>
                                        <?= htmlspecialchars($log['description'] ?? $log['action'] . ' ' . $log['module']) ?>
                                    </p>
                                    <small class="text-muted"><?= date('M d, H:i', strtotime($log['created_at'])) ?></small>
                                </div>
                                <div>
                                    <span class="badge bg-light text-muted text-capitalize"><?= htmlspecialchars($log['module']) ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php if (empty($recent_activity)): ?>
                        <div class="list-group-item py-4 text-center text-muted">No recent activity</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Recent Pages</h6>
                    <a href="<?= BASE_URL ?>admin/pages" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr><th>Title</th><th>Status</th><th>Updated</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_pages as $page): ?>
                                <tr>
                                    <td class="fw-medium"><?= htmlspecialchars($page['title']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $page['status'] === 'published' ? 'success' : 'secondary' ?> bg-opacity-10 text-<?= $page['status'] === 'published' ? 'success' : 'secondary' ?>">
                                            <?= ucfirst($page['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-muted small"><?= date('M d, Y', strtotime($page['updated_at'])) ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($recent_pages)): ?>
                                <tr><td colspan="3" class="text-center text-muted py-4">No pages yet</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Activity (7 Days)</h6>
                </div>
                <div class="card-body">
                    <?php if (!empty($activity_stats)): ?>
                        <?php $maxCount = max(array_column($activity_stats, 'count')); ?>
                        <?php foreach ($activity_stats as $stat): ?>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <small class="text-muted" style="width:40px; flex-shrink:0;"><?= date('d', strtotime($stat['date'])) ?></small>
                            <div class="progress flex-grow-1" style="height:8px;">
                                <div class="progress-bar bg-primary" style="width:<?= ($stat['count'] / max($maxCount, 1)) * 100 ?>%"></div>
                            </div>
                            <small class="text-muted"><?= $stat['count'] ?></small>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center py-3 small">No activity data yet</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">System Info</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted small">PHP Version</span><span class="small"><?= $php_version ?></span></div>
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted small">Database</span><span class="small"><?= $db_driver ?></span></div>
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted small">Site Name</span><span class="small"><?= htmlspecialchars($site_name) ?></span></div>
                    <div class="d-flex justify-content-between"><span class="text-muted small">CMS Version</span><span class="small">1.0.0</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
