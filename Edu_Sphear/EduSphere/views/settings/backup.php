<div class="row g-4">
    <div class="col-12">
        <div class="row g-3">
            <div class="col-md-3">
                <div class="card shadow-sm border-start border-primary border-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0"><i class="fas fa-database fa-2x text-primary"></i></div>
                            <div class="ms-3">
                                <div class="small text-muted">Total Backups</div>
                                <div class="fw-bold fs-5"><?= count($backups) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-start border-success border-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0"><i class="fas fa-check-circle fa-2x text-success"></i></div>
                            <div class="ms-3">
                                <div class="small text-muted">Last Backup</div>
                                <div class="fw-bold fs-6"><?= $last_backup ? formatDateTime($last_backup->created_at) : 'Never' ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-start border-info border-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0"><i class="fas fa-clock fa-2x text-info"></i></div>
                            <div class="ms-3">
                                <div class="small text-muted">Schedule</div>
                                <div class="fw-bold fs-6"><?= ($schedule_config['backup_enabled'] ?? '0') === '1' ? ($schedule_config['backup_frequency'] ?? 'Daily') : 'Disabled' ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-start border-warning border-3">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0"><i class="fas fa-hdd fa-2x text-warning"></i></div>
                            <div class="ms-3">
                                <div class="small text-muted">Retention</div>
                                <div class="fw-bold fs-6"><?= ($schedule_config['backup_retention'] ?? '7') ?> backups</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold"><i class="fas fa-history me-2"></i>Backup History</h6>
                <form method="POST" action="<?= baseUrl('settings/backup/create') ?>" class="d-inline">
                    <?= $csrf_field ?>
                    <input type="hidden" name="type" value="manual">
                    <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('Create a new backup?')">
                        <i class="fas fa-plus-circle me-1"></i>Create Backup
                    </button>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="backupsTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Size</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($backups)): ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">No backups found. Click "Create Backup" to start.</td></tr>
                            <?php else: ?>
                            <?php foreach ($backups as $i => $b): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= Security::sanitizeOutput($b->name) ?></td>
                                <td><?= $b->file_size ? formatBytes($b->file_size) : '-' ?></td>
                                <td><span class="badge bg-<?= $b->type === 'manual' ? 'primary' : ($b->type === 'scheduled' ? 'info' : 'secondary') ?>"><?= ucfirst($b->type) ?></span></td>
                                <td><?= getStatusBadge($b->status) ?></td>
                                <td><?= formatDateTime($b->created_at) ?></td>
                                <td>
                                    <?php if ($b->status === 'completed'): ?>
                                    <a href="<?= baseUrl('settings/backup/download/' . $b->id) ?>" class="btn btn-sm btn-outline-success" title="Download"><i class="fas fa-download"></i></a>
                                    <form method="POST" action="<?= baseUrl('settings/backup/restore/' . $b->id) ?>" class="d-inline" onsubmit="return confirm('Restore will overwrite current data. Continue?')">
                                        <?= $csrf_field ?>
                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Restore"><i class="fas fa-undo"></i></button>
                                    </form>
                                    <?php endif; ?>
                                    <form method="POST" action="<?= baseUrl('settings/backup/delete/' . $b->id) ?>" class="d-inline" onsubmit="return confirm('Delete this backup?')">
                                        <?= $csrf_field ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 fw-bold"><i class="fas fa-cog me-2"></i>Schedule Settings</h6></div>
            <div class="card-body">
                <form method="POST" action="<?= baseUrl('settings/backup/saveSchedule') ?>">
                    <?= $csrf_field ?>
                    <div class="mb-3">
                        <label class="form-label">Auto Backup</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="backup_enabled" value="1" id="backupEnabled" <?= ($schedule_config['backup_enabled'] ?? '0') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="backupEnabled">Enable scheduled backups</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Frequency</label>
                        <select class="form-select" name="backup_frequency">
                            <option value="daily" <?= ($schedule_config['backup_frequency'] ?? 'daily') === 'daily' ? 'selected' : '' ?>>Daily</option>
                            <option value="weekly" <?= ($schedule_config['backup_frequency'] ?? '') === 'weekly' ? 'selected' : '' ?>>Weekly</option>
                            <option value="monthly" <?= ($schedule_config['backup_frequency'] ?? '') === 'monthly' ? 'selected' : '' ?>>Monthly</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Time</label>
                        <input type="time" class="form-control" name="backup_time" value="<?= $schedule_config['backup_time'] ?? '02:00' ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Retention Count</label>
                        <input type="number" class="form-control" name="backup_retention" value="<?= $schedule_config['backup_retention'] ?? '7' ?>" min="1" max="365">
                        <div class="form-text">Number of recent backups to keep. Older backups are auto-deleted.</div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save me-1"></i>Save Schedule</button>
                </form>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 fw-bold"><i class="fas fa-info-circle me-2"></i>Last Backup Details</h6></div>
            <div class="card-body">
                <?php if ($last_backup): ?>
                <div class="mb-2"><strong>Name:</strong> <?= Security::sanitizeOutput($last_backup->name) ?></div>
                <div class="mb-2"><strong>Size:</strong> <?= $last_backup->file_size ? formatBytes($last_backup->file_size) : '-' ?></div>
                <div class="mb-2"><strong>Type:</strong> <?= ucfirst($last_backup->type) ?></div>
                <div class="mb-2"><strong>Date:</strong> <?= formatDateTime($last_backup->created_at) ?></div>
                <div><strong>Status:</strong> <?= getStatusBadge($last_backup->status) ?></div>
                <?php else: ?>
                <p class="text-muted mb-0">No backups have been created yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
function formatBytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    return round($bytes / pow(1024, $pow), $precision) . ' ' . $units[$pow];
}
?>
