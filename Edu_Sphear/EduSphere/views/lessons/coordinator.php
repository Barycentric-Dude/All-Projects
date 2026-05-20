<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Faculty Progress Dashboard' ?></h5>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-primary shadow-sm">
            <div class="card-body text-center">
                <div class="display-6 text-primary mb-2">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <h3 class="mb-1"><?= (int)$totalTeachers ?></h3>
                <p class="text-muted mb-0">Total Teachers</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-success shadow-sm">
            <div class="card-body text-center">
                <div class="display-6 text-success mb-2">
                    <i class="fas fa-book"></i>
                </div>
                <h3 class="mb-1"><?= (int)$totalSubjects ?></h3>
                <p class="text-muted mb-0">Total Subjects</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-info shadow-sm">
            <div class="card-body text-center">
                <div class="display-6 text-info mb-2">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="mb-1"><?= $completionStats ? htmlspecialchars($completionStats->overall_pct) : '0' ?>%</h3>
                <p class="text-muted mb-0">Syllabus Completion</p>
                <?php if ($completionStats && $completionStats->total_chapters > 0): ?>
                    <div class="progress mt-2" style="height: 8px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: <?= htmlspecialchars($completionStats->overall_pct) ?>%"></div>
                    </div>
                    <small class="text-muted"><?= (int)$completionStats->completed ?> / <?= (int)$completionStats->total_chapters ?> chapters</small>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Teacher Progress</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="teacherProgressTable">
                        <thead class="table-light">
                            <tr>
                                <th>Teacher</th>
                                <th>Subjects Assigned</th>
                                <th>Chapters Completed</th>
                                <th>Pending</th>
                                <th>Completion %</th>
                                <th>Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($teacherProgress)): ?>
                                <?php foreach ($teacherProgress as $tp): ?>
                                    <?php $pending = (int)$tp->total_chapters - (int)$tp->chapters_completed; ?>
                                    <tr>
                                        <td class="fw-semibold"><?= htmlspecialchars($tp->full_name) ?></td>
                                        <td><?= (int)$tp->subjects_assigned ?></td>
                                        <td class="text-success"><?= (int)$tp->chapters_completed ?></td>
                                        <td class="text-danger"><?= max(0, $pending) ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($tp->completion_pct ?? 0) ?>%</strong>
                                        </td>
                                        <td style="min-width:150px;">
                                            <div class="progress" style="height: 12px;">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: <?= htmlspecialchars($tp->completion_pct ?? 0) ?>%">
                                                    <?= htmlspecialchars($tp->completion_pct ?? 0) ?>%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">No progress data available</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Subject-wise Completion</h6>
            </div>
            <div class="card-body">
                <?php if (!empty($subjectWise)): ?>
                    <?php foreach ($subjectWise as $sw): ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span class="fw-semibold small"><?= htmlspecialchars($sw->subject_name) ?></span>
                                <span class="small text-muted"><?= htmlspecialchars($sw->completion_pct ?? 0) ?>%</span>
                            </div>
                            <?php if ($sw->class_name): ?>
                                <small class="text-muted"><?= htmlspecialchars($sw->class_name) ?></small>
                            <?php endif; ?>
                            <div class="progress" style="height: 8px;">
                                <?php
                                    $pct = $sw->completion_pct ?? 0;
                                    $barClass = 'bg-danger';
                                    if ($pct >= 75) $barClass = 'bg-success';
                                    elseif ($pct >= 40) $barClass = 'bg-warning';
                                ?>
                                <div class="progress-bar <?= $barClass ?>" role="progressbar" style="width: <?= htmlspecialchars($pct) ?>%"></div>
                            </div>
                            <small class="text-muted"><?= (int)$sw->completed ?> / <?= (int)$sw->total_chapters ?> chapters</small>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-muted py-3">No data available</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold">Syllabus Completion Report</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="<?= baseUrl('lessons/syllabus-report') ?>" class="row g-2 mb-3">
            <div class="col-md-4">
                <select name="teacher_id" class="form-select form-select-sm">
                    <option value="">All Teachers</option>
                    <?php foreach ($teachers as $t): ?>
                        <option value="<?= $t->id ?>"><?= htmlspecialchars($t->full_name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <select name="subject_id" class="form-select form-select-sm">
                    <option value="">All Subjects</option>
                    <?php foreach ($subjects as $s): ?>
                        <option value="<?= $s->id ?>"><?= htmlspecialchars($s->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-file-alt"></i> Generate Report</button>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#teacherProgressTable').DataTable({
            ordering: true,
            pageLength: 25,
            searching: false,
            language: { lengthMenu: "Show _MENU_ entries" }
        });
    });
</script>
