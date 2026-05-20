<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Owner: <?= e($owner['owner_name']) ?></h5>
    <div>
        <a href="<?= url('owners/edit/' . $owner['id']) ?>" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit</a>
        <a href="<?= url('owners') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="widget-card">
            <h6>Owner Details</h6>
            <table class="table table-sm">
                <tr><th>Flat</th><td><?= e($owner['wing_name'] ?? '') ?>-<?= e($owner['flat_number']) ?></td></tr>
                <tr><th>Name</th><td><?= e($owner['owner_name']) ?></td></tr>
                <tr><th>Mobile</th><td><?= e($owner['mobile']) ?></td></tr>
                <tr><th>Email</th><td><?= e($owner['email'] ?: '-') ?></td></tr>
                <tr><th>Aadhaar</th><td><?= e($owner['aadhaar_no'] ?: '-') ?></td></tr>
                <tr><th>PAN</th><td><?= e($owner['pan_no'] ?: '-') ?></td></tr>
                <tr><th>Family</th><td><?= $owner['family_members'] ?> members</td></tr>
                <tr><th>Purchase Date</th><td><?= formatDate($owner['purchase_date']) ?></td></tr>
            </table>
        </div>
    </div>
    <div class="col-md-4">
        <div class="widget-card">
            <h6>Vehicles</h6>
            <?php if ($vehicles): ?>
            <table class="table table-sm">
                <thead><tr><th>Type</th><th>Number</th><th>Model</th></tr></thead>
                <tbody>
                    <?php foreach ($vehicles as $v): ?>
                    <tr><td><?= e($v['vehicle_type']) ?></td><td><?= e($v['vehicle_number']) ?></td><td><?= e($v['vehicle_model'] ?: '-') ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p class="text-muted">No vehicles registered</p>
            <?php endif; ?>
        </div>
        <div class="widget-card mt-3">
            <h6>Tenants</h6>
            <?php if ($tenants): ?>
            <table class="table table-sm">
                <thead><tr><th>Name</th><th>Mobile</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($tenants as $t): ?>
                    <tr><td><?= e($t['tenant_name']) ?></td><td><?= e($t['mobile']) ?></td><td><?= statusBadge($t['status']) ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p class="text-muted">No active tenants</p>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-4">
        <div class="widget-card">
            <h6>Bills</h6>
            <table class="table table-sm">
                <thead><tr><th>Month</th><th>Amount</th><th>Paid</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($bills as $b): ?>
                    <tr>
                        <td><?= formatDate($b['bill_month'], 'M Y') ?></td>
                        <td><?= formatMoney($b['total_payable']) ?></td>
                        <td><?= formatMoney($b['total_paid']) ?></td>
                        <td><?= statusBadge($b['status']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
