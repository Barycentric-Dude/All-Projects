<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Mark Attendance' ?></h5>
    <div>
        <a href="<?= baseUrl('attendance/bulk') ?>" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-layer-group"></i> Bulk Entry
        </a>
        <a href="<?= baseUrl('attendance/report') ?>" class="btn btn-outline-info btn-sm">
            <i class="fas fa-chart-bar"></i> Report
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?= baseUrl('attendance') ?>" class="row g-2 mb-3">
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
                <label class="form-label fw-semibold">Subject (Optional)</label>
                <select name="subject_id" id="subjectSelect" class="form-select">
                    <option value="">All Subjects</option>
                    <?php foreach ($subjects ?? [] as $sub): ?>
                        <option value="<?= $sub->id ?>" <?= ($selectedSubject ?? '') == $sub->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sub->name) ?> (<?= htmlspecialchars($sub->code) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-eye"></i> Load Students</button>
            </div>
        </form>

        <?php if (!empty($students)): ?>
            <form id="attendanceForm" method="POST">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <input type="hidden" name="class_id" value="<?= $selectedClass ?>">
                <input type="hidden" name="division_id" value="<?= $selectedDivision ?>">
                <input type="hidden" name="attendance_date" value="<?= htmlspecialchars($selectedDate) ?>">
                <input type="hidden" name="subject_id" value="<?= $selectedSubject ?? '' ?>">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="attendanceTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width:60px">#</th>
                                <th>Roll No</th>
                                <th>Student Name</th>
                                <th style="width:180px">Status</th>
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
                                        <div class="btn-group btn-group-sm" role="group">
                                            <input type="radio" class="btn-check" name="attendance[<?= $s->id ?>][status]"
                                                   id="present_<?= $s->id ?>" value="present"
                                                   <?= ($existing && $existing['status'] === 'present') ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-success" for="present_<?= $s->id ?>">P</label>

                                            <input type="radio" class="btn-check" name="attendance[<?= $s->id ?>][status]"
                                                   id="absent_<?= $s->id ?>" value="absent"
                                                   <?= (!$existing || $existing['status'] === 'absent') ? 'checked' : '' ?>
                                                   <?= ($existing && $existing['status'] === 'absent') ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-danger" for="absent_<?= $s->id ?>">A</label>

                                            <input type="radio" class="btn-check" name="attendance[<?= $s->id ?>][status]"
                                                   id="late_<?= $s->id ?>" value="late"
                                                   <?= ($existing && $existing['status'] === 'late') ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-warning" for="late_<?= $s->id ?>">L</label>

                                            <input type="radio" class="btn-check" name="attendance[<?= $s->id ?>][status]"
                                                   id="halfday_<?= $s->id ?>" value="half-day"
                                                   <?= ($existing && $existing['status'] === 'half-day') ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-info" for="halfday_<?= $s->id ?>">HD</label>
                                        </div>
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
                        <div class="d-flex gap-3">
                            <span class="badge bg-secondary fs-6" id="totalCount">Total: <?= count($students) ?></span>
                            <span class="badge bg-success fs-6" id="presentCount">Present: 0</span>
                            <span class="badge bg-danger fs-6" id="absentCount">Absent: 0</span>
                            <span class="badge bg-warning text-dark fs-6" id="lateCount">Late: 0</span>
                            <span class="badge bg-info fs-6" id="halfdayCount">Half-Day: 0</span>
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <button type="button" class="btn btn-outline-secondary btn-sm me-2" id="markAllPresent">
                            <i class="fas fa-check-circle"></i> All Present
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Attendance
                        </button>
                    </div>
                </div>
            </form>
        <?php elseif ($selectedClass && $selectedDivision): ?>
            <div class="text-center text-muted py-5">
                <i class="fas fa-users fa-3x mb-3"></i>
                <p>No students found for the selected class and division</p>
            </div>
        <?php else: ?>
            <div class="text-center text-muted py-5">
                <i class="fas fa-calendar-check fa-3x mb-3"></i>
                <p>Select a class, division, and date to mark attendance</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
$(document).ready(function () {
    function updateCounts() {
        let present = 0, absent = 0, late = 0, halfday = 0;
        $('input[type="radio"]:checked').each(function () {
            switch ($(this).val()) {
                case 'present': present++; break;
                case 'absent': absent++; break;
                case 'late': late++; break;
                case 'half-day': halfday++; break;
            }
        });
        $('#presentCount').text('Present: ' + present);
        $('#absentCount').text('Absent: ' + absent);
        $('#lateCount').text('Late: ' + late);
        $('#halfdayCount').text('Half-Day: ' + halfday);
    }

    $('input[type="radio"]').on('change', updateCounts);
    updateCounts();

    $('#markAllPresent').on('click', function () {
        $('input[type="radio"][value="present"]').prop('checked', true);
        updateCounts();
    });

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
                btn.prop('disabled', false).html('<i class="fas fa-save"></i> Save Attendance');
            }
        }).fail(function () {
            showError('An error occurred. Please try again.');
            btn.prop('disabled', false).html('<i class="fas fa-save"></i> Save Attendance');
        });
    });

    $('select[name="class_id"], select[name="division_id"]').on('change', function () {
        const classId = $('select[name="class_id"]').val();
        const divisionId = $('select[name="division_id"]').val();
        if (classId && divisionId) {
            const $sub = $('#subjectSelect');
            $sub.html('<option value="">Loading...</option>');
            $.get('<?= baseUrl('api/subjects/by-class/') ?>' + classId, function (res) {
                let opts = '<option value="">All Subjects</option>';
                if (res.success && res.data) {
                    res.data.forEach(function (s) {
                        opts += '<option value="' + s.id + '">' + s.name + ' (' + s.code + ')</option>';
                    });
                }
                $sub.html(opts);
            }).fail(function () {
                $sub.html('<option value="">Error loading subjects</option>');
            });
        }
    });
});

function showSuccess(msg) {
    const html = '<div class="alert alert-success alert-dismissible fade show" role="alert">' +
        '<i class="fas fa-check-circle me-2"></i>' + msg +
        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    $('#flash-messages').html(html);
}

function showError(msg) {
    const html = '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
        '<i class="fas fa-exclamation-circle me-2"></i>' + msg +
        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    $('#flash-messages').html(html);
}
</script>
