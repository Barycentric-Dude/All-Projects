<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0"><?= $flat ? 'Edit' : 'Create' ?> Flat</h5>
    <a href="<?= url('flats') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="<?= $flat ? url('flats/update/' . $flat['id']) : url('flats/store') ?>" class="needs-validation" novalidate>
    <div class="form-card">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Flat Number *</label>
                <input type="text" name="flat_number" class="form-control" value="<?= e($flat['flat_number'] ?? '') ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Wing/Tower</label>
                <select name="wing_id" class="form-control select2">
                    <option value="">Select Wing</option>
                    <?php foreach ($wings as $w): ?>
                    <option value="<?= $w['id'] ?>" <?= ($flat['wing_id'] ?? '') == $w['id'] ? 'selected' : '' ?>><?= e($w['wing_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Floor No</label>
                <input type="number" name="floor_number" class="form-control" value="<?= e($flat['floor_number'] ?? 0) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Flat Type</label>
                <select name="flat_type_id" class="form-control">
                    <option value="">Select Type</option>
                    <?php foreach ($flatTypes as $t): ?>
                    <option value="<?= $t['id'] ?>" <?= ($flat['flat_type_id'] ?? '') == $t['id'] ? 'selected' : '' ?>><?= e($t['type_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Built-up Area (sq.ft)</label>
                <input type="number" step="0.01" name="built_up_area" class="form-control" value="<?= e($flat['built_up_area'] ?? 0) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Carpet Area (sq.ft)</label>
                <input type="number" step="0.01" name="carpet_area" class="form-control" value="<?= e($flat['carpet_area'] ?? 0) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Super Built-up Area (sq.ft)</label>
                <input type="number" step="0.01" name="super_built_up_area" class="form-control" value="<?= e($flat['super_built_up_area'] ?? 0) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Parking Slots</label>
                <input type="number" name="parking_slots" class="form-control" value="<?= e($flat['parking_slots'] ?? 0) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Water Meter No</label>
                <input type="text" name="water_meter_no" class="form-control" value="<?= e($flat['water_meter_no'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Electric Meter No</label>
                <input type="text" name="electric_meter_no" class="form-control" value="<?= e($flat['electric_meter_no'] ?? '') ?>">
            </div>
            <?php if ($flat): ?>
            <div class="col-md-3">
                <label class="form-label">Occupancy Status</label>
                <select name="occupancy_status" class="form-control">
                    <option value="vacant" <?= $flat['occupancy_status'] == 'vacant' ? 'selected' : '' ?>>Vacant</option>
                    <option value="owner" <?= $flat['occupancy_status'] == 'owner' ? 'selected' : '' ?>>Owner</option>
                    <option value="tenant" <?= $flat['occupancy_status'] == 'tenant' ? 'selected' : '' ?>>Tenant</option>
                </select>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?= $flat ? 'Update' : 'Create' ?> Flat</button>
    </div>
</form>
