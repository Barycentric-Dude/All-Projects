<?php $title = $account ? 'Edit Account' : 'New Account'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-journal-plus me-2"></i><?= $title ?></h4>
    <a href="/accounts" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= $account ? '/accounts/update/' . $account->id : '/accounts' ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Account Code <span class="text-danger">*</span></label>
                    <input type="text" name="account_code" class="form-control" value="<?= e($account->account_code ?? '') ?>" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Account Name <span class="text-danger">*</span></label>
                    <input type="text" name="account_name" class="form-control" value="<?= e($account->account_name ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Account Type</label>
                    <select name="account_type_id" class="form-select" required>
                        <?php foreach ($accountTypes as $t): ?>
                            <option value="<?= $t->id ?>" <?= ($account->account_type_id ?? '') == $t->id ? 'selected' : '' ?>><?= e($t->name) ?> (<?= e($t->normal_side) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Parent Account</label>
                    <select name="parent_id" class="form-select">
                        <option value="">-- None (Top Level) --</option>
                        <?php foreach ($parents as $p): ?>
                            <option value="<?= $p->id ?>" <?= ($account->parent_id ?? '') == $p->id ? 'selected' : '' ?>><?= e($p->account_code) ?> - <?= e($p->account_name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Currency</label>
                    <select name="currency" class="form-select">
                        <option value="">-- Base Currency --</option>
                        <option value="USD" <?= ($account->currency ?? '') == 'USD' ? 'selected' : '' ?>>USD</option>
                        <option value="EUR" <?= ($account->currency ?? '') == 'EUR' ? 'selected' : '' ?>>EUR</option>
                        <option value="GBP" <?= ($account->currency ?? '') == 'GBP' ? 'selected' : '' ?>>GBP</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Is Posting Account?</label>
                    <select name="is_posting" class="form-select">
                        <option value="1" <?= ($account->is_posting ?? 1) == 1 ? 'selected' : '' ?>>Yes</option>
                        <option value="0" <?= ($account->is_posting ?? '') === '0' ? 'selected' : '' ?>>No (Group)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Active?</label>
                    <select name="is_active" class="form-select">
                        <option value="1" <?= ($account->is_active ?? 1) == 1 ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= ($account->is_active ?? '') === '0' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2"><?= e($account->description ?? '') ?></textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><?= $account ? 'Update Account' : 'Create Account' ?></button>
                <a href="/accounts" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
