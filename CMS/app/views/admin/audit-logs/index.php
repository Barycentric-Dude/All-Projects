<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Audit Logs</h4>
            <p class="text-muted mb-0">System activity and events</p>
        </div>
        <div>
            <form method="post" action="<?= BASE_URL ?>admin/audit-logs/clear" class="d-inline" onsubmit="return confirm('Clear all audit logs? This cannot be undone.')">
                <?= Security::csrfField() ?>
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash me-1"></i>Clear Logs
                </button>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="get" action="<?= BASE_URL ?>admin/audit-logs">
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small">Action</label>
                        <select name="action" class="form-select form-select-sm">
                            <option value="">All Actions</option>
                            <?php foreach ($actions as $a): ?>
                            <option value="<?= htmlspecialchars($a['action']) ?>" <?= $filters['action'] === $a['action'] ? 'selected' : '' ?>><?= ucfirst(htmlspecialchars($a['action'])) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Module</label>
                        <select name="module" class="form-select form-select-sm">
                            <option value="">All Modules</option>
                            <?php foreach ($modules as $m): ?>
                            <option value="<?= htmlspecialchars($m['module']) ?>" <?= $filters['module'] === $m['module'] ? 'selected' : '' ?>><?= ucfirst(htmlspecialchars($m['module'])) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">User</label>
                        <select name="user_id" class="form-select form-select-sm">
                            <option value="">All Users</option>
                            <?php foreach ($users as $u): ?>
                            <option value="<?= $u['id'] ?>" <?= $filters['user_id'] == $u['id'] ? 'selected' : '' ?>><?= htmlspecialchars($u['first_name'] ?: $u['username']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Time</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Module</th>
                            <th>Description</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs['data'] as $log): ?>
                        <tr>
                            <td class="text-muted small"><?= date('M d, H:i:s', strtotime($log['created_at'])) ?></td>
                            <td class="small"><?= htmlspecialchars($log['first_name'] ?: $log['username'] ?? 'System') ?></td>
                            <td>
                                <span class="badge bg-<?= $log['action'] === 'create' ? 'success' : ($log['action'] === 'update' ? 'info' : ($log['action'] === 'delete' ? 'danger' : 'secondary')) ?> bg-opacity-10 text-<?= $log['action'] === 'create' ? 'success' : ($log['action'] === 'update' ? 'info' : ($log['action'] === 'delete' ? 'danger' : 'secondary')) ?>">
                                    <?= ucfirst(htmlspecialchars($log['action'])) ?>
                                </span>
                            </td>
                            <td class="small text-muted text-capitalize"><?= htmlspecialchars($log['module']) ?></td>
                            <td class="small"><?= htmlspecialchars($log['description'] ?? '-') ?></td>
                            <td class="small text-muted"><?= htmlspecialchars($log['ip_address'] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($logs['data'])): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">No audit logs found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if ($logs['pages'] > 1): ?>
        <div class="card-footer bg-white">
            <nav>
                <ul class="pagination pagination-sm mb-0 justify-content-center">
                    <?php for ($i = 1; $i <= $logs['pages']; $i++): ?>
                    <li class="page-item <?= $i === $logs['page'] ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?><?= !empty($filters['action']) ? '&action=' . urlencode($filters['action']) : '' ?><?= !empty($filters['module']) ? '&module=' . urlencode($filters['module']) : '' ?><?= !empty($filters['user_id']) ? '&user_id=' . $filters['user_id'] : '' ?>"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>
