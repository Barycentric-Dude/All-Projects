<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0"><?= $society ? 'Edit' : 'Create' ?> Society</h5>
    <a href="<?= url('societies') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="<?= $society ? url('societies/update/' . $society['id']) : url('societies/store') ?>" enctype="multipart/form-data" class="needs-validation" novalidate>
    <div class="form-card">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Society Code *</label>
                <input type="text" name="society_code" class="form-control" value="<?= e($society['society_code'] ?? 'SOC' . rand(100,999)) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Society Name *</label>
                <input type="text" name="society_name" class="form-control" value="<?= e($society['society_name'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Registration No</label>
                <input type="text" name="registration_no" class="form-control" value="<?= e($society['registration_no'] ?? '') ?>">
            </div>
            <div class="col-md-12">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2"><?= e($society['address'] ?? '') ?></textarea>
            </div>
            <div class="col-md-3">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" value="<?= e($society['city'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">State</label>
                <input type="text" name="state" class="form-control" value="<?= e($society['state'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Pincode</label>
                <input type="text" name="pincode" class="form-control" value="<?= e($society['pincode'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Contact No</label>
                <input type="text" name="contact_no" class="form-control" value="<?= e($society['contact_no'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= e($society['email'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">No of Buildings</label>
                <input type="number" name="no_of_buildings" class="form-control" value="<?= e($society['no_of_buildings'] ?? 1) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Total Flats</label>
                <input type="number" name="total_flats" class="form-control" value="<?= e($society['total_flats'] ?? 0) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Billing Cycle</label>
                <select name="billing_cycle" class="form-control">
                    <option value="monthly" <?= ($society['billing_cycle'] ?? '') == 'monthly' ? 'selected' : '' ?>>Monthly</option>
                    <option value="quarterly" <?= ($society['billing_cycle'] ?? '') == 'quarterly' ? 'selected' : '' ?>>Quarterly</option>
                    <option value="yearly" <?= ($society['billing_cycle'] ?? '') == 'yearly' ? 'selected' : '' ?>>Yearly</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Currency</label>
                <select name="currency" class="form-control">
                    <option value="INR" <?= ($society['currency'] ?? 'INR') == 'INR' ? 'selected' : '' ?>>INR</option>
                    <option value="USD" <?= ($society['currency'] ?? '') == 'USD' ? 'selected' : '' ?>>USD</option>
                </select>
            </div>
            <?php if ($society): ?>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="active" <?= $society['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $society['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-card mt-3">
        <h6>Bank Details</h6>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Bank Name</label>
                <input type="text" name="bank_name" class="form-control" value="<?= e($society['bank_name'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Account No</label>
                <input type="text" name="bank_account" class="form-control" value="<?= e($society['bank_account'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">IFSC Code</label>
                <input type="text" name="bank_ifsc" class="form-control" value="<?= e($society['bank_ifsc'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">GST No</label>
                <input type="text" name="gst_no" class="form-control" value="<?= e($society['gst_no'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">PAN No</label>
                <input type="text" name="pan_no" class="form-control" value="<?= e($society['pan_no'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Logo</label>
                <input type="file" name="logo" class="form-control" accept="image/*">
            </div>
        </div>
    </div>

    <div class="mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?= $society ? 'Update' : 'Create' ?> Society</button>
    </div>
</form>
