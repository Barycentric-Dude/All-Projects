<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                <h6 class="m-0 fw-bold">All Staff</h6>
                <a href="<?= baseUrl('staff/add') ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Add New Staff
                </a>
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
                                <a href="<?= baseUrl('staff') ?>" class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="staffTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 40px">#</th>
                                <th>Staff ID</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Designation</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th style="width: 120px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($staff) > 0): ?>
                                <?php $i = 1 + ($pagination['offset'] ?? 0); ?>
                                <?php foreach ($staff as $member): ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><span class="badge bg-secondary"><?= $member->staff_id ?></span></td>
                                        <td class="fw-semibold"><?= $member->first_name ?> <?= $member->last_name ?></td>
                                        <td><?= $member->department ?? '-' ?></td>
                                        <td><?= $member->designation ?? '-' ?></td>
                                        <td><?= $member->phone ?? '-' ?></td>
                                        <td><?= getStatusBadge($member->status) ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= baseUrl('staff/edit/' . $member->id) ?>" class="btn btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                                <button type="button" class="btn btn-outline-danger" title="Delete" onclick="deleteStaff(<?= $member->id ?>, '<?= $member->first_name ?> <?= $member->last_name ?>')"><i class="fas fa-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No staff found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-muted">Showing <?= count($staff) ?> of <?= $pagination['total'] ?> staff</small>
                        <?= renderPagination($pagination, baseUrl('staff')) ?>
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
function deleteStaff(id, name) {
    if (confirm(`Are you sure you want to delete ${name}? This action can be undone.`)) {
        const form = document.getElementById('deleteForm');
        form.action = `<?= baseUrl('staff/delete/') ?>${id}`;
        form.submit();
    }
}

$(document).ready(function () {
    $('#staffTable').DataTable({
        paging: false,
        info: false,
        searching: false,
        ordering: true,
        columnDefs: [
            { orderable: false, targets: [0, 6, 7] }
        ]
    });
});
</script>
