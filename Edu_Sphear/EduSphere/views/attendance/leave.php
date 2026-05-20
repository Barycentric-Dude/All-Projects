<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Leave Management' ?></h5>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#applyLeaveModal">
        <i class="fas fa-plus"></i> Apply Leave
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="leaveTable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Applied By</th>
                        <th>Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($leaves)): ?>
                        <?php $i = 1; foreach ($leaves as $l): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($l->applied_by_name ?? 'N/A') ?></td>
                                <td><span class="badge bg-secondary"><?= ucfirst(htmlspecialchars($l->type)) ?></span></td>
                                <td><?= formatDate($l->start_date) ?></td>
                                <td><?= formatDate($l->end_date) ?></td>
                                <td class="fw-semibold text-center"><?= (int)$l->days ?></td>
                                <td><?= htmlspecialchars($l->reason) ?></td>
                                <td>
                                    <?php
                                    $badge = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'];
                                    $label = $badge[$l->status] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?= $label ?>"><?= ucfirst($l->status) ?></span>
                                </td>
                                <td>
                                    <?php if ($l->status === 'pending' && isAdmin()): ?>
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= baseUrl('attendance/leave-approve/' . $l->id) ?>"
                                               class="btn btn-outline-success" title="Approve"
                                               onclick="event.preventDefault(); confirmLeave('<?= $l->id ?>', 'approved')">
                                                <i class="fas fa-check"></i>
                                            </a>
                                            <a href="<?= baseUrl('attendance/leave-approve/' . $l->id) ?>"
                                               class="btn btn-outline-danger" title="Reject"
                                               onclick="event.preventDefault(); confirmLeave('<?= $l->id ?>', 'rejected')">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small"><?= $l->status === 'pending' ? 'Awaiting approval' : ($l->status === 'approved' ? 'Approved' : 'Rejected') ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-3">No leave records found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="applyLeaveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= baseUrl('attendance/leave-create') ?>">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Apply for Leave</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Leave Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="">Select Type</option>
                            <?php foreach ($leaveTypes as $lt): ?>
                                <option value="<?= htmlspecialchars($lt->type) ?>"><?= ucfirst(htmlspecialchars($lt->type)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Start Date <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">End Date <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Number of Days</label>
                        <input type="text" id="leaveDays" class="form-control" readonly value="1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason <span class="text-danger">*</span></label>
                        <textarea name="reason" class="form-control" rows="4" required maxlength="1000" placeholder="Please provide a detailed reason for your leave..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="leaveActionForm" method="POST" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
    <input type="hidden" name="status" id="leaveActionStatus" value="">
</form>

<script>
$(document).ready(function () {
    $('#leaveTable').DataTable({
        ordering: true,
        paging: false,
        info: false,
        searching: true,
        columnDefs: [
            { orderable: false, targets: [6, 8] }
        ]
    });

    function calcDays() {
        const start = $('input[name="start_date"]').val();
        const end = $('input[name="end_date"]').val();
        if (start && end) {
            const s = new Date(start);
            const e = new Date(end);
            const diff = Math.floor((e - s) / (1000 * 60 * 60 * 24)) + 1;
            $('#leaveDays').val(diff > 0 ? diff : 1);
        }
    }

    $('input[name="start_date"], input[name="end_date"]').on('change', calcDays);
});

function confirmLeave(id, status) {
    if (confirm('Are you sure you want to ' + status + ' this leave application?')) {
        $('#leaveActionStatus').val(status);
        const form = $('#leaveActionForm');
        form.attr('action', '<?= baseUrl('attendance/leave-approve/') ?>' + id);
        form.submit();
    }
}
</script>
