<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Maintenance Bills</h5>
    <div>
        <a href="<?= url('maintenance/bills/generate') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Generate Bills</a>
        <a href="<?= url('maintenance/receipts') ?>" class="btn btn-success"><i class="bi bi-cash"></i> Receipts</a>
    </div>
</div>

<div class="table-container">
    <table class="table table-hover datatable">
        <thead>
            <tr>
                <th>Bill No</th>
                <th>Flat</th>
                <th>Owner</th>
                <th>Month</th>
                <th>Charges</th>
                <th>Paid</th>
                <th>Balance</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bills as $b): ?>
            <tr>
                <td><small><?= e($b['bill_no']) ?></small></td>
                <td><?= e($b['wing_name'] ?? '') ?>-<?= e($b['flat_number']) ?></td>
                <td><?= e($b['owner_name'] ?? '-') ?></td>
                <td><?= formatDate($b['bill_month'], 'M Y') ?></td>
                <td><?= formatMoney($b['total_payable']) ?></td>
                <td><?= formatMoney($b['total_paid']) ?></td>
                <td><strong><?= formatMoney($b['closing_balance']) ?></strong></td>
                <td><?= statusBadge($b['status']) ?></td>
                <td>
                    <a href="<?= url('maintenance/bills/view/' . $b['id']) ?>" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                    <a href="<?= url('maintenance/receipts/create/' . $b['id']) ?>" class="btn btn-sm btn-success"><i class="bi bi-cash"></i></a>
                    <a href="<?= url('maintenance/bills/pdf/' . $b['id']) ?>" class="btn btn-sm btn-secondary" target="_blank"><i class="bi bi-file-pdf"></i></a>
                    <?php if (Auth::checkRole(['super_admin','secretary','treasurer'])): ?>
                    <a href="<?= url('maintenance/bills/delete/' . $b['id']) ?>" class="btn btn-sm btn-danger btn-delete"><i class="bi bi-x-lg"></i></a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($bills)): ?>
            <tr><td colspan="9" class="text-muted text-center">No bills generated yet</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
