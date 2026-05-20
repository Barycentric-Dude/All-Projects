<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Add Receipt for <?= e($bill['wing_name'] ?? '') ?>-<?= e($bill['flat_number']) ?></h5>
    <a href="<?= url('maintenance/bills') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="<?= url('maintenance/receipts/store') ?>" class="needs-validation" novalidate>
    <input type="hidden" name="bill_id" value="<?= $bill['id'] ?>">
    <div class="form-card">
        <div class="row">
            <div class="col-md-6">
                <h6 class="mb-3">Bill Summary</h6>
                <table class="table table-sm">
                    <tr><th>Bill No</th><td><?= e($bill['bill_no']) ?></td></tr>
                    <tr><th>Flat</th><td><?= e($bill['wing_name'] ?? '') ?>-<?= e($bill['flat_number']) ?></td></tr>
                    <tr><th>Month</th><td><?= formatDate($bill['bill_month'], 'M Y') ?></td></tr>
                    <tr><th>Total Payable</th><td><?= formatMoney($bill['total_payable']) ?></td></tr>
                    <tr><th>Already Paid</th><td><?= formatMoney($bill['total_paid']) ?></td></tr>
                    <tr class="table-warning"><th>Outstanding</th><td><strong><?= formatMoney($bill['closing_balance']) ?></strong></td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="mb-3">Receipt Details</h6>
                <div class="mb-3">
                    <label class="form-label">Receipt Date *</label>
                    <input type="date" name="receipt_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Amount *</label>
                    <div class="input-group">
                        <span class="input-group-text">₹</span>
                        <input type="number" step="0.01" name="amount" class="form-control" max="<?= $bill['closing_balance'] ?>" value="<?= $bill['closing_balance'] ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-control">
                        <option value="cash">Cash</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="cheque">Cheque</option>
                        <option value="upi">UPI</option>
                        <option value="card">Card</option>
                        <option value="online">Online</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Transaction ID</label>
                    <input type="text" name="transaction_id" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Bank Name</label>
                    <input type="text" name="bank_name" class="form-control">
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Cheque No</label>
                        <input type="text" name="cheque_no" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Cheque Date</label>
                        <input type="date" name="cheque_date" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2"></textarea>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-success btn-lg"><i class="bi bi-check-lg"></i> Record Receipt</button>
    </div>
</form>
