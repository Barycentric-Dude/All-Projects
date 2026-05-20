<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Lesson Plans' ?></h5>
    <?php if (isAdmin() || isTeacher()): ?>
        <a href="<?= baseUrl('lessons/plan-create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add New Plan
        </a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?= baseUrl('lessons/plans') ?>" class="row g-2 mb-3">
            <div class="col-md-2">
                <select name="teacher_id" class="form-select form-select-sm">
                    <option value="">All Teachers</option>
                    <?php foreach ($teachers as $t): ?>
                        <option value="<?= $t->id ?>" <?= ($teacherId ?? '') == $t->id ? 'selected' : '' ?>><?= htmlspecialchars($t->full_name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="subject_id" class="form-select form-select-sm">
                    <option value="">All Subjects</option>
                    <?php foreach ($subjects as $s): ?>
                        <option value="<?= $s->id ?>" <?= ($subjectId ?? '') == $s->id ? 'selected' : '' ?>><?= htmlspecialchars($s->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="class_id" class="form-select form-select-sm">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c->id ?>" <?= ($classId ?? '') == $c->id ? 'selected' : '' ?>><?= htmlspecialchars($c->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="draft" <?= ($status ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= ($status ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="completed" <?= ($status ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="from_date" class="form-control form-control-sm" value="<?= htmlspecialchars($fromDate ?? '') ?>" placeholder="From Date">
            </div>
            <div class="col-md-2">
                <input type="date" name="to_date" class="form-control form-control-sm" value="<?= htmlspecialchars($toDate ?? '') ?>" placeholder="To Date">
            </div>
            <div class="col-md-2">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="Search..." value="<?= htmlspecialchars($search ?? '') ?>">
                    <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </div>
            <div class="col-md-2">
                <a href="<?= baseUrl('lessons/plans') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="plansTable">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Subject</th>
                        <th>Class</th>
                        <th>Chapter</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($plans)): ?>
                        <?php foreach ($plans as $p): ?>
                            <tr>
                                <td class="fw-semibold">
                                    <a href="<?= baseUrl('lessons/plan-view/' . $p->id) ?>" class="text-decoration-none">
                                        <?= htmlspecialchars($p->title) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($p->subject_name ?? '-') ?></td>
                                <td><?= htmlspecialchars($p->class_name ?? '-') ?></td>
                                <td><?= htmlspecialchars($p->chapter_name ?? '-') ?></td>
                                <td><?= formatDate($p->planned_date) ?></td>
                                <td>
                                    <?php if ($p->status === 'draft'): ?>
                                        <span class="badge bg-secondary">Draft</span>
                                    <?php elseif ($p->status === 'published'): ?>
                                        <span class="badge bg-success">Published</span>
                                    <?php elseif ($p->status === 'completed'): ?>
                                        <span class="badge bg-primary">Completed</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= baseUrl('lessons/plan-view/' . $p->id) ?>" class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></a>
                                    <?php if (isAdmin() || (isTeacher() && $p->created_by == $user_id)): ?>
                                        <a href="<?= baseUrl('lessons/plan-edit/' . $p->id) ?>" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                                        <button type="button" class="btn btn-sm btn-danger btn-delete-plan" data-id="<?= $p->id ?>" title="Delete"><i class="fas fa-trash"></i></button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">No lesson plans found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (isset($pagination) && $pagination && $pagination['total_pages'] > 1): ?>
            <?= renderPagination($pagination, baseUrl('lessons/plans')) ?>
        <?php endif; ?>
    </div>
</div>

<form id="deletePlanForm" method="POST" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<script>
    $(document).ready(function () {
        $('#plansTable').DataTable({
            ordering: true,
            pageLength: 25,
            searching: false,
            language: { lengthMenu: "Show _MENU_ entries" }
        });

        $(document).on('click', '.btn-delete-plan', function () {
            const id = $(this).data('id');
            if (confirm('Are you sure you want to delete this lesson plan?')) {
                const form = $('#deletePlanForm');
                form.attr('action', '<?= baseUrl('lessons/plan-delete/') ?>' + id);
                form.submit();
            }
        });
    });
</script>
