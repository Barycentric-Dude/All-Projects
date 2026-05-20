<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Society: <?= e($society['society_name']) ?></h5>
    <div>
        <a href="<?= url('societies/edit/' . $society['id']) ?>" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit</a>
        <a href="<?= url('societies') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card card bg-info text-white p-3"><h3 class="mb-0"><?= $stats['flats'] ?></h3><small>Flats</small></div></div>
    <div class="col-md-3"><div class="stat-card card bg-success text-white p-3"><h3 class="mb-0"><?= $stats['owners'] ?></h3><small>Owners</small></div></div>
    <div class="col-md-3"><div class="stat-card card bg-warning text-white p-3"><h3 class="mb-0"><?= $stats['tenants'] ?></h3><small>Active Tenants</small></div></div>
    <div class="col-md-3"><div class="stat-card card bg-primary text-white p-3"><h3 class="mb-0"><?= $stats['users'] ?></h3><small>Users</small></div></div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="widget-card">
            <h6>Society Details</h6>
            <table class="table table-sm">
                <tr><th>Code</th><td><?= e($society['society_code']) ?></td></tr>
                <tr><th>Registration</th><td><?= e($society['registration_no'] ?: '-') ?></td></tr>
                <tr><th>Address</th><td><?= e($society['address'] ?: '-') ?></td></tr>
                <tr><th>City/State</th><td><?= e($society['city']) ?>, <?= e($society['state']) ?></td></tr>
                <tr><th>Contact</th><td><?= e($society['contact_no']) ?></td></tr>
                <tr><th>Email</th><td><?= e($society['email']) ?></td></tr>
                <tr><th>Bank</th><td><?= e($society['bank_name'] ?: '-') ?> - <?= e($society['bank_account'] ?: '-') ?></td></tr>
                <tr><th>Status</th><td><?= statusBadge($society['status']) ?></td></tr>
            </table>
        </div>
    </div>
    <div class="col-md-6">
        <div class="widget-card">
            <h6>Flats (<?= count($flats) ?>)</h6>
            <table class="table table-sm">
                <thead><tr><th>Flat</th><th>Wing</th><th>Type</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($flats as $f): ?>
                    <tr><td><?= e($f['flat_number']) ?></td><td><?= e($f['wing_name'] ?? '-') ?></td><td><?= e($f['flat_type_id'] ?? '-') ?></td><td><?= statusBadge($f['occupancy_status']) ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
