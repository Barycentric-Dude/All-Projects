<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0"><?= $user ? 'Edit' : 'Create' ?> User</h5>
    <a href="<?= url('users') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="<?= $user ? url('users/update/' . $user['id']) : url('users/store') ?>">
    <div class="form-card">
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Full Name *</label><input type="text" name="full_name" class="form-control" value="<?= e($user['full_name'] ?? '') ?>" required></div>
            <div class="col-md-4"><label class="form-label">Username *</label><input type="text" name="username" class="form-control" value="<?= e($user['username'] ?? '') ?>" <?= $user ? 'readonly' : '' ?> required></div>
            <div class="col-md-4"><label class="form-label">Password <?= $user ? '(leave empty to keep)' : '*' ?></label><input type="password" name="password" class="form-control" <?= $user ? '' : 'required' ?>></div>
            <div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e($user['email'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">Mobile</label><input type="text" name="mobile" class="form-control" value="<?= e($user['mobile'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">Role *</label>
                <select name="role_id" class="form-control" required>
                    <?php foreach ($roles as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= ($user['role_id'] ?? '') == $r['id'] ? 'selected' : '' ?>><?= e($r['role_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label">Society</label>
                <select name="society_id" class="form-control">
                    <option value="">All (Super Admin)</option>
                    <?php foreach ($societies as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= ($user['society_id'] ?? '') == $s['id'] ? 'selected' : '' ?>><?= e($s['society_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-control">
                    <option value="1" <?= ($user['is_active'] ?? 1) == 1 ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= ($user['is_active'] ?? '') === '0' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
        </div>
    </div>
    <div class="mt-3"><button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?= $user ? 'Update' : 'Create' ?> User</button></div>
</form>
