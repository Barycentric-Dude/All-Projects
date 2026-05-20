<?php $title = $workflow ? 'Edit Workflow' : 'Add Workflow'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-diagram-3 me-2"></i><?= $title ?></h4>
    <a href="/approvals/workflows" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= $workflow ? '/approvals/workflows/update/' . $workflow->id : '/approvals/workflows' ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Workflow Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?= e($workflow->name ?? '') ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Module <span class="text-danger">*</span></label>
                    <select name="module" class="form-select" required>
                        <?php foreach (['VOUCHER','PURCHASE','PAYMENT','SALES','RECEIPT','JOURNAL'] as $m): ?>
                        <option value="<?= $m ?>" <?= ($workflow->module ?? 'VOUCHER') == $m ? 'selected' : '' ?>><?= ucfirst(strtolower($m)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Min Amount</label>
                    <input type="number" name="min_amount" class="form-control" step="0.01" value="<?= e($workflow->min_amount ?? '0') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Max Amount</label>
                    <input type="number" name="max_amount" class="form-control" step="0.01" value="<?= e($workflow->max_amount ?? '999999999.99') ?>">
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" value="1" id="isActive" <?= (!isset($workflow) || $workflow->is_active) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isActive">Active</label>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><?= $workflow ? 'Update' : 'Save' ?> Workflow</button>
                </div>
            </div>
        </form>
    </div>
</div>
