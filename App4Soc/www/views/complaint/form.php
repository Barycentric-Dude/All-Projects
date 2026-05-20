<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Raise a Complaint</h5>
    <a href="<?= url('complaints') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="<?= url('complaints/store') ?>">
    <div class="form-card">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Subject *</label>
                <input type="text" name="subject" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-control">
                    <option value="">Select</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= e($cat['category_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Priority</label>
                <select name="priority" class="form-control">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                    <option value="urgent">Urgent</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Flat</label>
                <select name="flat_id" class="form-control select2">
                    <option value="">Select Flat</option>
                    <?php foreach ($flats as $f): ?>
                    <option value="<?= $f['id'] ?>"><?= e($f['wing_name'] ?? '') ?>-<?= e($f['flat_number']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label">Description *</label>
                <textarea name="description" class="form-control" rows="4" required></textarea>
            </div>
        </div>
    </div>
    <div class="mt-3"><button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Submit Complaint</button></div>
</form>
