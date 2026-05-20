<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                <h6 class="m-0 fw-bold">All Teachers</h6>
                <div>
                    <a href="<?= baseUrl('teachers/allocate') ?>" class="btn btn-info btn-sm me-1">
                        <i class="fas fa-tasks"></i> Subject Allocation
                    </a>
                    <a href="<?= baseUrl('teachers/add') ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add New Teacher
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Department</label>
                        <select name="department" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Departments</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?= $dept->department ?>" <?= (isset($department) && $department == $dept->department) ? 'selected' : '' ?>><?= $dept->department ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Search</label>
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Name, ID, Department..." value="<?= isset($search) ? $search : '' ?>">
                            <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search"></i></button>
                            <?php if (isset($search) && $search): ?>
                                <a href="<?= baseUrl('teachers') ?>" class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="teachersTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 40px">#</th>
                                <th>Employee ID</th>
                                <th style="width: 50px">Photo</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Designation</th>
                                <th>Subjects</th>
                                <th>Status</th>
                                <th style="width: 120px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($teachers) > 0): ?>
                                <?php $i = 1 + ($pagination['offset'] ?? 0); ?>
                                <?php foreach ($teachers as $teacher): ?>
                                    <?php
                                    $subjectCount = 0;
                                    if ($teacher->id) {
                                        $cnt = $this->db->query("SELECT COUNT(*) as cnt FROM teacher_subjects WHERE teacher_id = ?")->bind(1, $teacher->id)->single();
                                        $subjectCount = $cnt->cnt ?? 0;
                                    }
                                    ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><span class="badge bg-secondary"><?= $teacher->teacher_id ?></span></td>
                                        <td>
                                            <img src="<?= getAvatar($teacher->first_name . ' ' . $teacher->last_name, 36) ?>" alt="" class="rounded-circle" width="36" height="36">
                                        </td>
                                        <td class="fw-semibold">
                                            <a href="<?= baseUrl('teachers/show/' . $teacher->id) ?>" class="text-decoration-none">
                                                <?= $teacher->first_name ?> <?= $teacher->last_name ?>
                                            </a>
                                        </td>
                                        <td><?= $teacher->department ?? '-' ?></td>
                                        <td><?= $teacher->designation ?? '-' ?></td>
                                        <td>
                                            <?php if ($subjectCount > 0): ?>
                                                <span class="badge bg-info"><?= $subjectCount ?> Subject<?= $subjectCount > 1 ? 's' : '' ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-muted">Not assigned</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= getStatusBadge($teacher->status) ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= baseUrl('teachers/show/' . $teacher->id) ?>" class="btn btn-outline-info" title="View"><i class="fas fa-eye"></i></a>
                                                <a href="<?= baseUrl('teachers/edit/' . $teacher->id) ?>" class="btn btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                                <button type="button" class="btn btn-outline-danger" title="Delete" onclick="deleteTeacher(<?= $teacher->id ?>, '<?= $teacher->first_name ?> <?= $teacher->last_name ?>')"><i class="fas fa-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">No teachers found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-muted">Showing <?= count($teachers) ?> of <?= $pagination['total'] ?> teachers</small>
                        <?= renderPagination($pagination, baseUrl('teachers')) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" style="display:none">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<script>
function deleteTeacher(id, name) {
    if (confirm(`Are you sure you want to delete ${name}? This action can be undone.`)) {
        const form = document.getElementById('deleteForm');
        form.action = `<?= baseUrl('teachers/delete/') ?>${id}`;
        form.submit();
    }
}

$(document).ready(function () {
    $('#teachersTable').DataTable({
        paging: false,
        info: false,
        searching: false,
        ordering: true,
        columnDefs: [
            { orderable: false, targets: [0, 2, 6, 7, 8] }
        ]
    });
});
</script>
