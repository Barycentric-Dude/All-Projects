<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Manage Assignments' ?></h5>
    <?php if (isAdmin() || isTeacher()): ?>
        <a href="<?= baseUrl('assignments/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Create Assignment
        </a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?= baseUrl('assignments') ?>" class="row g-2 mb-3">
            <div class="col-md-2">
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
                <select name="subject_id" class="form-select form-select-sm">
                    <option value="">All Subjects</option>
                    <?php foreach ($subjects as $s): ?>
                        <option value="<?= $s->id ?>" <?= ($subjectId ?? '') == $s->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    <option value="homework" <?= ($type ?? '') === 'homework' ? 'selected' : '' ?>>Homework</option>
                    <option value="classwork" <?= ($type ?? '') === 'classwork' ? 'selected' : '' ?>>Classwork</option>
                    <option value="project" <?= ($type ?? '') === 'project' ? 'selected' : '' ?>>Project</option>
                    <option value="quiz" <?= ($type ?? '') === 'quiz' ? 'selected' : '' ?>>Quiz</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="active" <?= ($status ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="overdue" <?= ($status ?? '') === 'overdue' ? 'selected' : '' ?>>Overdue</option>
                </select>
            </div>
            <div class="col-md-2">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="Search..."
                           value="<?= htmlspecialchars($search ?? '') ?>">
                    <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </div>
            <div class="col-md-2">
                <a href="<?= baseUrl('assignments') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="assignmentsTable">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Subject</th>
                        <th>Class</th>
                        <th>Due Date</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Submissions</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($assignments)): ?>
                        <?php foreach ($assignments as $a): ?>
                            <?php
                                $isOverdue = strtotime($a->due_date) < strtotime(date('Y-m-d'));
                                $submissionRatio = $a->submission_count > 0 ? round(($a->graded_count / $a->submission_count) * 100) : 0;
                            ?>
                            <tr>
                                <td class="fw-semibold">
                                    <a href="<?= baseUrl('assignments/show/' . $a->id) ?>" class="text-decoration-none">
                                        <?= htmlspecialchars($a->title) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($a->subject_name ?? '-') ?></td>
                                <td><?= htmlspecialchars($a->class_name ?? '-') ?></td>
                                <td>
                                    <span class="<?= $isOverdue ? 'text-danger fw-bold' : '' ?>">
                                        <?= formatDate($a->due_date) ?>
                                    </span>
                                </td>
                                <td><span class="badge bg-info"><?= ucfirst($a->assignment_type) ?></span></td>
                                <td>
                                    <?php if ($isOverdue): ?>
                                        <span class="badge bg-danger">Overdue</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= $a->submission_count ?> / <span class="text-muted">submitted</span>
                                    <?php if ($a->graded_count > 0): ?>
                                        <br><small class="text-success"><?= $a->graded_count ?> graded (<?= $submissionRatio ?>%)</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= baseUrl('assignments/show/' . $a->id) ?>" class="btn btn-sm btn-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <?php if (isAdmin() || isTeacher()): ?>
                                        <a href="<?= baseUrl('assignments/edit/' . $a->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger btn-delete-assignment" data-id="<?= $a->id ?>" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">No assignments found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (isset($pagination) && $pagination && $pagination['total_pages'] > 1): ?>
            <?= renderPagination($pagination, baseUrl('assignments')) ?>
        <?php endif; ?>
    </div>
</div>

<form id="deleteAssignmentForm" method="POST" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<script>
    $(document).ready(function () {
        $('#assignmentsTable').DataTable({
            ordering: true,
            pageLength: 25,
            searching: false,
            language: { lengthMenu: "Show _MENU_ entries" }
        });

        $(document).on('click', '.btn-delete-assignment', function () {
            const id = $(this).data('id');
            if (confirm('Are you sure you want to delete this assignment?')) {
                const form = $('#deleteAssignmentForm');
                form.attr('action', '<?= baseUrl('assignments/delete/') ?>' + id);
                form.submit();
            }
        });
    });
</script>
