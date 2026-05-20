<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Society Settings</h5>
</div>

<form method="POST" action="<?= url('settings/update') ?>">
    <div class="form-card">
        <h6>Society Information</h6>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Society Name</label><input type="text" name="society_name" class="form-control" value="<?= e($society['society_name'] ?? '') ?>"></div>
            <div class="col-md-6"><label class="form-label">Contact No</label><input type="text" name="contact_no" class="form-control" value="<?= e($society['contact_no'] ?? '') ?>"></div>
            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e($society['email'] ?? '') ?>"></div>
            <div class="col-md-12"><label class="form-label">Address</label><textarea name="address" class="form-control"><?= e($society['address'] ?? '') ?></textarea></div>
            <div class="col-md-4"><label class="form-label">City</label><input type="text" name="city" class="form-control" value="<?= e($society['city'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">State</label><input type="text" name="state" class="form-control" value="<?= e($society['state'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">Pincode</label><input type="text" name="pincode" class="form-control" value="<?= e($society['pincode'] ?? '') ?>"></div>
        </div>
    </div>
    <div class="form-card mt-3">
        <h6>Bank Details</h6>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Bank Name</label><input type="text" name="bank_name" class="form-control" value="<?= e($society['bank_name'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">Account No</label><input type="text" name="bank_account" class="form-control" value="<?= e($society['bank_account'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">IFSC Code</label><input type="text" name="bank_ifsc" class="form-control" value="<?= e($society['bank_ifsc'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">GST No</label><input type="text" name="gst_no" class="form-control" value="<?= e($society['gst_no'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">PAN No</label><input type="text" name="pan_no" class="form-control" value="<?= e($society['pan_no'] ?? '') ?>"></div>
        </div>
    </div>
    <div class="mt-3"><button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Settings</button></div>
</form>
