<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0"><?= $staff ? 'Edit' : 'Add' ?> Staff</h5>
    <a href="<?= url('staff') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="<?= $staff ? url('staff/update/' . $staff['id']) : url('staff/store') ?>">
    <div class="form-card">
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Staff Name *</label><input type="text" name="staff_name" class="form-control" value="<?= e($staff['staff_name'] ?? '') ?>" required></div>
            <div class="col-md-4"><label class="form-label">Staff Type</label>
                <select name="staff_type" class="form-control">
                    <?php foreach(['security','cleaning','electrician','plumber','gardener','admin','other'] as $t): ?>
                    <option value="<?= $t ?>" <?= ($staff['staff_type'] ?? '') == $t ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label">Mobile</label><input type="text" name="mobile" class="form-control" value="<?= e($staff['mobile'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e($staff['email'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">Aadhaar No</label><input type="text" name="aadhaar_no" class="form-control" value="<?= e($staff['aadhaar_no'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">Joining Date</label><input type="date" name="joining_date" class="form-control" value="<?= e($staff['joining_date'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">Basic Salary</label><div class="input-group"><span class="input-group-text">₹</span><input type="number" step="0.01" name="basic_salary" class="form-control" value="<?= e($staff['basic_salary'] ?? 0) ?>"></div></div>
            <div class="col-md-12"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2"><?= e($staff['address'] ?? '') ?></textarea></div>
        </div>
    </div>
    <div class="mt-3"><button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?= $staff ? 'Update' : 'Add' ?> Staff</button></div>
</form>
