<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="page-title mb-0">Super Admin Dashboard</h5>
    <span class="text-muted small"><?= date('l, d M Y') ?></span>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card card bg-primary text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small>Total Societies</small>
                    <h3 class="mb-0"><?= $total_societies ?></h3>
                </div>
                <div class="stat-icon bg-white bg-opacity-25"><i class="bi bi-building"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card card bg-success text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small>Total Users</small>
                    <h3 class="mb-0"><?= $total_users ?></h3>
                </div>
                <div class="stat-icon bg-white bg-opacity-25"><i class="bi bi-people"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card card bg-info text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small>Total Flats</small>
                    <h3 class="mb-0"><?= $total_flats ?></h3>
                </div>
                <div class="stat-icon bg-white bg-opacity-25"><i class="bi bi-door-open"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card card bg-warning text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small>Total Bills</small>
                    <h3 class="mb-0"><?= $total_bills ?></h3>
                </div>
                <div class="stat-icon bg-white bg-opacity-25"><i class="bi bi-receipt"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="widget-card">
            <h6>Recent Societies</h6>
            <table class="table table-sm">
                <thead><tr><th>Code</th><th>Name</th><th>Flats</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($recent_societies as $s): ?>
                    <tr>
                        <td><?= e($s['society_code']) ?></td>
                        <td><?= e($s['society_name']) ?></td>
                        <td><?= $s['total_flats'] ?></td>
                        <td><?= statusBadge($s['status']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-6">
        <div class="widget-card">
            <h6>Recent Users</h6>
            <table class="table table-sm">
                <thead><tr><th>Name</th><th>Username</th><th>Role</th></tr></thead>
                <tbody>
                    <?php foreach ($recent_users as $u): ?>
                    <tr>
                        <td><?= e($u['full_name']) ?></td>
                        <td><?= e($u['username']) ?></td>
                        <td><?= e($u['role_name']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
