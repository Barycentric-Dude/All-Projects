<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Online Exams' ?></h5>
    <a href="<?= baseUrl('online-exams/create') ?>" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Create Online Exam
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?= baseUrl('online-exams') ?>" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="active" <?= ($status ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= ($status ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="Search online exams..."
                           value="<?= htmlspecialchars($search ?? '') ?>">
                    <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </div>
            <div class="col-md-2">
                <a href="<?= baseUrl('online-exams') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="onlineExamsTable">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Duration</th>
                        <th>Questions</th>
                        <th>Max Marks</th>
                        <th>Valid From</th>
                        <th>Valid To</th>
                        <th>Attempts</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($exams)): ?>
                        <?php foreach ($exams as $e): ?>
                            <?php
                                $now = time();
                                $from = strtotime($e->valid_from);
                                $to = strtotime($e->valid_to);
                            ?>
                            <tr>
                                <td class="fw-semibold">
                                    <a href="<?= baseUrl('online-exams/results/' . $e->id) ?>" class="text-decoration-none">
                                        <?= htmlspecialchars($e->title) ?>
                                    </a>
                                </td>
                                <td><?= $e->duration_minutes ?> min</td>
                                <td><span class="badge bg-secondary"><?= (int)$e->question_count ?></span></td>
                                <td class="fw-bold"><?= (float)$e->max_marks ?></td>
                                <td><?= formatDateTime($e->valid_from) ?></td>
                                <td><?= formatDateTime($e->valid_to) ?></td>
                                <td><span class="badge bg-info"><?= (int)$e->attempt_count ?></span></td>
                                <td>
                                    <?php if ($e->is_active): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Inactive</span>
                                    <?php endif; ?>
                                    <?php if ($now < $from): ?>
                                        <br><small class="text-warning">Upcoming</small>
                                    <?php elseif ($now > $to): ?>
                                        <br><small class="text-muted">Expired</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= baseUrl('online-exams/edit/' . $e->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= baseUrl('online-exams/results/' . $e->id) ?>" class="btn btn-sm btn-info" title="Results">
                                        <i class="fas fa-chart-bar"></i>
                                    </a>
                                    <form method="POST" action="<?= baseUrl('online-exams/toggle-status/' . $e->id) ?>" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                        <button type="submit" class="btn btn-sm btn-<?= $e->is_active ? 'secondary' : 'success' ?>" title="<?= $e->is_active ? 'Deactivate' : 'Activate' ?>">
                                            <i class="fas fa-<?= $e->is_active ? 'pause' : 'play' ?>"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete-online-exam" data-id="<?= $e->id ?>" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-3">No online exams found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (isset($pagination) && $pagination && $pagination['total_pages'] > 1): ?>
            <?= renderPagination($pagination, baseUrl('online-exams')) ?>
        <?php endif; ?>
    </div>
</div>

<form id="deleteOnlineExamForm" method="POST" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<script>
    $(document).ready(function () {
        $('#onlineExamsTable').DataTable({
            ordering: true,
            pageLength: 25,
            searching: false,
            language: { lengthMenu: "Show _MENU_ entries" }
        });

        $(document).on('click', '.btn-delete-online-exam', function () {
            const id = $(this).data('id');
            if (confirm('Delete this online exam? This action cannot be undone.')) {
                const form = $('#deleteOnlineExamForm');
                form.attr('action', '<?= baseUrl('online-exams/delete/') ?>' + id);
                form.submit();
            }
        });
    });
</script>