<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Manage Subjects' ?></h5>
    <a href="<?= baseUrl('academics/subject-create') ?>" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Add Subject
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?= baseUrl('academics/subjects') ?>" class="row g-2 mb-3">
            <div class="col-md-4">
                <select name="class_id" class="form-select" onchange="this.form.submit()">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c->id ?>" <?= ($classId ?? '') == $c->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search subjects..."
                           value="<?= htmlspecialchars($search ?? '') ?>">
                    <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </div>
            <div class="col-md-2">
                <a href="<?= baseUrl('academics/subjects') ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="subjectsTable">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Class</th>
                        <th>Type</th>
                        <th>Total Marks</th>
                        <th>Pass Marks</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($subjects)): ?>
                        <?php foreach ($subjects as $sub): ?>
                            <tr>
                                <td><?= htmlspecialchars($sub->name) ?></td>
                                <td><code><?= htmlspecialchars($sub->code) ?></code></td>
                                <td><?= htmlspecialchars($sub->class_name ?? '-') ?></td>
                                <td><span class="badge bg-<?= $sub->type == 'core' ? 'primary' : ($sub->type == 'elective' ? 'success' : ($sub->type == 'language' ? 'info' : 'warning')) ?>"><?= ucfirst($sub->type) ?></span></td>
                                <td><?= (int)$sub->total_marks ?></td>
                                <td><?= (int)$sub->pass_marks ?></td>
                                <td>
                                    <?php if ($sub->deleted_at): ?>
                                        <span class="badge bg-secondary">Deleted</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= baseUrl('academics/chapters/' . $sub->id) ?>" class="btn btn-sm btn-info" title="Chapters">
                                        <i class="fas fa-list"></i>
                                    </a>
                                    <a href="<?= baseUrl('academics/subject-edit/' . $sub->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete-subject" data-id="<?= $sub->id ?>" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">No subjects found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (isset($pagination) && $pagination && $pagination['total_pages'] > 1): ?>
            <?= renderPagination($pagination, baseUrl('academics/subjects')) ?>
        <?php endif; ?>
    </div>
</div>

<form id="deleteSubjectForm" method="POST" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<script>
    $(document).ready(function () {
        $('#subjectsTable').DataTable({
            ordering: true,
            pageLength: 25,
            searching: false,
            language: { lengthMenu: "Show _MENU_ entries" }
        });

        $(document).on('click', '.btn-delete-subject', function () {
            const id = $(this).data('id');
            if (confirm('Are you sure you want to delete this subject? All associated chapters will also be deleted.')) {
                const form = $('#deleteSubjectForm');
                form.attr('action', '<?= baseUrl('academics/subject-delete/') ?>' + id);
                form.submit();
            }
        });
    });
</script>
