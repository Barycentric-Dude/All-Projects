<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold"><?= isset($structure) ? 'Edit' : 'Add' ?> Fee Structure</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= isset($structure) ? baseUrl('fees/structure-edit/' . $structure->id) : baseUrl('fees/structure-create') ?>" class="row g-3">
            <?= $csrf_field ?>

            <div class="col-md-4">
                <label class="form-label">Academic Year <span class="text-danger">*</span></label>
                <select name="academic_year_id" class="form-select form-select-sm" required>
                    <option value="">Select Academic Year</option>
                    <?php foreach ($academicYears as $year): ?>
                        <option value="<?= $year->id ?>" <?= (isset($structure) && $structure->academic_year_id == $year->id) ? 'selected' : '' ?>>
                            <?= $year->name ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Class <span class="text-danger">*</span></label>
                <select name="class_id" class="form-select form-select-sm" required>
                    <option value="">Select Class</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?= $class->id ?>" <?= (isset($structure) && $structure->class_id == $class->id) ? 'selected' : '' ?>>
                            <?= $class->name ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Fee Category <span class="text-danger">*</span></label>
                <select name="fee_category_id" class="form-select form-select-sm" required>
                    <option value="">Select Category</option>
                    <?php if (isset($categories)): ?>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat->id ?>" <?= (isset($structure) && $structure->fee_category_id == $cat->id) ? 'selected' : '' ?>>
                                <?= $cat->name ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Amount <span class="text-danger">*</span></label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><?= defined('CURRENCY_SYMBOL') ? CURRENCY_SYMBOL : '$' ?></span>
                    <input type="number" name="amount" class="form-control" step="0.01" min="1" required
                           value="<?= isset($structure) ? $structure->amount : old('amount') ?>">
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label">Due Date <span class="text-danger">*</span></label>
                <input type="date" name="due_date" class="form-control form-control-sm" required
                       value="<?= isset($structure) ? $structure->due_date : old('due_date') ?>">
            </div>

            <div class="col-md-4 d-flex align-items-end">
                <div class="form-check">
                    <input type="checkbox" name="is_installment" class="form-check-input" value="1" id="isInstallment"
                           <?= (isset($structure) && $structure->is_installment) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="isInstallment">Allow Installments</label>
                </div>
            </div>

            <div class="col-md-4" id="installmentCountWrap" style="display: <?= (isset($structure) && $structure->is_installment) ? 'block' : 'none' ?>">
                <label class="form-label">Number of Installments</label>
                <input type="number" name="installment_count" class="form-control form-control-sm" min="2" max="12"
                       value="<?= isset($structure) ? $structure->installment_count : old('installment_count', 2) ?>">
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control form-control-sm" rows="3"><?= isset($structure) ? $structure->description : old('description') ?></textarea>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= isset($structure) ? 'Update' : 'Save' ?> Fee Structure
                </button>
                <a href="<?= baseUrl('fees/structure') ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function () {
    $('#isInstallment').change(function () {
        $('#installmentCountWrap').toggle(this.checked);
    });
});
</script>
