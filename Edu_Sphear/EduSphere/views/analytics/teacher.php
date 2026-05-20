<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Teacher Analytics</h5>
    <span class="text-muted"><?= htmlspecialchars($teacher->full_name) ?></span>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 bg-primary text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">My Students</h6>
                        <h3 class="mb-0"><?= number_format($stats['my_students']) ?></h3>
                    </div>
                    <i class="fas fa-users fa-3x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 bg-success text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Avg Attendance</h6>
                        <h3 class="mb-0"><?= $stats['avg_attendance'] ?>%</h3>
                    </div>
                    <i class="fas fa-calendar-check fa-3x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 bg-info text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Avg Performance</h6>
                        <h3 class="mb-0"><?= $stats['avg_performance'] ?>%</h3>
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
                        <h6 class="text-white-50 mb-1">Pending Work</h6>
                        <h3 class="mb-0"><?= number_format($stats['pending_work']) ?></h3>
                    </div>
                    <i class="fas fa-tasks fa-3x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Class Performance Comparison</h6>
            </div>
            <div class="card-body">
                <canvas id="classPerfChart" height="120"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Attendance Trend (Last 30 Days)</h6>
            </div>
            <div class="card-body">
                <canvas id="attendanceTrendChart" height="120"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold">Student-wise Performance</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="studentPerfTable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Student ID</th>
                        <th>Roll No</th>
                        <th>Student Name</th>
                        <th>Attendance %</th>
                        <th>Performance %</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($student_performance as $sp): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><small class="text-muted"><?= htmlspecialchars($sp->student_id) ?></small></td>
                        <td><?= htmlspecialchars($sp->roll_number ?? '-') ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($sp->first_name . ' ' . $sp->last_name) ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <span class="me-2"><?= $sp->att_pct ?>%</span>
                                <div class="progress flex-grow-1" style="height:8px;">
                                    <div class="progress-bar <?= $sp->att_pct >= 75 ? 'bg-success' : ($sp->att_pct >= 50 ? 'bg-warning' : 'bg-danger') ?>" style="width:<?= $sp->att_pct ?>%"></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <span class="me-2"><?= $sp->perf_pct ?>%</span>
                                <div class="progress flex-grow-1" style="height:8px;">
                                    <div class="progress-bar <?= $sp->perf_pct >= 75 ? 'bg-success' : ($sp->perf_pct >= 50 ? 'bg-warning' : 'bg-danger') ?>" style="width:<?= $sp->perf_pct ?>%"></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php
                            $avg = ($sp->att_pct + $sp->perf_pct) / 2;
                            ?>
                            <?php if ($avg >= 75): ?>
                            <span class="badge bg-success">Excellent</span>
                            <?php elseif ($avg >= 50): ?>
                            <span class="badge bg-warning">Average</span>
                            <?php else: ?>
                            <span class="badge bg-danger">Needs Attention</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($student_performance)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-3">No student data available</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    const classLabels = <?= json_encode(array_map(function($c) { return $c->class; }, $class_performance)) ?>;
    const classData = <?= json_encode(array_map(function($c) { return $c->pct; }, $class_performance)) ?>;
    if (classLabels.length) {
        new Chart(document.getElementById('classPerfChart'), {
            type: 'bar',
            data: {
                labels: classLabels,
                datasets: [{
                    label: 'Performance %',
                    data: classData,
                    backgroundColor: ['#4e73df','#1cc88a','#36b9cc','#f6c23e','#e74a3b'],
                    borderRadius: 4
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

    const trendData = <?= json_encode(array_reverse($attendance_trend)) ?>;
    const trendLabels = trendData.map(d => d.attendance_date);
    const trendPcts = trendData.map(d => parseFloat(d.pct));
    if (trendLabels.length) {
        new Chart(document.getElementById('attendanceTrendChart'), {
            type: 'line',
            data: {
                labels: trendLabels,
                datasets: [{
                    label: 'Attendance %',
                    data: trendPcts,
                    borderColor: '#1cc88a',
                    backgroundColor: 'rgba(28,200,138,0.1)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 3
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, max: 100 },
                    x: { ticks: { maxTicksLimit: 10 } }
                }
            }
        });
    }

    $('#studentPerfTable').DataTable({
        ordering: true,
        paging: true,
        info: false,
        pageLength: 10,
        order: [[5, 'desc']]
    });
});
</script>
