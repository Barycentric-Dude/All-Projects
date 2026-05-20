<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0"><?= $owner ? 'Edit' : 'Add' ?> Owner</h5>
    <a href="<?= url('owners') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="<?= $owner ? url('owners/update/' . $owner['id']) : url('owners/store') ?>" enctype="multipart/form-data" class="needs-validation" novalidate>
    <div class="form-card">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Flat *</label>
                <select name="flat_id" class="form-control select2" required <?= $owner ? 'disabled' : '' ?>>
                    <option value="">Select Flat</option>
                    <?php foreach ($flats as $f): ?>
                    <option value="<?= $f['id'] ?>" <?= $selectedFlat == $f['id'] ? 'selected' : '' ?>><?= e($f['wing_name'] ?? '') ?>-<?= e($f['flat_number']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Owner Name *</label>
                <input type="text" name="owner_name" class="form-control" value="<?= e($owner['owner_name'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Mobile *</label>
                <input type="text" name="mobile" class="form-control" value="<?= e($owner['mobile'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= e($owner['email'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Aadhaar No</label>
                <input type="text" name="aadhaar_no" class="form-control" value="<?= e($owner['aadhaar_no'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">PAN No</label>
                <input type="text" name="pan_no" class="form-control" value="<?= e($owner['pan_no'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Family Members</label>
                <input type="number" name="family_members" class="form-control" value="<?= e($owner['family_members'] ?? 0) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Emergency Contact</label>
                <input type="text" name="emergency_contact" class="form-control" value="<?= e($owner['emergency_contact'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Occupation</label>
                <input type="text" name="occupation" class="form-control" value="<?= e($owner['occupation'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Purchase Date</label>
                <input type="date" name="purchase_date" class="form-control" value="<?= e($owner['purchase_date'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Photo</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
            </div>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?= $owner ? 'Update' : 'Add' ?> Owner</button>
    </div>
</form>
