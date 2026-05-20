<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Class Form' ?></h5>
    <a href="<?= baseUrl('academics/classes') ?>" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Back to Classes
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= baseUrl(isset($class) ? 'academics/class-edit/' . $class->id : 'academics/class-create') ?>">
            <?= $csrf_field ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Class Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required
                           value="<?= htmlspecialchars($data['name'] ?? $class->name ?? '') ?>"
                           placeholder="e.g. Class 10">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Section</label>
                    <input type="text" name="section" class="form-control"
                           value="<?= htmlspecialchars($data['section'] ?? $class->section ?? '') ?>"
                           placeholder="e.g. A">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Code <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control" required
                           value="<?= htmlspecialchars($data['code'] ?? $class->code ?? '') ?>"
                           placeholder="e.g. CLS-10">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat->id ?>" <?= (($data['category_id'] ?? $class->category_id ?? '') == $cat->id) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-8">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2"
                              placeholder="Optional description"><?= htmlspecialchars($data['description'] ?? $class->description ?? '') ?></textarea>
                </div>

                <div class="col-md-4">
                    <div class="form-check mt-4">
                        <input type="checkbox" name="is_active" class="form-check-input" id="isActive" value="1"
                            <?= (isset($data['is_active']) ? $data['is_active'] : ($class->is_active ?? 1)) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isActive">Active</label>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= isset($class) ? 'Update' : 'Create' ?> Class
                </button>
                <a href="<?= baseUrl('academics/classes') ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
