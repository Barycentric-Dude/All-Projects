<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-left-primary shadow h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Students</div>
                        <div class="h5 mb-0 fw-bold"><?= $stats['total_students'] ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-user-graduate fa-2x text-gray-300"></i></div>
                </div>
            </div>
            <a class="card-footer bg-primary bg-opacity-10 text-decoration-none small" href="<?= baseUrl('students') ?>">View Details <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-left-success shadow h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Teachers</div>
                        <div class="h5 mb-0 fw-bold"><?= $stats['total_teachers'] ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-chalkboard-teacher fa-2x text-gray-300"></i></div>
                </div>
            </div>
            <a class="card-footer bg-success bg-opacity-10 text-decoration-none small" href="<?= baseUrl('teachers') ?>">View Details <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-left-warning shadow h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-warning text-uppercase mb-1">Pending Admissions</div>
                        <div class="h5 mb-0 fw-bold"><?= $stats['pending_admissions'] ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-clock fa-2x text-gray-300"></i></div>
                </div>
            </div>
            <a class="card-footer bg-warning bg-opacity-10 text-decoration-none small" href="<?= baseUrl('admissions/pending') ?>">View Details <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-left-info shadow h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-info text-uppercase mb-1">Today's Collection</div>
                        <div class="h5 mb-0 fw-bold"><?= formatMoney($stats['total_fees_collected']) ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-dollar-sign fa-2x text-gray-300"></i></div>
                </div>
            </div>
            <a class="card-footer bg-info bg-opacity-10 text-decoration-none small" href="<?= baseUrl('fees/collections') ?>">View Details <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold">Monthly Overview</h6>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary active">This Year</button>
                </div>
            </div>
            <div class="card-body"><canvas id="monthlyChart" height="250"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Quick Stats</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1"><small>Classes</small><small><?= $stats['total_classes'] ?></small></div>
                    <div class="progress" style="height:8px"><div class="progress-bar bg-primary" style="width:100%"></div></div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1"><small>Subjects</small><small><?= $stats['total_subjects'] ?></small></div>
                    <div class="progress" style="height:8px"><div class="progress-bar bg-success" style="width:100%"></div></div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1"><small>Staff</small><small><?= $stats['total_staff'] ?></small></div>
                    <div class="progress" style="height:8px"><div class="progress-bar bg-info" style="width:100%"></div></div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1"><small>Today's Attendance</small><small><?= $stats['today_attendance'] ?></small></div>
                    <div class="progress" style="height:8px"><div class="progress-bar bg-warning" style="width:100%"></div></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 fw-bold">Recent Login Activity</h6></div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($stats['recent_logins'] as $log): ?>
                    <div class="list-group-item py-3">
                        <div class="d-flex align-items-center">
                            <img src="<?= getAvatar($log->full_name, 40) ?>" class="rounded-circle me-3" width="40" height="40">
                            <div>
                                <div class="fw-semibold"><?= $log->full_name ?></div>
                                <small class="text-muted"><?= timeAgo($log->created_at) ?></small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 fw-bold">Recent Students</h6></div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($stats['recent_students'] as $student): ?>
                    <div class="list-group-item py-3">
                        <div class="d-flex align-items-center">
                            <img src="<?= getAvatar($student->first_name . ' ' . $student->last_name, 40) ?>" class="rounded-circle me-3" width="40" height="40">
                            <div>
                                <div class="fw-semibold"><?= $student->first_name ?> <?= $student->last_name ?></div>
                                <small class="text-muted"><?= $student->student_id ?? 'N/A' ?> | <?= timeAgo($student->created_at) ?></small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('monthlyChart');
if (ctx) {
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            datasets: [{
                label: 'Students',
                data: [0,0,0,0,0,0,0,0,0,0,0,0],
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78,115,223,0.05)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { drawBorder: false } } }
        }
    });
}
</script>
