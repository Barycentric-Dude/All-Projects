<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Manage Exams' ?></h5>
    <a href="<?= baseUrl('exams/create') ?>" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Create Exam
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?= baseUrl('exams') ?>" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="class_id" class="form-select form-select-sm">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c->id ?>" <?= ($classId ?? '') == $c->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    <option value="unit_test" <?= ($type ?? '') === 'unit_test' ? 'selected' : '' ?>>Unit Test</option>
                    <option value="mid_term" <?= ($type ?? '') === 'mid_term' ? 'selected' : '' ?>>Mid Term</option>
                    <option value="final" <?= ($type ?? '') === 'final' ? 'selected' : '' ?>>Final</option>
                    <option value="quiz" <?= ($type ?? '') === 'quiz' ? 'selected' : '' ?>>Quiz</option>
                    <option value="monthly" <?= ($type ?? '') === 'monthly' ? 'selected' : '' ?>>Monthly</option>
                    <option value="quarterly" <?= ($type ?? '') === 'quarterly' ? 'selected' : '' ?>>Quarterly</option>
                    <option value="half_yearly" <?= ($type ?? '') === 'half_yearly' ? 'selected' : '' ?>>Half Yearly</option>
                    <option value="annual" <?= ($type ?? '') === 'annual' ? 'selected' : '' ?>>Annual</option>
                    <option value="entrance" <?= ($type ?? '') === 'entrance' ? 'selected' : '' ?>>Entrance</option>
                    <option value="other" <?= ($type ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="published" <?= ($status ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= ($status ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
            </div>
            <div class="col-md-3">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="Search exams..."
                           value="<?= htmlspecialchars($search ?? '') ?>">
                    <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </div>
            <div class="col-md-2">
                <a href="<?= baseUrl('exams') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="examsTable">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Class</th>
                        <th>Date</th>
                        <th>Subjects</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($exams)): ?>
                        <?php foreach ($exams as $e): ?>
                            <tr>
                                <td class="fw-semibold">
                                    <a href="<?= baseUrl('exams/show/' . $e->id) ?>" class="text-decoration-none">
                                        <?= htmlspecialchars($e->title) ?>
                                    </a>
                                </td>
                                <td><span class="badge bg-info"><?= ucwords(str_replace('_', ' ', $e->type)) ?></span></td>
                                <td><?= htmlspecialchars($e->class_name ?? '-') ?></td>
                                <td><?= formatDate($e->exam_date) ?></td>
                                <td><span class="badge bg-secondary"><?= (int)$e->subject_count ?> subjects</span></td>
                                <td>
                                    <?php if ($e->is_published): ?>
                                        <span class="badge bg-success">Published</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">Draft</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= baseUrl('exams/show/' . $e->id) ?>" class="btn btn-sm btn-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= baseUrl('exams/edit/' . $e->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete-exam" data-id="<?= $e->id ?>" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">No exams found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (isset($pagination) && $pagination && $pagination['total_pages'] > 1): ?>
            <?= renderPagination($pagination, baseUrl('exams')) ?>
        <?php endif; ?>
    </div>
</div>

<form id="deleteExamForm" method="POST" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<script>
    $(document).ready(function () {
        $('#examsTable').DataTable({
            ordering: true,
            pageLength: 25,
            searching: false,
            language: { lengthMenu: "Show _MENU_ entries" }
        });

        $(document).on('click', '.btn-delete-exam', function () {
            const id = $(this).data('id');
            if (confirm('Are you sure you want to delete this exam?')) {
                const form = $('#deleteExamForm');
                form.attr('action', '<?= baseUrl('exams/delete/') ?>' + id);
                form.submit();
            }
        });
    });
</script>
