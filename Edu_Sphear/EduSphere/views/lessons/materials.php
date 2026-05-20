<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Teaching Materials' ?></h5>
    <?php if (isAdmin() || isTeacher()): ?>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#uploadMaterialModal">
            <i class="fas fa-upload"></i> Upload Material
        </button>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?= baseUrl('lessons/materials') ?>" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="subject_id" class="form-select form-select-sm">
                    <option value="">All Subjects</option>
                    <?php foreach ($subjects as $s): ?>
                        <option value="<?= $s->id ?>" <?= ($subjectId ?? '') == $s->id ? 'selected' : '' ?>><?= htmlspecialchars($s->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    <option value="notes" <?= ($type ?? '') === 'notes' ? 'selected' : '' ?>>Notes</option>
                    <option value="presentation" <?= ($type ?? '') === 'presentation' ? 'selected' : '' ?>>Presentation</option>
                    <option value="video" <?= ($type ?? '') === 'video' ? 'selected' : '' ?>>Video</option>
                    <option value="audio" <?= ($type ?? '') === 'audio' ? 'selected' : '' ?>>Audio</option>
                    <option value="reference" <?= ($type ?? '') === 'reference' ? 'selected' : '' ?>>Reference</option>
                    <option value="other" <?= ($type ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="Search materials..." value="<?= htmlspecialchars($search ?? '') ?>">
                    <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </div>
            <div class="col-md-2">
                <a href="<?= baseUrl('lessons/materials') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <div class="row g-3">
            <?php if (!empty($materials)): ?>
                <?php foreach ($materials as $m): ?>
                    <?php
                        $icon = 'fas fa-file';
                        $bgClass = 'bg-secondary';
                        switch ($m->file_type) {
                            case 'notes':
                                $icon = 'fas fa-file-alt';
                                $bgClass = 'bg-info';
                                break;
                            case 'presentation':
                                $icon = 'fas fa-file-powerpoint';
                                $bgClass = 'bg-danger';
                                break;
                            case 'video':
                                $icon = 'fas fa-video';
                                $bgClass = 'bg-warning';
                                break;
                            case 'audio':
                                $icon = 'fas fa-music';
                                $bgClass = 'bg-purple';
                                break;
                            case 'reference':
                                $icon = 'fas fa-book';
                                $bgClass = 'bg-success';
                                break;
                        }
                        $fileSizeFormatted = $m->file_size > 1048576 ? round($m->file_size / 1048576, 1) . ' MB' : round($m->file_size / 1024, 1) . ' KB';
                    ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="card shadow-sm h-100">
                            <div class="card-body text-center">
                                <div class="display-4 mb-2">
                                    <i class="<?= $icon ?> <?= $bgClass ?> text-white p-3 rounded-circle"></i>
                                </div>
                                <h6 class="card-title text-truncate" title="<?= htmlspecialchars($m->title) ?>"><?= htmlspecialchars($m->title) ?></h6>
                                <p class="card-text small text-muted mb-1"><?= htmlspecialchars($m->subject_name ?? '-') ?></p>
                                <span class="badge <?= $bgClass ?> bg-opacity-25 text-dark mb-2"><?= ucfirst($m->file_type) ?></span>
                                <div class="small text-muted">
                                    <i class="fas fa-file me-1"></i><?= $fileSizeFormatted ?>
                                    <span class="mx-1">|</span>
                                    <i class="fas fa-download me-1"></i><?= (int)$m->download_count ?> downloads
                                </div>
                                <div class="small text-muted mb-2"><?= formatDate($m->created_at) ?></div>
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="<?= baseUrl('lessons/material-download/' . $m->id) ?>" class="btn btn-sm btn-outline-primary" title="Download">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <?php if (isAdmin() || (isTeacher() && $m->uploaded_by == $user_id)): ?>
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete-material" data-id="<?= $m->id ?>" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted py-5">
                    <i class="fas fa-folder-open fa-3x mb-3"></i>
                    <p>No materials found. Upload your first teaching material!</p>
                </div>
            <?php endif; ?>
        </div>

        <?php if (isset($pagination) && $pagination && $pagination['total_pages'] > 1): ?>
            <?= renderPagination($pagination, baseUrl('lessons/materials')) ?>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="uploadMaterialModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= baseUrl('lessons/material-upload') ?>" enctype="multipart/form-data">
                <?= $csrf_field ?>
                <div class="modal-header">
                    <h6 class="modal-title">Upload Teaching Material</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control form-control-sm" required maxlength="200">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject <span class="text-danger">*</span></label>
                        <select name="subject_id" class="form-select form-select-sm" required>
                            <option value="">Select Subject</option>
                            <?php foreach ($subjects as $s): ?>
                                <option value="<?= $s->id ?>"><?= htmlspecialchars($s->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File Type <span class="text-danger">*</span></label>
                        <select name="file_type" class="form-select form-select-sm" required>
                            <option value="">Select Type</option>
                            <option value="notes">Notes</option>
                            <option value="presentation">Presentation</option>
                            <option value="video">Video</option>
                            <option value="audio">Audio</option>
                            <option value="reference">Reference</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control form-control-sm" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File <span class="text-danger">*</span></label>
                        <input type="file" name="material_file" class="form-control form-control-sm" required>
                        <small class="text-muted">Allowed: PDF, PPT, DOC, MP4, MP3, JPG, PNG, ZIP, TXT (max: <?= ini_get('upload_max_filesize') ?>)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-upload"></i> Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="deleteMaterialForm" method="POST" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<script>
    $(document).ready(function () {
        $(document).on('click', '.btn-delete-material', function () {
            const id = $(this).data('id');
            if (confirm('Are you sure you want to delete this material?')) {
                const form = $('#deleteMaterialForm');
                form.attr('action', '<?= baseUrl('lessons/material-delete/') ?>' + id);
                form.submit();
            }
        });
    });
</script>
