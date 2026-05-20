<?php $title = $role ? 'Edit Role' : 'New Role'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-shield-plus me-2"></i><?= $title ?></h4>
    <a href="/settings/roles" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= $role ? '/roles/update/' . $role->id : '/roles' ?>">
            <?= csrf_field() ?>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Role Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?= e($role->name ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Slug <span class="text-danger">*</span></label>
                    <input type="text" name="slug" class="form-control" value="<?= e($role->slug ?? '') ?>" <?= $role ? 'readonly' : '' ?> required>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2"><?= e($role->description ?? '') ?></textarea>
                </div>
            </div>

            <h6 class="fw-bold mb-3"><i class="bi bi-check2-square me-2"></i>Permissions</h6>
            <div class="row g-3">
                <?php foreach ($permissions as $module => $moduleData): ?>
                <div class="col-md-6">
                    <div class="card border">
                        <div class="card-header bg-light py-2">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input module-check" data-module="<?= $module ?>" id="module_<?= $module ?>">
                                <label class="form-check-label fw-bold" for="module_<?= $module ?>"><?= e($moduleData['label']) ?></label>
                            </div>
                        </div>
                        <div class="card-body py-2">
                            <?php foreach ($moduleData['permissions'] as $slug => $permName): ?>
                            <div class="form-check form-check-inline">
                                <input type="checkbox" name="permissions[]" value="<?= e($slug) ?>"
                                    class="form-check-input perm-check" data-module="<?= $module ?>"
                                    id="perm_<?= str_replace('.', '_', $slug) ?>"
                                    <?= in_array($slug, $rolePermissions) ? 'checked' : '' ?>>
                                <label class="form-check-label small" for="perm_<?= str_replace('.', '_', $slug) ?>"><?= e($permName) ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><?= $role ? 'Update Role' : 'Create Role' ?></button>
                <a href="/settings/roles" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.module-check').forEach(cb => {
    cb.addEventListener('change', function() {
        const checks = document.querySelectorAll('.perm-check[data-module="' + this.dataset.module + '"]');
        checks.forEach(c => c.checked = this.checked);
    });
});

document.querySelectorAll('.perm-check').forEach(cb => {
    cb.addEventListener('change', function() {
        const module = this.dataset.module;
        const all = document.querySelectorAll('.perm-check[data-module="' + module + '"]');
        const checked = document.querySelectorAll('.perm-check[data-module="' + module + '"]:checked');
        document.getElementById('module_' + module).checked = all.length === checked.length;
    });
});
</script>
