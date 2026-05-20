<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0"><?= $expense ? 'Edit' : 'Add' ?> Expense</h5>
    <a href="<?= url('expenses') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="<?= $expense ? url('expenses/update/' . $expense['id']) : url('expenses/store') ?>">
    <div class="form-card">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Expense Date *</label>
                <input type="date" name="expense_date" class="form-control" value="<?= e($expense['expense_date'] ?? date('Y-m-d')) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Expense Head *</label>
                <input type="text" name="expense_head" class="form-control" value="<?= e($expense['expense_head'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Vendor</label>
                <select name="vendor_id" class="form-control select2">
                    <option value="">Select Vendor</option>
                    <?php foreach ($vendors as $v): ?>
                    <option value="<?= $v['id'] ?>" <?= ($expense['vendor_id'] ?? '') == $v['id'] ? 'selected' : '' ?>><?= e($v['vendor_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Invoice No</label>
                <input type="text" name="invoice_no" class="form-control" value="<?= e($expense['invoice_no'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Amount (excl. GST)</label>
                <input type="number" step="0.01" name="amount" class="form-control" value="<?= e($expense['amount'] ?? 0) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">GST Amount</label>
                <input type="number" step="0.01" name="gst_amount" class="form-control" value="<?= e($expense['gst_amount'] ?? 0) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Payment Status</label>
                <select name="payment_status" class="form-control">
                    <option value="pending" <?= ($expense['payment_status'] ?? '') == 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="paid" <?= ($expense['payment_status'] ?? '') == 'paid' ? 'selected' : '' ?>>Paid</option>
                    <option value="partial" <?= ($expense['payment_status'] ?? '') == 'partial' ? 'selected' : '' ?>>Partial</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Payment Date</label>
                <input type="date" name="payment_date" class="form-control" value="<?= e($expense['payment_date'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-control">
                    <option value="">Select</option>
                    <option value="cash" <?= ($expense['payment_method'] ?? '') == 'cash' ? 'selected' : '' ?>>Cash</option>
                    <option value="bank_transfer" <?= ($expense['payment_method'] ?? '') == 'bank_transfer' ? 'selected' : '' ?>>Bank Transfer</option>
                    <option value="cheque" <?= ($expense['payment_method'] ?? '') == 'cheque' ? 'selected' : '' ?>>Cheque</option>
                    <option value="upi" <?= ($expense['payment_method'] ?? '') == 'upi' ? 'selected' : '' ?>>UPI</option>
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label">Remarks</label>
                <textarea name="remarks" class="form-control" rows="2"><?= e($expense['remarks'] ?? '') ?></textarea>
            </div>
        </div>
    </div>
    <div class="mt-3"><button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?= $expense ? 'Update' : 'Save' ?> Expense</button></div>
</form>
