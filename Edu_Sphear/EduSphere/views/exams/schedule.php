<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Exam Schedule</h5>
    <a href="<?= baseUrl('exams/create') ?>" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Create Exam
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?= baseUrl('exams/schedule') ?>" class="row g-2 mb-3">
            <div class="col-md-2">
                <select name="month" class="form-select form-select-sm">
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?= str_pad($m, 2, '0', STR_PAD_LEFT) ?>" <?= $month == str_pad($m, 2, '0', STR_PAD_LEFT) ? 'selected' : '' ?>>
                            <?= date('F', mktime(0, 0, 0, $m, 1)) ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="year" class="form-select form-select-sm">
                    <?php for ($y = date('Y') - 2; $y <= date('Y') + 2; $y++): ?>
                        <option value="<?= $y ?>" <?= $year == $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="class_id" class="form-select form-select-sm">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c->id ?>" <?= ($classId ?? '') == $c->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
            <div class="col-md-2">
                <a href="<?= baseUrl('exams/schedule') ?>" class="btn btn-outline-secondary btn-sm w-100">Today</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="scheduleTable">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Exam Title</th>
                        <th>Type</th>
                        <th>Class</th>
                        <th>Time</th>
                        <th>Duration</th>
                        <th>Subjects</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($exams)): ?>
                        <?php foreach ($exams as $e): ?>
                            <?php
                                $isUpcoming = strtotime($e->exam_date . ' ' . ($e->start_time ?? '00:00:00')) > time();
                                $isOngoing = strtotime($e->exam_date) === strtotime(date('Y-m-d')) && (!$e->start_time || strtotime($e->start_time) <= time()) && (!$e->end_time || strtotime($e->end_time) >= time());
                                $isPast = strtotime($e->exam_date . ' ' . ($e->end_time ?? '23:59:59')) < time();
                            ?>
                            <tr class="<?= $isOngoing ? 'table-success' : ($isPast ? 'table-secondary' : '') ?>">
                                <td class="fw-semibold"><?= formatDate($e->exam_date) ?></td>
                                <td>
                                    <a href="<?= baseUrl('exams/show/' . $e->id) ?>" class="text-decoration-none">
                                        <?= htmlspecialchars($e->title) ?>
                                    </a>
                                </td>
                                <td><span class="badge bg-info"><?= ucwords(str_replace('_', ' ', $e->type)) ?></span></td>
                                <td><?= htmlspecialchars($e->class_name ?? '-') ?></td>
                                <td>
                                    <?php if ($e->start_time): ?>
                                        <?= date('h:i A', strtotime($e->start_time)) ?> - <?= date('h:i A', strtotime($e->end_time)) ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td><?= $e->duration_minutes ? $e->duration_minutes . ' min' : '-' ?></td>
                                <td>
                                    <small><?= htmlspecialchars($e->subject_names ?? '-') ?></small>
                                </td>
                                <td>
                                    <?php if ($isOngoing): ?>
                                        <span class="badge bg-success">Ongoing</span>
                                    <?php elseif ($isUpcoming): ?>
                                        <span class="badge bg-primary">Upcoming</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Completed</span>
                                    <?php endif; ?>
                                    <?php if ($e->is_published): ?>
                                        <br><small class="text-success fw-bold">Published</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= baseUrl('exams/show/' . $e->id) ?>" class="btn btn-sm btn-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= baseUrl('exams/edit/' . $e->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No exams scheduled for this period</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex gap-3 align-items-center">
            <span class="badge bg-success">Ongoing</span>
            <span class="badge bg-primary">Upcoming</span>
            <span class="badge bg-secondary">Completed</span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#scheduleTable').DataTable({
            ordering: true,
            pageLength: 50,
            searching: false,
            language: { lengthMenu: "Show _MENU_ entries" }
        });
    });
</script>
