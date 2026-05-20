<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><i class="fas fa-user-graduate me-2"></i>Student Analytics</h5>
    <span class="text-muted"><?= htmlspecialchars($student->first_name . ' ' . $student->last_name) ?> (<?= htmlspecialchars($student->student_id) ?>)</span>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 bg-primary text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Attendance %</h6>
                        <h3 class="mb-0"><?= $stats['attendance_pct'] ?>%</h3>
                    </div>
                    <i class="fas fa-calendar-check fa-3x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 bg-success text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Average Marks</h6>
                        <h3 class="mb-0"><?= $stats['avg_marks'] ?>%</h3>
                    </div>
                    <i class="fas fa-star fa-3x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 bg-info text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Rank</h6>
                        <h3 class="mb-0">#<?= $stats['rank'] ?></h3>
                    </div>
                    <i class="fas fa-trophy fa-3x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 bg-warning text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Assignments Done</h6>
                        <h3 class="mb-0"><?= number_format($stats['assignments_completed']) ?></h3>
                    </div>
                    <i class="fas fa-check-double fa-3x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Subject-wise Performance</h6>
            </div>
            <div class="card-body">
                <canvas id="subjectChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Attendance Trend</h6>
            </div>
            <div class="card-body">
                <canvas id="attendanceTrendChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Exam Score Trend</h6>
            </div>
            <div class="card-body">
                <canvas id="examChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold">Subject Performance Details</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Subject</th>
                        <th>Performance %</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subject_performance as $sp): ?>
                    <tr>
                        <td class="fw-semibold"><?= htmlspecialchars($sp->subject) ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <span class="me-2 fw-bold"><?= $sp->pct ?>%</span>
                                <div class="progress flex-grow-1" style="height:10px;">
                                    <div class="progress-bar <?= $sp->pct >= 75 ? 'bg-success' : ($sp->pct >= 50 ? 'bg-warning' : 'bg-danger') ?>" style="width:<?= $sp->pct ?>%"></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php if ($sp->pct >= 75): ?>
                            <span class="badge bg-success">Excellent</span>
                            <?php elseif ($sp->pct >= 50): ?>
                            <span class="badge bg-warning">Average</span>
                            <?php else: ?>
                            <span class="badge bg-danger">Needs Improvement</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($subject_performance)): ?>
                    <tr><td colspan="3" class="text-center text-muted py-3">No subject performance data available</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    const subLabels = <?= json_encode(array_map(function($s) { return $s->subject; }, $subject_performance)) ?>;
    const subData = <?= json_encode(array_map(function($s) { return $s->pct; }, $subject_performance)) ?>;
    if (subLabels.length) {
        new Chart(document.getElementById('subjectChart'), {
            type: 'bar',
            data: {
                labels: subLabels,
                datasets: [{
                    label: 'Performance %',
                    data: subData,
                    backgroundColor: ['#4e73df','#1cc88a','#36b9cc','#f6c23e','#e74a3b','#858796'],
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, max: 100 }
                }
            }
        });
    }

    const attData = <?= json_encode($attendance_trend ?? []) ?>;
    const attLabels = attData.map(d => d.attendance_date);
    const attValues = attData.map(d => parseFloat(d.pct));
    if (attLabels.length) {
        new Chart(document.getElementById('attendanceTrendChart'), {
            type: 'line',
            data: {
                labels: attLabels,
                datasets: [{
                    label: 'Attendance',
                    data: attValues,
                    borderColor: '#36b9cc',
                    backgroundColor: 'rgba(54,185,204,0.1)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 2
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, max: 100 },
                    x: { ticks: { maxTicksLimit: 8 } }
                }
            }
        });
    }

    const examLabels = <?= json_encode(array_map(function($e) { return $e->title; }, $exam_scores)) ?>;
    const examData = <?= json_encode(array_map(function($e) { return $e->pct; }, $exam_scores)) ?>;
    if (examLabels.length) {
        new Chart(document.getElementById('examChart'), {
            type: 'line',
            data: {
                labels: examLabels,
                datasets: [{
                    label: 'Score %',
                    data: examData,
                    borderColor: '#e74a3b',
                    backgroundColor: 'rgba(231,74,59,0.1)',
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: '#e74a3b',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, max: 100 }
                }
            }
        });
    }
});
</script>
