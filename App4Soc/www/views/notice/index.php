<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Notices</h5>
    <?php if (Auth::checkRole(['super_admin','secretary','chairman'])): ?>
    <a href="<?= url('notices/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Notice</a>
    <?php endif; ?>
</div>

<div class="row g-3">
    <?php foreach ($notices as $n): ?>
    <div class="col-md-6">
        <div class="widget-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="mb-1"><?= e($n['title']) ?></h6>
                    <small class="text-muted"><?= e($n['notice_type']) ?> | <?= formatDateTime($n['published_at'] ?: $n['created_at']) ?></small>
                </div>
                <div>
                    <?= statusBadge($n['priority']) ?>
                    <?= statusBadge($n['status']) ?>
                </div>
            </div>
            <p class="mt-2 mb-2"><?= nl2br(e(truncate($n['content'], 200))) ?></p>
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">By: <?= e($n['published_by_name'] ?? '-') ?></small>
                <div>
                    <?php if ($n['status'] == 'draft' && Auth::checkRole(['super_admin','secretary','chairman'])): ?>
                    <a href="<?= url('notices/publish/' . $n['id']) ?>" class="btn btn-sm btn-success"><i class="bi bi-send"></i> Publish</a>
                    <a href="<?= url('notices/edit/' . $n['id']) ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                    <?php endif; ?>
                    <a href="<?= url('notices/delete/' . $n['id']) ?>" class="btn btn-sm btn-danger btn-delete"><i class="bi bi-trash"></i></a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($notices)): ?>
    <div class="col-12"><p class="text-muted text-center">No notices yet</p></div>
    <?php endif; ?>
</div>
