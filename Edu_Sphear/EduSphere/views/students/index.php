<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                <h6 class="m-0 fw-bold">All Students</h6>
                <a href="<?= baseUrl('students/add') ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Add New Student
                </a>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label">Class</label>
                        <select name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Classes</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?= $class->id ?>" <?= (isset($classId) && $classId == $class->id) ? 'selected' : '' ?>><?= $class->name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Division</label>
                        <select name="division_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Divisions</option>
                            <?php foreach ($divisions as $div): ?>
                                <option value="<?= $div->id ?>" <?= (isset($divisionId) && $divisionId == $div->id) ? 'selected' : '' ?>><?= $div->name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Status</option>
                            <option value="active" <?= (isset($status) && $status === 'active') ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= (isset($status) && $status === 'inactive') ? 'selected' : '' ?>>Inactive</option>
                            <option value="suspended" <?= (isset($status) && $status === 'suspended') ? 'selected' : '' ?>>Suspended</option>
                            <option value="graduated" <?= (isset($status) && $status === 'graduated') ? 'selected' : '' ?>>Graduated</option>
                            <option value="transferred" <?= (isset($status) && $status === 'transferred') ? 'selected' : '' ?>>Transferred</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Search</label>
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Name, ID, Roll, Phone..." value="<?= isset($search) ? $search : '' ?>">
                            <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search"></i></button>
                            <?php if (isset($search) && $search): ?>
                                <a href="<?= baseUrl('students') ?>" class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="studentsTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 40px">#</th>
                                <th style="width: 50px">Photo</th>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Class</th>
                                <th>Roll No</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th style="width: 120px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($students) > 0): ?>
                                <?php $i = 1 + ($pagination['offset'] ?? 0); ?>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td>
                                            <img src="<?= getAvatar($student->first_name . ' ' . $student->last_name, 36) ?>" alt="" class="rounded-circle" width="36" height="36">
                                        </td>
                                        <td><span class="badge bg-secondary"><?= $student->student_id ?></span></td>
                                        <td class="fw-semibold">
                                            <a href="<?= baseUrl('students/show/' . $student->id) ?>" class="text-decoration-none">
                                                <?= $student->first_name ?> <?= $student->last_name ?>
                                            </a>
                                        </td>
                                        <td><?= $student->class_name ?? '-' ?></td>
                                        <td><?= $student->roll_number ?? '-' ?></td>
                                        <td><?= $student->phone ?? '-' ?></td>
                                        <td><?= getStatusBadge($student->status) ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= baseUrl('students/show/' . $student->id) ?>" class="btn btn-outline-info" title="View"><i class="fas fa-eye"></i></a>
                                                <a href="<?= baseUrl('students/edit/' . $student->id) ?>" class="btn btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                                <button type="button" class="btn btn-outline-danger" title="Delete" onclick="deleteStudent(<?= $student->id ?>, '<?= $student->first_name ?> <?= $student->last_name ?>')"><i class="fas fa-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">No students found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-muted">Showing <?= count($students) ?> of <?= $pagination['total'] ?> students</small>
                        <?= renderPagination($pagination, baseUrl('students')) ?>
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
function deleteStudent(id, name) {
    if (confirm(`Are you sure you want to delete ${name}? This action can be undone.`)) {
        const form = document.getElementById('deleteForm');
        form.action = `<?= baseUrl('students/delete/') ?>${id}`;
        form.submit();
    }
}

$(document).ready(function () {
    $('#studentsTable').DataTable({
        paging: false,
        info: false,
        searching: false,
        ordering: true,
        columnDefs: [
            { orderable: false, targets: [0, 1, 7, 8] }
        ]
    });
});
</script>
