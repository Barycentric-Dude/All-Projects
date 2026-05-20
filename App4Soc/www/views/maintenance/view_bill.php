<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Bill: <?= e($bill['bill_no']) ?></h5>
    <div>
        <a href="<?= url('maintenance/receipts/create/' . $bill['id']) ?>" class="btn btn-success"><i class="bi bi-cash"></i> Add Receipt</a>
        <a href="<?= url('maintenance/bills/pdf/' . $bill['id']) ?>" class="btn btn-secondary" target="_blank"><i class="bi bi-file-pdf"></i> PDF</a>
        <a href="<?= url('maintenance/bills') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="widget-card">
            <h6>Bill Details</h6>
            <table class="table table-sm">
                <tr><th>Bill No</th><td><?= e($bill['bill_no']) ?></td></tr>
                <tr><th>Flat</th><td><?= e($bill['wing_name'] ?? '') ?>-<?= e($bill['flat_number']) ?></td></tr>
                <tr><th>Owner</th><td><?= e($bill['owner_name'] ?? '-') ?></td></tr>
                <tr><th>Month</th><td><?= formatDate($bill['bill_month'], 'F Y') ?></td></tr>
                <tr><th>Due Date</th><td><?= formatDate($bill['due_date']) ?></td></tr>
                <tr><th>Status</th><td><?= statusBadge($bill['status']) ?></td></tr>
            </table>
        </div>
    </div>
    <div class="col-md-6">
        <div class="widget-card">
            <h6>Amount Summary</h6>
            <table class="table table-sm">
                <tr><th>Opening Arrears</th><td class="text-danger"><?= formatMoney($bill['opening_arrears']) ?></td></tr>
                <tr><th>Current Charges</th><td><?= formatMoney($bill['current_charges']) ?></td></tr>
                <tr><th>Penalty</th><td><?= formatMoney($bill['penalty']) ?></td></tr>
                <tr><th>Adjustments</th><td><?= formatMoney($bill['adjustments']) ?></td></tr>
                <tr class="table-active"><th><strong>Total Payable</strong></th><td><strong><?= formatMoney($bill['total_payable']) ?></strong></td></tr>
                <tr><th>Total Paid</th><td class="text-success"><?= formatMoney($bill['total_paid']) ?></td></tr>
                <tr class="table-warning"><th><strong>Closing Balance</strong></th><td><strong><?= formatMoney($bill['closing_balance']) ?></strong></td></tr>
            </table>
        </div>
    </div>
</div>

<div class="widget-card mt-3">
    <h6>Charge Breakdown</h6>
    <table class="table table-sm">
        <thead><tr><th>#</th><th>Head</th><th>Amount</th></tr></thead>
        <tbody>
            <?php $i = 1; foreach ($details as $d): ?>
            <tr><td><?= $i++ ?></td><td><?= e($d['head_name']) ?></td><td><?= formatMoney($d['amount']) ?></td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="widget-card mt-3">
    <h6>Receipts</h6>
    <table class="table table-sm">
        <thead><tr><th>Receipt No</th><th>Date</th><th>Amount</th><th>Method</th><th>Transaction ID</th></tr></thead>
        <tbody>
            <?php foreach ($receipts as $r): ?>
            <tr>
                <td><?= e($r['receipt_no']) ?></td>
                <td><?= formatDate($r['receipt_date']) ?></td>
                <td><?= formatMoney($r['amount']) ?></td>
                <td><?= ucfirst($r['payment_method']) ?></td>
                <td><?= e($r['transaction_id'] ?: '-') ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($receipts)): ?>
            <tr><td colspan="5" class="text-muted text-center">No receipts</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
