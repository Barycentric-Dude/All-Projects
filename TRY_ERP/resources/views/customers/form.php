<?php $title = $customer ? 'Edit Customer' : 'New Customer'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-person-plus me-2"></i><?= $title ?></h4>
    <a href="/customers" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= $customer ? '/customers/update/' . $customer->id : '/customers' ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Customer Code</label>
                    <input type="text" name="customer_code" class="form-control" value="<?= e($customer->customer_code ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                    <input type="text" name="customer_name" class="form-control" value="<?= e($customer->customer_name ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Group</label>
                    <select name="customer_group_id" class="form-select">
                        <option value="">-- None --</option>
                        <?php foreach ($groups as $g): ?>
                            <option value="<?= $g->id ?>" <?= ($customer->customer_group_id ?? '') == $g->id ? 'selected' : '' ?>><?= e($g->name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Contact Person</label>
                    <input type="text" name="contact_person" class="form-control" value="<?= e($customer->contact_person ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= e($customer->email ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?= e($customer->phone ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Mobile</label>
                    <input type="text" name="mobile" class="form-control" value="<?= e($customer->mobile ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">GST Number</label>
                    <input type="text" name="gst_number" class="form-control" value="<?= e($customer->gst_number ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">PAN Number</label>
                    <input type="text" name="pan_number" class="form-control" value="<?= e($customer->pan_number ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Billing Address</label>
                    <textarea name="billing_address" class="form-control" rows="2"><?= e($customer->billing_address ?? '') ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Shipping Address</label>
                    <textarea name="shipping_address" class="form-control" rows="2"><?= e($customer->shipping_address ?? '') ?></textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control" value="<?= e($customer->city ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">State</label>
                    <input type="text" name="state" class="form-control" value="<?= e($customer->state ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Country</label>
                    <input type="text" name="country" class="form-control" value="<?= e($customer->country ?? 'India') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Pincode</label>
                    <input type="text" name="pincode" class="form-control" value="<?= e($customer->pincode ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Credit Limit</label>
                    <input type="number" name="credit_limit" class="form-control" step="0.01" value="<?= e($customer->credit_limit ?? 0) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Credit Days</label>
                    <input type="number" name="credit_days" class="form-control" value="<?= e($customer->credit_days ?? 0) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Account</label>
                    <select name="account_id" class="form-select">
                        <option value="">-- Auto --</option>
                        <?php foreach ($accounts as $a): ?>
                            <option value="<?= $a->id ?>" <?= ($customer->account_id ?? '') == $a->id ? 'selected' : '' ?>><?= e($a->account_code) ?> - <?= e($a->account_name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Active?</label>
                    <select name="is_active" class="form-select">
                        <option value="1" <?= ($customer->is_active ?? 1) == 1 ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= ($customer->is_active ?? '') === '0' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><?= $customer ? 'Update' : 'Create' ?> Customer</button>
                <a href="/customers" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
