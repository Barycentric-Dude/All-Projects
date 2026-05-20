<?php $title = $bank ? 'Edit Bank' : 'Add Bank'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-bank me-2"></i><?= $title ?></h4>
    <a href="/banks" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= $bank ? '/banks/update/' . $bank->id : '/banks' ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Bank Name <span class="text-danger">*</span></label>
                    <input type="text" name="bank_name" class="form-control" value="<?= e($bank->bank_name ?? '') ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Account Type</label>
                    <select name="account_type" class="form-select">
                        <?php foreach (['SAVINGS','CURRENT','OD','FD','NRE','NRO'] as $t): ?>
                        <option value="<?= $t ?>" <?= ($bank->account_type ?? 'CURRENT') == $t ? 'selected' : '' ?>><?= $t ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Account Number <span class="text-danger">*</span></label>
                    <input type="text" name="account_number" class="form-control" value="<?= e($bank->account_number ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Branch</label>
                    <input type="text" name="branch_name" class="form-control" value="<?= e($bank->branch_name ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">IFSC Code</label>
                    <input type="text" name="ifsc_code" class="form-control" value="<?= e($bank->ifsc_code ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">SWIFT Code</label>
                    <input type="text" name="swift_code" class="form-control" value="<?= e($bank->swift_code ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">MICR Code</label>
                    <input type="text" name="micr_code" class="form-control" value="<?= e($bank->micr_code ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Linked Ledger Account <span class="text-danger">*</span></label>
                    <select name="account_id" class="form-select" required>
                        <option value="">Select Account</option>
                        <?php foreach ($accounts as $a): ?>
                        <option value="<?= $a->id ?>" <?= ($bank->account_id ?? '') == $a->id ? 'selected' : '' ?>><?= e($a->account_code) ?> - <?= e($a->account_name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php if (!$bank): ?>
                <div class="col-md-3">
                    <label class="form-label">Opening Balance</label>
                    <input type="number" name="opening_balance" class="form-control" step="0.01" value="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label">As On Date</label>
                    <input type="date" name="as_on_date" class="form-control" value="<?= date('Y-m-d') ?>">
                </div>
                <?php endif; ?>
                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" value="1" id="isActive" <?= (!isset($bank) || $bank->is_active) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isActive">Active</label>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i><?= $bank ? 'Update' : 'Save' ?> Bank</button>
                </div>
            </div>
        </form>
    </div>
</div>
