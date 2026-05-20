<div class="row g-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h6 class="m-0 fw-bold"><i class="fas fa-clipboard-list me-2"></i>Audit Logs</h6>
                <div class="d-flex gap-2">
                    <a href="<?= baseUrl('settings/audit/export?' . $_SERVER['QUERY_STRING'] ?? '') ?>" class="btn btn-success btn-sm"><i class="fas fa-file-csv me-1"></i>Export CSV</a>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#cleanModal"><i class="fas fa-trash-alt me-1"></i>Clean Old Logs</button>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" action="<?= baseUrl('settings/audit') ?>" class="row g-2 mb-4">
                    <div class="col-md-3">
                        <label class="form-label small">User</label>
                        <select class="form-select form-select-sm" name="user_id">
                            <option value="">All Users</option>
                            <?php foreach ($users as $u): ?>
                            <option value="<?= $u->id ?>" <?= ($filters['user_id'] ?? '') == $u->id ? 'selected' : '' ?>><?= Security::sanitizeOutput($u->full_name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">Action</label>
                        <select class="form-select form-select-sm" name="action">
                            <option value="">All Actions</option>
                            <?php foreach ($actions as $a): ?>
                            <option value="<?= $a->action ?>" <?= ($filters['action'] ?? '') == $a->action ? 'selected' : '' ?>><?= ucfirst($a->action) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">Module</label>
                        <select class="form-select form-select-sm" name="module">
                            <option value="">All Modules</option>
                            <?php foreach ($modules as $m): ?>
                            <option value="<?= $m->module ?>" <?= ($filters['module'] ?? '') == $m->module ? 'selected' : '' ?>><?= ucfirst($m->module) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">From</label>
                        <input type="date" class="form-control form-control-sm" name="date_from" value="<?= $filters['date_from'] ?? '' ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">To</label>
                        <input type="date" class="form-control form-control-sm" name="date_to" value="<?= $filters['date_to'] ?? '' ?>">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-sm w-100"><i class="fas fa-search"></i></button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover table-sm align-middle" id="auditLogsTable">
                        <thead class="table-light">
                            <tr>
                                <th>Timestamp</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Module</th>
                                <th>Record ID</th>
                                <th>IP Address</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($logs)): ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">No audit logs found.</td></tr>
                            <?php else: ?>
                            <?php foreach ($logs as $log): ?>
                            <tr>
                                <td class="text-nowrap small"><?= formatDateTime($log->created_at) ?></td>
                                <td><?= Security::sanitizeOutput($log->full_name ?? 'System') ?></td>
                                <td><span class="badge bg-info"><?= Security::sanitizeOutput($log->action) ?></span></td>
                                <td><span class="badge bg-secondary"><?= Security::sanitizeOutput($log->module) ?></span></td>
                                <td><?= $log->record_id ?? '-' ?></td>
                                <td class="font-monospace small"><?= Security::sanitizeOutput($log->ip_address) ?></td>
                                <td class="text-truncate" style="max-width:250px" title="<?= Security::sanitizeOutput($log->details) ?>"><?= Security::sanitizeOutput(truncate($log->details, 60)) ?? '-' ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (!empty($pagination) && $pagination['total_pages'] > 1): ?>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small class="text-muted">Showing page <?= $pagination['current_page'] ?> of <?= $pagination['total_pages'] ?> (<?= $pagination['total'] ?> total)</small>
                    <?= renderPagination($pagination, baseUrl('settings/audit?' . http_build_query(array_filter($filters)))) ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cleanModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= baseUrl('settings/audit/clean') ?>">
                <?= $csrf_field ?>
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-trash-alt me-2"></i>Clean Old Audit Logs</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Delete audit logs older than the specified number of days. This action cannot be undone.</p>
                    <div class="mb-3">
                        <label class="form-label">Delete logs older than (days)</label>
                        <input type="number" class="form-control" name="days" value="365" min="1" max="3650">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-1"></i>Clean Logs</button>
                </div>
            </form>
        </div>
    </div>
</div>
