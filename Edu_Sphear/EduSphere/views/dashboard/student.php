<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-left-primary shadow h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">Attendance (This Month)</div>
                        <div class="h5 mb-0 fw-bold"><?= $stats['attendance'] ?>%</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-calendar-check fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-left-success shadow h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">My Class</div>
                        <div class="h5 mb-0 fw-bold"><?= $student->class_name ?? 'N/A' ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-school fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-left-info shadow h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-info text-uppercase mb-1">Division</div>
                        <div class="h5 mb-0 fw-bold"><?= $student->division_name ?? 'N/A' ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 fw-bold">Upcoming Exams</h6></div>
            <div class="card-body">
                <?php if (empty($stats['upcoming_exams'])): ?>
                <p class="text-muted text-center mb-0">No upcoming exams.</p>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($stats['upcoming_exams'] as $exam): ?>
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between">
                            <div><strong><?= $exam->title ?></strong><br><small class="text-muted"><?= formatDate($exam->exam_date) ?></small></div>
                            <span class="badge bg-<?= $exam->exam_date <= date('Y-m-d', strtotime('+7 days')) ? 'warning' : 'info' ?> bg-opacity-75 align-self-center"><?= $exam->exam_date <= date('Y-m-d', strtotime('+7 days')) ? 'Soon' : 'Upcoming' ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 fw-bold">Recent Results</h6></div>
            <div class="card-body">
                <?php if (empty($stats['recent_results'])): ?>
                <p class="text-muted text-center mb-0">No results published yet.</p>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead><tr><th>Exam</th><th>Score</th><th>Grade</th></tr></thead>
                        <tbody>
                            <?php foreach ($stats['recent_results'] as $result): ?>
                            <tr>
                                <td><?= $result->exam_name ?></td>
                                <td><?= $result->total_marks ?>/<?= $result->max_marks ?></td>
                                <td><?= $result->grade ?? 'N/A' ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 fw-bold">Pending Assignments</h6></div>
            <div class="card-body">
                <?php if (empty($stats['pending_assignments'])): ?>
                <p class="text-muted text-center mb-0">No pending assignments.</p>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($stats['pending_assignments'] as $assignment): ?>
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong><?= $assignment->title ?></strong><br>
                                <small class="text-muted"><?= $assignment->subject_name ?> | Due: <?= formatDate($assignment->due_date) ?></small>
                            </div>
                            <span class="badge bg-<?= strtotime($assignment->due_date) < time() ? 'danger' : 'primary' ?>"><?= strtotime($assignment->due_date) < time() ? 'Overdue' : 'Pending' ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
