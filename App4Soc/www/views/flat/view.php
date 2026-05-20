<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Flat: <?= e($flat['wing_name'] ?? '') ?>-<?= e($flat['flat_number']) ?></h5>
    <div>
        <a href="<?= url('flats/edit/' . $flat['id']) ?>" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit</a>
        <a href="<?= url('owners/create?flat_id=' . $flat['id']) ?>" class="btn btn-success"><i class="bi bi-person-plus"></i> Add Owner</a>
        <a href="<?= url('flats') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="widget-card">
            <h6>Flat Details</h6>
            <table class="table table-sm">
                <tr><th>Flat Number</th><td><?= e($flat['flat_number']) ?></td></tr>
                <tr><th>Wing</th><td><?= e($flat['wing_name'] ?? '-') ?></td></tr>
                <tr><th>Floor</th><td><?= $flat['floor_number'] ?></td></tr>
                <tr><th>Type</th><td><?= e($flat['type_name'] ?? '-') ?></td></tr>
                <tr><th>Built-up Area</th><td><?= number_format($flat['built_up_area']) ?> sq.ft</td></tr>
                <tr><th>Status</th><td><?= statusBadge($flat['occupancy_status']) ?></td></tr>
                <tr><th>Water Meter</th><td><?= e($flat['water_meter_no'] ?: '-') ?></td></tr>
                <tr><th>Electric Meter</th><td><?= e($flat['electric_meter_no'] ?: '-') ?></td></tr>
            </table>
        </div>
    </div>
    <div class="col-md-4">
        <div class="widget-card">
            <h6>Current Owner</h6>
            <?php if ($owner): ?>
            <table class="table table-sm">
                <tr><th>Name</th><td><?= e($owner['owner_name']) ?></td></tr>
                <tr><th>Mobile</th><td><?= e($owner['mobile']) ?></td></tr>
                <tr><th>Email</th><td><?= e($owner['email'] ?: '-') ?></td></tr>
            </table>
            <?php else: ?>
            <p class="text-muted">No owner assigned</p>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-4">
        <div class="widget-card">
            <h6>Current Tenant</h6>
            <?php if ($tenant): ?>
            <table class="table table-sm">
                <tr><th>Name</th><td><?= e($tenant['tenant_name']) ?></td></tr>
                <tr><th>Mobile</th><td><?= e($tenant['mobile']) ?></td></tr>
                <tr><th>Period</th><td><?= formatDate($tenant['rental_start_date']) ?> - <?= formatDate($tenant['rental_end_date']) ?></td></tr>
            </table>
            <?php else: ?>
            <p class="text-muted">No tenant</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="widget-card mt-3">
    <h6>Recent Bills</h6>
    <table class="table table-sm">
        <thead><tr><th>Bill No</th><th>Month</th><th>Amount</th><th>Paid</th><th>Balance</th><th>Status</th></tr></thead>
        <tbody>
            <?php foreach ($bills as $b): ?>
            <tr>
                <td><?= e($b['bill_no']) ?></td>
                <td><?= formatDate($b['bill_month'], 'M Y') ?></td>
                <td><?= formatMoney($b['total_payable']) ?></td>
                <td><?= formatMoney($b['total_paid']) ?></td>
                <td><?= formatMoney($b['closing_balance']) ?></td>
                <td><?= statusBadge($b['status']) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($bills)): ?>
            <tr><td colspan="6" class="text-muted text-center">No bills generated</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
