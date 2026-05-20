<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Analytics Dashboard</h5>
    <div class="dropdown">
        <button class="btn btn-outline-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-download"></i> Export
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= baseUrl('analytics/export/revenue') ?>"><i class="fas fa-file-csv me-2"></i>Revenue Data</a></li>
            <li><a class="dropdown-item" href="<?= baseUrl('analytics/export/admissions') ?>"><i class="fas fa-file-csv me-2"></i>Admissions Data</a></li>
            <li><a class="dropdown-item" href="<?= baseUrl('analytics/export/attendance') ?>"><i class="fas fa-file-csv me-2"></i>Attendance Data</a></li>
            <li><a class="dropdown-item" href="<?= baseUrl('analytics/export/fees') ?>"><i class="fas fa-file-csv me-2"></i>Fee Data</a></li>
        </ul>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 bg-gradient-primary text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Total Revenue</h6>
                        <h3 class="mb-0"><?= formatMoney($stats['total_revenue']) ?></h3>
                    </div>
                    <i class="fas fa-dollar-sign fa-3x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 bg-gradient-success text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Active Students</h6>
                        <h3 class="mb-0"><?= number_format($stats['total_students']) ?></h3>
                    </div>
                    <i class="fas fa-user-graduate fa-3x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 bg-gradient-info text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Staff Count</h6>
                        <h3 class="mb-0"><?= number_format($stats['total_teachers'] + $stats['total_staff']) ?></h3>
                        <small class="text-white-50"><?= $stats['total_teachers'] ?> Teachers / <?= $stats['total_staff'] ?> Staff</small>
                    </div>
                    <i class="fas fa-chalkboard-teacher fa-3x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 bg-gradient-warning text-white shadow">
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
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Monthly Revenue</h6>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Student Distribution by Class</h6>
            </div>
            <div class="card-body">
                <canvas id="classPieChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Monthly Admissions</h6>
            </div>
            <div class="card-body">
                <canvas id="admissionChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Gender Ratio</h6>
            </div>
            <div class="card-body">
                <canvas id="genderChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Top Performing Classes by Attendance</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Class</th>
                                <th>Attendance %</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($top_classes as $tc): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($tc->name) ?></td>
                                <td><?= $tc->pct ?>%</td>
                                <td>
                                    <?php if ($tc->pct >= 90): ?>
                                    <span class="badge bg-success">Excellent</span>
                                    <?php elseif ($tc->pct >= 75): ?>
                                    <span class="badge bg-info">Good</span>
                                    <?php else: ?>
                                    <span class="badge bg-warning">Needs Improvement</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($top_classes)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">No data available</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Fee Collection Status</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Status</th>
                                <th>Students</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $feeTotal = $fee_status->paid + $fee_status->partial + $fee_status->unpaid;
                            $feeTotal = $feeTotal > 0 ? $feeTotal : 1;
                            ?>
                            <tr>
                                <td><span class="badge bg-success">Paid</span></td>
                                <td class="fw-bold"><?= $fee_status->paid ?></td>
                                <td>
                                    <div class="progress" style="height:20px;">
                                        <div class="progress-bar bg-success" style="width:<?= round(($fee_status->paid / $feeTotal) * 100) ?>%">
                                            <?= round(($fee_status->paid / $feeTotal) * 100) ?>%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-warning">Partial</span></td>
                                <td class="fw-bold"><?= $fee_status->partial ?></td>
                                <td>
                                    <div class="progress" style="height:20px;">
                                        <div class="progress-bar bg-warning" style="width:<?= round(($fee_status->partial / $feeTotal) * 100) ?>%">
                                            <?= round(($fee_status->partial / $feeTotal) * 100) ?>%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-danger">Unpaid</span></td>
                                <td class="fw-bold"><?= $fee_status->unpaid ?></td>
                                <td>
                                    <div class="progress" style="height:20px;">
                                        <div class="progress-bar bg-danger" style="width:<?= round(($fee_status->unpaid / $feeTotal) * 100) ?>%">
                                            <?= round(($fee_status->unpaid / $feeTotal) * 100) ?>%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $extra_js[] = baseUrl('assets/js/analytics-admin.js'); ?>
<script>
$(document).ready(function () {
    const colors = ['#4e73df','#1cc88a','#36b9cc','#f6c23e','#e74a3b','#858796','#5a5c69'];

    $.getJSON('<?= baseUrl('analytics/revenue-chart') ?>', function (data) {
        new Chart(document.getElementById('revenueChart'), {
            type: 'line',
            data: {
                labels: data.map(d => d.month),
                datasets: [{
                    label: 'Revenue',
                    data: data.map(d => d.total),
                    borderColor: '#4e73df',
                    backgroundColor: 'rgba(78,115,223,0.1)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { callback: v => '$' + v.toLocaleString() } }
                }
            }
        });
    });

    const classLabels = <?= json_encode(array_map(function($c) { return $c['label']; }, $class_distribution)) ?>;
    const classCounts = <?= json_encode(array_map(function($c) { return $c['count']; }, $class_distribution)) ?>;
    if (classLabels.length) {
        new Chart(document.getElementById('classPieChart'), {
            type: 'pie',
            data: {
                labels: classLabels,
                datasets: [{
                    data: classCounts,
                    backgroundColor: colors.slice(0, classLabels.length)
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, padding: 12 } }
                }
            }
        });
    }

    $.getJSON('<?= baseUrl('analytics/admission-chart') ?>', function (data) {
        new Chart(document.getElementById('admissionChart'), {
            type: 'bar',
            data: {
                labels: data.map(d => d.month),
                datasets: [{
                    label: 'Admissions',
                    data: data.map(d => d.count),
                    backgroundColor: '#1cc88a',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });
    });

    const genderData = <?= json_encode($gender_distribution) ?>;
    const genderLabels = genderData.map(g => g.gender.charAt(0).toUpperCase() + g.gender.slice(1));
    const genderCounts = genderData.map(g => parseInt(g.count));
    if (genderLabels.length) {
        new Chart(document.getElementById('genderChart'), {
            type: 'doughnut',
            data: {
                labels: genderLabels,
                datasets: [{
                    data: genderCounts,
                    backgroundColor: ['#4e73df', '#e74a3b', '#858796']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, padding: 12 } }
                }
            }
        });
    }
});
</script>
