<?php $title = $entity ? 'Edit Entity' : 'New Entity'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-building me-2"></i><?= $title ?></h4>
    <a href="/entities" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= $entity ? '/entities/update/' . $entity->id : '/entities' ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Company Name <span class="text-danger">*</span></label>
                    <input type="text" name="company_name" class="form-control" value="<?= e($entity->company_name ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Legal Name <span class="text-danger">*</span></label>
                    <input type="text" name="legal_name" class="form-control" value="<?= e($entity->legal_name ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Registration No.</label>
                    <input type="text" name="registration_number" class="form-control" value="<?= e($entity->registration_number ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">GST Number</label>
                    <input type="text" name="gst_number" class="form-control" value="<?= e($entity->gst_number ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">PAN Number</label>
                    <input type="text" name="pan_number" class="form-control" value="<?= e($entity->pan_number ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">TAN Number</label>
                    <input type="text" name="tan_number" class="form-control" value="<?= e($entity->tan_number ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Base Currency</label>
                    <select name="base_currency" class="form-select">
                        <option value="INR" <?= ($entity->base_currency ?? 'INR') == 'INR' ? 'selected' : '' ?>>INR - Indian Rupee</option>
                        <option value="USD" <?= ($entity->base_currency ?? '') == 'USD' ? 'selected' : '' ?>>USD - US Dollar</option>
                        <option value="EUR" <?= ($entity->base_currency ?? '') == 'EUR' ? 'selected' : '' ?>>EUR - Euro</option>
                        <option value="GBP" <?= ($entity->base_currency ?? '') == 'GBP' ? 'selected' : '' ?>>GBP - British Pound</option>
                        <option value="AED" <?= ($entity->base_currency ?? '') == 'AED' ? 'selected' : '' ?>>AED - UAE Dirham</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Country</label>
                    <input type="text" name="country" class="form-control" value="<?= e($entity->country ?? 'India') ?>">
                </div>
                <?php if (!$entity): ?>
                <div class="col-md-6">
                    <label class="form-label">Financial Year Start <span class="text-danger">*</span></label>
                    <input type="date" name="financial_year_start" class="form-control" value="<?= config('financial.fiscal_year_start') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Financial Year End <span class="text-danger">*</span></label>
                    <input type="date" name="financial_year_end" class="form-control" value="<?= config('financial.fiscal_year_end') ?>" required>
                </div>
                <?php endif; ?>
                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2"><?= e($entity->address ?? '') ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control" value="<?= e($entity->city ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">State</label>
                    <input type="text" name="state" class="form-control" value="<?= e($entity->state ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Pincode</label>
                    <input type="text" name="pincode" class="form-control" value="<?= e($entity->pincode ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?= e($entity->phone ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= e($entity->email ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Website</label>
                    <input type="url" name="website" class="form-control" value="<?= e($entity->website ?? '') ?>">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><?= $entity ? 'Update Entity' : 'Create Entity' ?></button>
                <a href="/entities" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
