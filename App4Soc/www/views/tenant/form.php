<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0"><?= $tenant ? 'Edit' : 'Add' ?> Tenant</h5>
    <a href="<?= url('tenants') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="<?= $tenant ? url('tenants/update/' . $tenant['id']) : url('tenants/store') ?>" enctype="multipart/form-data" class="needs-validation" novalidate>
    <div class="form-card">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Flat *</label>
                <select name="flat_id" class="form-control select2" required <?= $tenant ? 'disabled' : '' ?>>
                    <option value="">Select Flat</option>
                    <?php foreach ($flats as $f): ?>
                    <option value="<?= $f['id'] ?>" <?= ($tenant['flat_id'] ?? '') == $f['id'] ? 'selected' : '' ?>><?= e($f['wing_name'] ?? '') ?>-<?= e($f['flat_number']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Owner</label>
                <select name="owner_id" class="form-control select2">
                    <option value="">Select Owner</option>
                    <?php foreach ($owners as $o): ?>
                    <option value="<?= $o['id'] ?>" <?= ($tenant['owner_id'] ?? '') == $o['id'] ? 'selected' : '' ?>><?= e($o['owner_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tenant Name *</label>
                <input type="text" name="tenant_name" class="form-control" value="<?= e($tenant['tenant_name'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Mobile *</label>
                <input type="text" name="mobile" class="form-control" value="<?= e($tenant['mobile'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= e($tenant['email'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Aadhaar No</label>
                <input type="text" name="aadhaar_no" class="form-control" value="<?= e($tenant['aadhaar_no'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Family Members</label>
                <input type="number" name="family_members" class="form-control" value="<?= e($tenant['family_members'] ?? 0) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Monthly Rent</label>
                <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" step="0.01" name="monthly_rent" class="form-control" value="<?= e($tenant['monthly_rent'] ?? 0) ?>">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label">Rental Start Date</label>
                <input type="date" name="rental_start_date" class="form-control" value="<?= e($tenant['rental_start_date'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Rental End Date</label>
                <input type="date" name="rental_end_date" class="form-control" value="<?= e($tenant['rental_end_date'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Agreement Document</label>
                <input type="file" name="agreement_file" class="form-control" accept=".pdf,.doc,.docx">
            </div>
            <?php if ($tenant): ?>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="active" <?= $tenant['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="pending" <?= $tenant['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="inactive" <?= $tenant['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    <option value="rejected" <?= $tenant['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                </select>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?= $tenant ? 'Update' : 'Add' ?> Tenant</button>
    </div>
</form>
