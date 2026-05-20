<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                <h6 class="m-0 fw-bold">Admission Applications</h6>
                <div>
                    <a href="<?= baseUrl('admissions/apply') ?>" class="btn btn-success btn-sm" target="_blank"><i class="fas fa-external-link-alt me-1"></i> Public Form</a>
                    <a href="<?= baseUrl('admissions/pending') ?>" class="btn btn-warning btn-sm"><i class="fas fa-clock me-1"></i> Pending</a>
                    <a href="<?= baseUrl('admissions') ?>" class="btn btn-primary btn-sm"><i class="fas fa-list me-1"></i> All</a>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Status</option>
                            <option value="pending" <?= (isset($status) && $status === 'pending') ? 'selected' : '' ?>>Pending</option>
                            <option value="approved" <?= (isset($status) && $status === 'approved') ? 'selected' : '' ?>>Approved</option>
                            <option value="rejected" <?= (isset($status) && $status === 'rejected') ? 'selected' : '' ?>>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Search</label>
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Name or Application #..." value="<?= isset($search) ? $search : '' ?>">
                            <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search"></i></button>
                            <?php if (isset($search) && $search): ?>
                                <a href="<?= baseUrl('admissions') ?>" class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <a href="<?= baseUrl('admissions') ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-redo me-1"></i> Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="admissionsTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Application No</th>
                                <th>Student Name</th>
                                <th>Class</th>
                                <th>Phone</th>
                                <th>Applied Date</th>
                                <th>Status</th>
                                <th style="width: 160px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($applications) > 0): ?>
                                <?php $i = 1 + (isset($pagination) ? ($pagination['offset'] ?? 0) : 0); ?>
                                <?php foreach ($applications as $app): ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><span class="badge bg-secondary"><?= $app->application_no ?></span></td>
                                        <td class="fw-semibold">
                                            <a href="<?= baseUrl('admissions/detail/' . $app->id) ?>" class="text-decoration-none">
                                                <?= $app->first_name ?> <?= $app->last_name ?>
                                            </a>
                                        </td>
                                        <td><?= $app->class_name ?? '-' ?></td>
                                        <td><?= $app->phone ?? '-' ?></td>
                                        <td><?= formatDate($app->created_at) ?></td>
                                        <td><?= getStatusBadge($app->status) ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= baseUrl('admissions/detail/' . $app->id) ?>" class="btn btn-outline-info" title="View"><i class="fas fa-eye"></i></a>
                                                <?php if ($app->status === 'pending'): ?>
                                                    <form method="POST" class="d-inline" action="<?= baseUrl('admissions/approve/' . $app->id) ?>" onsubmit="return confirm('Approve this application? A student account will be created.');">
                                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                                        <button type="submit" class="btn btn-outline-success" title="Approve"><i class="fas fa-check"></i></button>
                                                    </form>
                                                    <button type="button" class="btn btn-outline-danger" title="Reject" data-bs-toggle="modal" data-bs-target="#rejectModal" data-id="<?= $app->id ?>" data-name="<?= $app->first_name ?> <?= $app->last_name ?>"><i class="fas fa-times"></i></button>
                                                <?php endif; ?>
                                                <?php if ($app->status === 'approved'): ?>
                                                    <a href="<?= baseUrl('students/view/' . $app->id) ?>" class="btn btn-outline-primary" title="View Student"><i class="fas fa-user-graduate"></i></a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No applications found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-muted">Showing <?= count($applications) ?> of <?= $pagination['total'] ?> applications</small>
                        <?= renderPagination($pagination, baseUrl('admissions')) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Application</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <p>Are you sure you want to reject the application for <strong id="rejectName"></strong>?</p>
                    <div class="mb-3">
                        <label class="form-label">Remarks (Optional)</label>
                        <textarea name="remarks" class="form-control" rows="3" placeholder="Provide reason for rejection..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"><i class="fas fa-times me-1"></i> Reject Application</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    $('#admissionsTable').DataTable({
        paging: false,
        info: false,
        searching: false,
        ordering: true,
        columnDefs: [
            { orderable: false, targets: [0, 7] }
        ]
    });

    $('#rejectModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const id = button.data('id');
        const name = button.data('name');
        const modal = $(this);
        modal.find('#rejectName').text(name);
        modal.find('form').attr('action', '<?= baseUrl('admissions/reject/') ?>' + id);
    });
});
</script>
