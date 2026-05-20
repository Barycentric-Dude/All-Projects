<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Receipts</h5>
    <a href="<?= url('maintenance/bills') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to Bills</a>
</div>

<div class="table-container">
    <table class="table table-hover datatable">
        <thead>
            <tr>
                <th>Receipt No</th>
                <th>Flat</th>
                <th>Bill No</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Transaction ID</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($receipts as $r): ?>
            <tr>
                <td><strong><?= e($r['receipt_no']) ?></strong></td>
                <td><?= e($r['wing_name'] ?? '') ?>-<?= e($r['flat_number']) ?></td>
                <td><small><?= e($r['bill_no'] ?? '-') ?></small></td>
                <td><?= formatDate($r['receipt_date']) ?></td>
                <td><?= formatMoney($r['amount']) ?></td>
                <td><?= e(ucfirst($r['payment_method'])) ?></td>
                <td><?= e($r['transaction_id'] ?: '-') ?></td>
                <td>
                    <a href="<?= url('maintenance/receipts/delete/' . $r['id']) ?>" class="btn btn-sm btn-danger btn-delete"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($receipts)): ?>
            <tr><td colspan="8" class="text-muted text-center">No receipts</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
