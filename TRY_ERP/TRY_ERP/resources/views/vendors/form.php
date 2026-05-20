<?php $title = $vendor ? 'Edit Vendor' : 'New Vendor'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-truck me-2"></i><?= $title ?></h4>
    <a href="/vendors" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= $vendor ? '/vendors/update/' . $vendor->id : '/vendors' ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Vendor Code</label>
                    <input type="text" name="vendor_code" class="form-control" value="<?= e($vendor->vendor_code ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Vendor Name <span class="text-danger">*</span></label>
                    <input type="text" name="vendor_name" class="form-control" value="<?= e($vendor->vendor_name ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Group</label>
                    <select name="vendor_group_id" class="form-select">
                        <option value="">-- None --</option>
                        <?php foreach ($groups as $g): ?>
                            <option value="<?= $g->id ?>" <?= ($vendor->vendor_group_id ?? '') == $g->id ? 'selected' : '' ?>><?= e($g->name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Contact Person</label>
                    <input type="text" name="contact_person" class="form-control" value="<?= e($vendor->contact_person ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= e($vendor->email ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?= e($vendor->phone ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label>Mobile</label>
                    <input type="text" name="mobile" class="form-control" value="<?= e($vendor->mobile ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label>GST Number</label>
                    <input type="text" name="gst_number" class="form-control" value="<?= e($vendor->gst_number ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label>PAN Number</label>
                    <input type="text" name="pan_number" class="form-control" value="<?= e($vendor->pan_number ?? '') ?>">
                </div>
                <div class="col-12">
                    <label>Address</label>
                    <textarea name="address" class="form-control" rows="2"><?= e($vendor->address ?? '') ?></textarea>
                </div>
                <div class="col-md-3">
                    <label>City</label>
                    <input type="text" name="city" class="form-control" value="<?= e($vendor->city ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label>State</label>
                    <input type="text" name="state" class="form-control" value="<?= e($vendor->state ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label>Country</label>
                    <input type="text" name="country" class="form-control" value="<?= e($vendor->country ?? 'India') ?>">
                </div>
                <div class="col-md-3">
                    <label>Pincode</label>
                    <input type="text" name="pincode" class="form-control" value="<?= e($vendor->pincode ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label>Payment Terms</label>
                    <input type="text" name="payment_terms" class="form-control" value="<?= e($vendor->payment_terms ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label>Account</label>
                    <select name="account_id" class="form-select">
                        <option value="">-- Auto --</option>
                        <?php foreach ($accounts as $a): ?>
                            <option value="<?= $a->id ?>" <?= ($vendor->account_id ?? '') == $a->id ? 'selected' : '' ?>><?= e($a->account_code) ?> - <?= e($a->account_name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Active?</label>
                    <select name="is_active" class="form-select">
                        <option value="1" <?= ($vendor->is_active ?? 1) == 1 ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= ($vendor->is_active ?? '') === '0' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><?= $vendor ? 'Update' : 'Create' ?> Vendor</button>
                <a href="/vendors" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
