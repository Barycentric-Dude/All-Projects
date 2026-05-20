<style>
@media print {
    .no-print { display: none !important; }
    .receipt-container { border: none !important; box-shadow: none !important; }
}
</style>

<div class="no-print mb-3">
    <button onclick="window.print()" class="btn btn-primary">
        <i class="fas fa-print"></i> Print Receipt
    </button>
    <a href="<?= baseUrl('fees/collections') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Collections
    </a>
</div>

<div class="card shadow receipt-container">
    <div class="card-body p-4">
        <div class="row border-bottom pb-3 mb-3">
            <div class="col-6">
                <h3 class="fw-bold text-primary mb-1"><?= SITE_NAME ?></h3>
                <p class="mb-1 text-muted small"><?= getSetting('address', '') ?></p>
                <p class="mb-1 text-muted small">Phone: <?= getSetting('phone', '') ?> | Email: <?= getSetting('email', '') ?></p>
            </div>
            <div class="col-6 text-end">
                <h2 class="fw-bold">RECEIPT</h2>
                <h5 class="text-muted"># <?= $payment->receipt_no ?></h5>
                <p class="mb-0">Date: <?= formatDateTime($payment->created_at) ?></p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-6">
                <strong>Student Details:</strong>
                <p class="mb-0">Name: <?= $payment->first_name ?> <?= $payment->last_name ?></p>
                <p class="mb-0">Student ID: <?= $payment->student_id ?></p>
                <p class="mb-0">Class: <?= $payment->class_name ?? 'N/A' ?></p>
            </div>
            <div class="col-6 text-end">
                <strong>Payment Details:</strong>
                <p class="mb-0">Payment Method: <?= ucfirst($payment->payment_method) ?></p>
                <?php if ($payment->transaction_id): ?>
                    <p class="mb-0">Transaction ID: <?= $payment->transaction_id ?></p>
                <?php endif; ?>
                <?php if ($payment->reference_number): ?>
                    <p class="mb-0">Reference No: <?= $payment->reference_number ?></p>
                <?php endif; ?>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th style="width: 60%">Description</th>
                    <th class="text-end" style="width: 40%">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($items) > 0): ?>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= $item->category_name ?? 'Fee Payment' ?></td>
                            <td class="text-end fw-semibold"><?= formatMoney($item->amount) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td>Fee Payment</td>
                        <td class="text-end fw-semibold"><?= formatMoney($payment->amount) ?></td>
                    </tr>
                <?php endif; ?>
                <tr class="table-primary fw-bold">
                    <td class="text-end">Total Paid</td>
                    <td class="text-end"><?= formatMoney($payment->amount) ?></td>
                </tr>
            </tbody>
        </table>

        <div class="row mt-3">
            <div class="col-6">
                <p class="fw-semibold">Amount in Words:</p>
                <p class="text-muted"><?= ucwords(strtolower(numberToWords($payment->amount))) ?> <?= getSetting('currency_name', 'Dollars') ?> Only</p>
                <?php if ($payment->notes): ?>
                    <p><strong>Notes:</strong> <?= $payment->notes ?></p>
                <?php endif; ?>
            </div>
            <div class="col-6 text-end">
                <p class="mb-5"></p>
                <p class="fw-semibold mb-0">Authorized Signature</p>
                <p class="text-muted small"><?= SITE_NAME ?></p>
            </div>
        </div>

        <div class="border-top pt-2 mt-3 text-center text-muted small">
            This is a computer-generated receipt. No signature required.
        </div>
    </div>
</div>

<script>
    window.onload = function() {
        setTimeout(function() { window.print(); }, 500);
    };
</script>
