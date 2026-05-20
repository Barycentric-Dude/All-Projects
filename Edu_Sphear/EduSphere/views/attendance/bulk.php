<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Bulk Attendance Entry' ?></h5>
    <a href="<?= baseUrl('attendance') ?>" class="btn btn-outline-primary btn-sm">
        <i class="fas fa-calendar-check"></i> Regular Entry
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?= baseUrl('attendance/bulk') ?>" class="row g-2 mb-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Class</label>
                <select name="class_id" id="classSelect" class="form-select" required>
                    <option value="">Select Class</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c->id ?>" <?= ($selectedClass ?? '') == $c->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c->name) ?> <?= $c->section ? '(' . htmlspecialchars($c->section) . ')' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Division</label>
                <select name="division_id" id="divisionSelect" class="form-select" required>
                    <option value="">Select</option>
                    <?php foreach ($divisions as $d): ?>
                        <option value="<?= $d->id ?>" <?= ($selectedDivision ?? '') == $d->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Date</label>
                <input type="date" name="attendance_date" class="form-control" value="<?= htmlspecialchars($selectedDate ?? date('Y-m-d')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Subject</label>
                <select name="subject_id" id="subjectSelect" class="form-select" required>
                    <option value="">Select Subject</option>
                    <?php foreach ($subjects ?? [] as $sub): ?>
                        <option value="<?= $sub->id ?>" <?= ($selectedSubject ?? '') == $sub->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sub->name) ?> (<?= htmlspecialchars($sub->code) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-eye"></i> Load</button>
            </div>
        </form>

        <?php if (!empty($students)): ?>
            <form id="attendanceForm" method="POST">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <input type="hidden" name="class_id" value="<?= $selectedClass ?>">
                <input type="hidden" name="division_id" value="<?= $selectedDivision ?>">
                <input type="hidden" name="attendance_date" value="<?= htmlspecialchars($selectedDate) ?>">
                <input type="hidden" name="subject_id" value="<?= $selectedSubject ?>">

                <div class="row mb-3">
                    <div class="col-12">
                        <div class="btn-group btn-group-sm flex-wrap" role="group">
                            <button type="button" class="btn btn-outline-success" id="bulkPresent">
                                <i class="fas fa-check"></i> All Present
                            </button>
                            <button type="button" class="btn btn-outline-danger" id="bulkAbsent">
                                <i class="fas fa-times"></i> All Absent
                            </button>
                            <button type="button" class="btn btn-outline-warning" id="bulkLate">
                                <i class="fas fa-clock"></i> All Late
                            </button>
                            <button type="button" class="btn btn-outline-info" id="bulkHalfday">
                                <i class="fas fa-adjust"></i> All Half-Day
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive" style="max-height:500px;overflow-y:auto;">
                    <table class="table table-bordered table-hover table-sm" id="bulkTable">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th style="width:50px">#</th>
                                <th>Roll #</th>
                                <th>Student Name</th>
                                <th style="width:120px">Status</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($students as $s): ?>
                                <?php $existing = $existingAttendance[$s->id] ?? null; ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= htmlspecialchars($s->roll_number ?? '-') ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($s->full_name) ?></td>
                                    <td>
                                        <select name="attendance[<?= $s->id ?>][status]" class="form-select form-select-sm status-select">
                                            <option value="present" <?= ($existing && $existing['status'] === 'present') ? 'selected' : '' ?>>Present</option>
                                            <option value="absent" <?= ($existing && $existing['status'] === 'absent') ? 'selected' : '' ?><?= !$existing ? 'selected' : '' ?>>Absent</option>
                                            <option value="late" <?= ($existing && $existing['status'] === 'late') ? 'selected' : '' ?>>Late</option>
                                            <option value="half-day" <?= ($existing && $existing['status'] === 'half-day') ? 'selected' : '' ?>>Half-Day</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="attendance[<?= $s->id ?>][remarks]" class="form-control form-control-sm"
                                               placeholder="Optional" value="<?= htmlspecialchars($existing['remarks'] ?? '') ?>" maxlength="200">
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <span class="badge bg-secondary fs-6">Total: <?= count($students) ?></span>
                        <span class="badge bg-success fs-6" id="presentCount">Present: 0</span>
                        <span class="badge bg-danger fs-6" id="absentCount">Absent: 0</span>
                    </div>
                    <div class="col-md-6 text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Bulk Attendance
                        </button>
                    </div>
                </div>
            </form>
        <?php elseif ($selectedClass && $selectedDivision && $selectedSubject): ?>
            <div class="text-center text-muted py-5">
                <i class="fas fa-users fa-3x mb-3"></i>
                <p>No students found for the selected criteria</p>
            </div>
        <?php else: ?>
            <div class="text-center text-muted py-5">
                <i class="fas fa-layer-group fa-3x mb-3"></i>
                <p>Select class, division, date, and subject to enter bulk attendance</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
$(document).ready(function () {
    function updateCounts() {
        let present = 0, absent = 0, late = 0, halfday = 0;
        $('.status-select').each(function () {
            switch ($(this).val()) {
                case 'present': present++; break;
                case 'absent': absent++; break;
                case 'late': late++; break;
                case 'half-day': halfday++; break;
            }
        });
        $('#presentCount').text('Present: ' + present);
        $('#absentCount').text('Absent: ' + absent);
    }

    $('.status-select').on('change', updateCounts);
    updateCounts();

    $('#bulkPresent').on('click', function () { $('.status-select').val('present'); updateCounts(); });
    $('#bulkAbsent').on('click', function () { $('.status-select').val('absent'); updateCounts(); });
    $('#bulkLate').on('click', function () { $('.status-select').val('late'); updateCounts(); });
    $('#bulkHalfday').on('click', function () { $('.status-select').val('half-day'); updateCounts(); });

    $('#attendanceForm').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        const btn = form.find('button[type="submit"]');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

        $.post('<?= baseUrl('attendance/mark') ?>', form.serialize(), function (res) {
            if (res.success) {
                showSuccess(res.message || 'Attendance saved successfully');
                setTimeout(() => location.reload(), 1000);
            } else {
                showError(res.message || 'Failed to save attendance');
                btn.prop('disabled', false).html('<i class="fas fa-save"></i> Save Bulk Attendance');
            }
        }).fail(function () {
            showError('An error occurred. Please try again.');
            btn.prop('disabled', false).html('<i class="fas fa-save"></i> Save Bulk Attendance');
        });
    });

    $('select[name="class_id"]').on('change', function () {
        const classId = $(this).val();
        const $sub = $('#subjectSelect');
        $sub.html('<option value="">Loading...</option>');
        if (classId) {
            $.get('<?= baseUrl('api/subjects/by-class/') ?>' + classId, function (res) {
                let opts = '<option value="">Select Subject</option>';
                if (res.success && res.data) {
                    res.data.forEach(function (s) {
                        opts += '<option value="' + s.id + '">' + s.name + ' (' + s.code + ')</option>';
                    });
                }
                $sub.html(opts);
            }).fail(function () {
                $sub.html('<option value="">Error loading subjects</option>');
            });
        } else {
            $sub.html('<option value="">Select Subject</option>');
        }
    });
});

function showSuccess(msg) {
    $('#flash-messages').html('<div class="alert alert-success alert-dismissible fade show" role="alert">' +
        '<i class="fas fa-check-circle me-2"></i>' + msg +
        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
}

function showError(msg) {
    $('#flash-messages').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
        '<i class="fas fa-exclamation-circle me-2"></i>' + msg +
        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
}
</script>
