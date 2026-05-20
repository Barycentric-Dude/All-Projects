<div class="card shadow">
    <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
        <h6 class="m-0 fw-bold">Outstanding Fee Report</h6>
        <div>
            <button type="button" class="btn btn-warning btn-sm" id="sendReminderBtn" style="display:none">
                <i class="fas fa-bell"></i> Send Reminder
            </button>
            <a href="<?= baseUrl('fees/export-report?type=outstanding' . (isset($classId) && $classId ? '&class_id=' . $classId : '') . (isset($dateFrom) && $dateFrom ? '&date_from=' . $dateFrom : '') . (isset($dateTo) && $dateTo ? '&date_to=' . $dateTo : '')) ?>" class="btn btn-success btn-sm">
                <i class="fas fa-file-csv"></i> Export CSV
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-3">
                <label class="form-label">Class</label>
                <select name="class_id" class="form-select form-select-sm">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?= $class->id ?>" <?= (isset($classId) && $classId == $class->id) ? 'selected' : '' ?>><?= $class->name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Division</label>
                <select name="division_id" class="form-select form-select-sm">
                    <option value="">All Divisions</option>
                    <?php foreach ($divisions as $div): ?>
                        <option value="<?= $div->id ?>" <?= (isset($divisionId) && $divisionId == $div->id) ? 'selected' : '' ?>><?= $div->name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Date From</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="<?= isset($dateFrom) ? $dateFrom : '' ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Date To</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="<?= isset($dateTo) ? $dateTo : '' ?>">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary btn-sm me-1"><i class="fas fa-filter"></i> Filter</button>
                <a href="<?= baseUrl('fees/outstanding') ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-times"></i></a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="outstandingTable">
                <thead class="table-light">
                    <tr>
                        <th style="width: 40px"><input type="checkbox" id="selectAll"></th>
                        <th>Student</th>
                        <th>Class</th>
                        <th class="text-end">Total Due</th>
                        <th class="text-end">Paid</th>
                        <th class="text-end">Outstanding</th>
                        <th>Due Date</th>
                        <th>Days Overdue</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($outstanding) > 0): ?>
                        <?php foreach ($outstanding as $o): ?>
                            <?php $overdueDays = (strtotime($o->due_date) < time()) ? floor((time() - strtotime($o->due_date)) / 86400) : 0; ?>
                            <tr class="<?= $overdueDays > 30 ? 'table-danger' : ($overdueDays > 15 ? 'table-warning' : '') ?>">
                                <td><input type="checkbox" class="student-checkbox" value="<?= $o->student_id ?>"></td>
                                <td class="fw-semibold">
                                    <a href="<?= baseUrl('fees/student-ledger/' . $o->student_id) ?>" class="text-decoration-none">
                                        <?= $o->first_name ?> <?= $o->last_name ?>
                                    </a>
                                    <br><small class="text-muted"><?= $o->student_code ?></small>
                                </td>
                                <td><?= $o->class_name ?? '-' ?></td>
                                <td class="text-end"><?= formatMoney($o->total_amount) ?></td>
                                <td class="text-end text-success"><?= formatMoney($o->paid_amount) ?></td>
                                <td class="text-end fw-bold text-danger"><?= formatMoney($o->due_amount) ?></td>
                                <td><?= formatDate($o->due_date) ?></td>
                                <td>
                                    <?php if ($overdueDays > 0): ?>
                                        <span class="badge bg-<?= $overdueDays > 30 ? 'danger' : ($overdueDays > 15 ? 'warning' : 'secondary') ?>">
                                            <?= $overdueDays ?> days
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Not due</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= getStatusBadge($o->status) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No outstanding fees found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td></td>
                        <td colspan="2">Total</td>
                        <td class="text-end"><?= formatMoney($totalDue) ?></td>
                        <td class="text-end text-success"><?= formatMoney($totalPaid) ?></td>
                        <td class="text-end text-danger"><?= formatMoney($totalOutstanding) ?></td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<form id="reminderForm" method="POST" style="display:none">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
    <input type="hidden" name="student_ids" id="reminderStudentIds">
</form>

<script>
$(document).ready(function () {
    $('#outstandingTable').DataTable({
        paging: false,
        info: false,
        searching: false,
        ordering: true,
        columnDefs: [{ orderable: false, targets: [0, 8] }]
    });

    $('#selectAll').change(function () {
        $('.student-checkbox').prop('checked', this.checked);
        toggleReminderBtn();
    });

    $(document).on('change', '.student-checkbox', function () {
        toggleReminderBtn();
    });

    function toggleReminderBtn() {
        const checked = $('.student-checkbox:checked').length;
        $('#sendReminderBtn').toggle(checked > 0);
    }

    $('#sendReminderBtn').click(function () {
        const ids = [];
        $('.student-checkbox:checked').each(function () {
            ids.push($(this).val());
        });
        if (ids.length === 0) return;

        if (!confirm('Send due reminders to ' + ids.length + ' student(s)?')) return;

        $('#reminderStudentIds').val(ids.join(','));
        const btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Sending...');

        $.ajax({
            url: '<?= baseUrl('fees/due-reminders') ?>',
            method: 'POST',
            data: $('#reminderForm').serialize() + '&student_ids=' + ids.join(','),
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    showSuccessAlert(res.message);
                } else {
                    showErrorAlert(res.message);
                }
            },
            error: function () {
                showErrorAlert('Failed to send reminders');
            },
            complete: function () {
                btn.prop('disabled', false).html('<i class="fas fa-bell"></i> Send Reminder');
            }
        });
    });
});
</script>
