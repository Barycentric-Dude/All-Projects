<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Student Attendance Report' ?></h5>
    <a href="<?= baseUrl('attendance/report') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Back to Reports
    </a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-2 text-center">
                <img src="<?= getAvatar($student->first_name . ' ' . $student->last_name, 80) ?>"
                     class="rounded-circle" width="80" height="80">
            </div>
            <div class="col-md-6">
                <h5 class="mb-1"><?= htmlspecialchars($student->first_name . ' ' . $student->last_name) ?></h5>
                <p class="text-muted mb-0">
                    Roll #: <?= htmlspecialchars($student->roll_number ?? '-') ?> |
                    Class: <?= htmlspecialchars($student->class_name ?? '-') ?> |
                    Division: <?= htmlspecialchars($student->division_name ?? '-') ?>
                </p>
                <p class="text-muted mb-0">
                    <i class="fas fa-envelope"></i> <?= htmlspecialchars($student->email ?? '-') ?> |
                    <i class="fas fa-phone"></i> <?= htmlspecialchars($student->phone ?? '-') ?>
                </p>
            </div>
            <div class="col-md-4">
                <canvas id="overallChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">
        <h6 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Monthly Attendance</h6>
    </div>
    <div class="card-body">
        <canvas id="monthlyTrendChart" height="100"></canvas>
        <div class="table-responsive mt-3">
            <table class="table table-bordered table-hover table-sm" id="monthlyTable">
                <thead class="table-light">
                    <tr>
                        <th>Month</th>
                        <th>Total Days</th>
                        <th>Present</th>
                        <th>Absent</th>
                        <th>Late</th>
                        <th>Half-Day</th>
                        <th>Attendance %</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($monthlyData)): ?>
                        <?php foreach ($monthlyData as $m): ?>
                            <?php $pct = $m->total_days > 0 ? round(($m->present / $m->total_days) * 100, 1) : 0; ?>
                            <tr>
                                <td><?= htmlspecialchars($m->month_label) ?></td>
                                <td><?= (int)$m->total_days ?></td>
                                <td class="text-success fw-semibold"><?= (int)$m->present ?></td>
                                <td class="text-danger fw-semibold"><?= (int)$m->absent ?></td>
                                <td><?= (int)$m->late ?></td>
                                <td><?= (int)$m->half_day ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height:8px;">
                                            <div class="progress-bar <?= $pct >= 75 ? 'bg-success' : ($pct >= 50 ? 'bg-warning' : 'bg-danger') ?>"
                                                 style="width:<?= $pct ?>%"></div>
                                        </div>
                                        <small class="fw-semibold"><?= $pct ?>%</small>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center text-muted py-3">No attendance data available</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="mb-0"><i class="fas fa-book me-2"></i>Subject-wise Breakdown</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm">
                <thead class="table-light">
                    <tr>
                        <th>Subject</th>
                        <th>Total Classes</th>
                        <th>Attended</th>
                        <th>Missed</th>
                        <th>Attendance %</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($subjectBreakdown)): ?>
                        <?php foreach ($subjectBreakdown as $sb): ?>
                            <?php $sbPct = $sb->total_classes > 0 ? round(($sb->attended / $sb->total_classes) * 100, 1) : 0; ?>
                            <tr>
                                <td><?= htmlspecialchars($sb->subject_name) ?></td>
                                <td><?= (int)$sb->total_classes ?></td>
                                <td class="text-success fw-semibold"><?= (int)$sb->attended ?></td>
                                <td class="text-danger fw-semibold"><?= (int)$sb->missed ?></td>
                                <td>
                                    <span class="badge bg-<?= $sbPct >= 75 ? 'success' : ($sbPct >= 50 ? 'warning' : 'danger') ?>">
                                        <?= $sbPct ?>%
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">No subject-wise data available</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    const monthlyLabels = <?= json_encode(array_map(function ($m) { return $m->month_label; }, $monthlyData ?: [])) ?>;
    const presentData = <?= json_encode(array_map(function ($m) { return (int)$m->present; }, $monthlyData ?: [])) ?>;
    const absentData = <?= json_encode(array_map(function ($m) { return (int)$m->absent; }, $monthlyData ?: [])) ?>;
    const lateData = <?= json_encode(array_map(function ($m) { return (int)$m->late; }, $monthlyData ?: [])) ?>;

    if (monthlyLabels.length > 0) {
        new Chart(document.getElementById('monthlyTrendChart'), {
            type: 'line',
            data: {
                labels: monthlyLabels,
                datasets: [
                    { label: 'Present', data: presentData, borderColor: '#1cc88a', backgroundColor: 'rgba(28,200,138,0.1)', fill: true, tension: 0.3 },
                    { label: 'Absent', data: absentData, borderColor: '#e74a3b', backgroundColor: 'rgba(231,74,59,0.1)', fill: true, tension: 0.3 },
                    { label: 'Late', data: lateData, borderColor: '#f6c23e', backgroundColor: 'rgba(246,194,62,0.1)', fill: true, tension: 0.3 }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'top' } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });

        const totalPresent = presentData.reduce((a, b) => a + b, 0);
        const totalAbsent = absentData.reduce((a, b) => a + b, 0);
        const totalLate = lateData.reduce((a, b) => a + b, 0);
        new Chart(document.getElementById('overallChart'), {
            type: 'doughnut',
            data: {
                labels: ['Present', 'Absent', 'Late / Half-Day'],
                datasets: [{
                    data: [totalPresent, totalAbsent, totalLate],
                    backgroundColor: ['#1cc88a', '#e74a3b', '#f6c23e'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } },
                cutout: '60%'
            }
        });
    }
});
</script>
