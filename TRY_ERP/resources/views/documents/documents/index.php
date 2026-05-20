<?php $title = 'Documents'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-file-earmark me-2"></i>Documents</h4>
    <div>
        <a href="/documents/upload" class="btn btn-primary"><i class="bi bi-cloud-upload me-1"></i>Upload</a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label small">Module</label>
                <select name="module" class="form-select">
                    <option value="">All</option>
                    <option value="Voucher" <?= $module === 'Voucher' ? 'selected' : '' ?>>Voucher</option>
                    <option value="Invoice" <?= $module === 'Invoice' ? 'selected' : '' ?>>Invoice</option>
                    <option value="Receipt" <?= $module === 'Receipt' ? 'selected' : '' ?>>Receipt</option>
                    <option value="Contract" <?= $module === 'Contract' ? 'selected' : '' ?>>Contract</option>
                    <option value="Other" <?= $module === 'Other' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Filter</button>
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
                        <th>#</th>
                        <th>File Name</th>
                        <th>Module</th>
                        <th>Type</th>
                        <th>Size</th>
                        <th>Uploaded By</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($documents)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No documents found</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($documents as $i => $doc): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <i class="bi bi-file-earmark-<?= getFileIcon($doc->original_name) ?> me-1"></i>
                            <?= e($doc->original_name) ?>
                        </td>
                        <td><span class="badge bg-info"><?= e($doc->module) ?></span></td>
                        <td><?= e($doc->mime_type ?: '-') ?></td>
                        <td><?= formatSize($doc->file_size) ?></td>
                        <td><?= e(($doc->first_name ?? '') . ' ' . ($doc->last_name ?? '')) ?></td>
                        <td><?= format_datetime($doc->created_at) ?></td>
                        <td>
                            <a href="/documents/download/<?= $doc->id ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-download"></i></a>
                            <form method="POST" action="/documents/delete/<?= $doc->id ?>" class="d-inline" onsubmit="return confirm('Delete this document?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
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

<?php
function getFileIcon($name) {
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    return match($ext) {
        'pdf' => 'pdf', 'doc','docx' => 'word', 'xls','xlsx' => 'excel',
        'jpg','jpeg','png','gif' => 'image', default => 'text',
    };
}
function formatSize($bytes) {
    if (!$bytes) return '-';
    $units = ['B', 'KB', 'MB', 'GB'];
    $i = floor(log($bytes, 1024));
    return round($bytes / (1024 ** $i), 1) . ' ' . $units[$i];
}
?>
