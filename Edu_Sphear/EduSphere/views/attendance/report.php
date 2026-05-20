<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Attendance Report' ?></h5>
    <a href="<?= baseUrl('attendance') ?>" class="btn btn-primary btn-sm">
        <i class="fas fa-calendar-check"></i> Mark Attendance
    </a>
</div>

<?php if (isset($summary) && $summary): ?>
<div class="row g-2 mb-3">
    <div class="col-md-3">
        <div class="card border-0 bg-primary text-white shadow-sm">
            <div class="card-body text-center py-3">
                <h6>Total Records</h6>
                <h3 class="mb-0"><?= (int)$summary->total ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-success text-white shadow-sm">
            <div class="card-body text-center py-3">
                <h6>Present</h6>
                <h3 class="mb-0"><?= (int)$summary->present_count ?></h3>
                <small><?= $summary->total > 0 ? round(($summary->present_count / $summary->total) * 100, 1) : 0 ?>%</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-danger text-white shadow-sm">
            <div class="card-body text-center py-3">
                <h6>Absent</h6>
                <h3 class="mb-0"><?= (int)$summary->absent_count ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 bg-warning text-dark shadow-sm">
            <div class="card-body text-center py-3">
                <h6>Late / Half-Day</h6>
                <h3 class="mb-0"><?= (int)($summary->late_count + $summary->half_day_count) ?></h3>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?= baseUrl('attendance/report') ?>" class="row g-2 mb-3">
            <div class="col-md-3">
                <label class="form-label">Class</label>
                <select name="class_id" id="filterClass" class="form-select">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c->id ?>" <?= ($classId ?? '') == $c->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Division</label>
                <select name="division_id" id="filterDivision" class="form-select">
                    <option value="">All</option>
                    <?php foreach ($divisions as $d): ?>
                        <option value="<?= $d->id ?>" <?= ($divisionId ?? '') == $d->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">From</label>
                <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($dateFrom ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">To</label>
                <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($dateTo ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Student</label>
                <select name="student_id" id="filterStudent" class="form-select">
                    <option value="">All Students</option>
                    <?php foreach ($students ?? [] as $s): ?>
                        <option value="<?= $s->id ?>" <?= ($studentId ?? '') == $s->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s->roll_number ?? '') ?> - <?= htmlspecialchars($s->full_name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="present" <?= ($status ?? '') === 'present' ? 'selected' : '' ?>>Present</option>
                    <option value="absent" <?= ($status ?? '') === 'absent' ? 'selected' : '' ?>>Absent</option>
                    <option value="late" <?= ($status ?? '') === 'late' ? 'selected' : '' ?>>Late</option>
                    <option value="half-day" <?= ($status ?? '') === 'half-day' ? 'selected' : '' ?>>Half-Day</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Filter</button>
                <a href="<?= baseUrl('attendance/report') ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-times"></i> Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="reportTable">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Student</th>
                        <th>Roll #</th>
                        <th>Class</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>Marked By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($records)): ?>
                        <?php foreach ($records as $r): ?>
                            <tr>
                                <td><?= formatDate($r->attendance_date) ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($r->student_name) ?></td>
                                <td><?= htmlspecialchars($r->roll_number ?? '-') ?></td>
                                <td><?= htmlspecialchars($r->class_name ?? '-') ?></td>
                                <td><?= htmlspecialchars($r->subject_name ?? '-') ?></td>
                                <td>
                                    <?php
                                    $badge = ['present' => 'success', 'absent' => 'danger', 'late' => 'warning', 'half-day' => 'info'];
                                    $label = $badge[$r->status] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?= $label ?>"><?= ucfirst($r->status) ?></span>
                                </td>
                                <td><?= htmlspecialchars($r->remarks ?? '-') ?></td>
                                <td><?= htmlspecialchars($r->marked_by_name ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">No records found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (isset($pagination) && $pagination && $pagination['total_pages'] > 1): ?>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <small class="text-muted">Showing <?= count($records) ?> of <?= $pagination['total'] ?> records</small>
                <?= renderPagination($pagination, baseUrl('attendance/report')) ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
$(document).ready(function () {
    const table = $('#reportTable').DataTable({
        ordering: true,
        paging: false,
        info: false,
        searching: false,
        buttons: [
            { extend: 'excel', text: '<i class="fas fa-file-excel"></i> Excel', className: 'btn btn-success btn-sm' },
            { extend: 'csv', text: '<i class="fas fa-file-csv"></i> CSV', className: 'btn btn-info btn-sm' },
            { extend: 'pdf', text: '<i class="fas fa-file-pdf"></i> PDF', className: 'btn btn-danger btn-sm' },
            { extend: 'print', text: '<i class="fas fa-print"></i> Print', className: 'btn btn-secondary btn-sm' }
        ],
        dom: '<"d-flex justify-content-between align-items-center mb-2"B>rt<"d-flex justify-content-between"lip>',
        columnDefs: [
            { orderable: false, targets: [5, 6, 7] }
        ]
    });

    $('select[name="class_id"]').on('change', function () {
        const classId = $(this).val();
        const divId = $('select[name="division_id"]').val();
        if (classId && divId) {
            const $student = $('#filterStudent');
            $student.html('<option value="">Loading...</option>');
            $.get('<?= baseUrl('attendance/get-students/') ?>' + classId + '?division_id=' + divId, function (res) {
                let opts = '<option value="">All Students</option>';
                if (res.success && res.data) {
                    res.data.forEach(function (s) {
                        opts += '<option value="' + s.id + '">' + (s.roll_number || '') + ' - ' + s.full_name + '</option>';
                    });
                }
                $student.html(opts);
            });
        }
    });
});
</script>
