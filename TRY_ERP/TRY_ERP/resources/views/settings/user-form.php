<?php $title = $user ? 'Edit User' : 'New User'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-person-plus me-2"></i><?= $title ?></h4>
    <a href="/settings/users" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="<?= $user ? '/users/update/' . $user->id : '/users' ?>">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control" value="<?= e($user->username ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="<?= e($user->email ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control" value="<?= e($user->first_name ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-control" value="<?= e($user->last_name ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password <?= $user ? '<small class="text-muted">(leave blank to keep)</small>' : '<span class="text-danger">*</span>' ?></label>
                            <input type="password" name="password" class="form-control" <?= $user ? '' : 'required' ?>>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="<?= e($user->phone ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Active?</label>
                            <select name="is_active" class="form-select">
                                <option value="1" <?= ($user->is_active ?? 1) == 1 ? 'selected' : '' ?>>Active</option>
                                <option value="0" <?= ($user->is_active ?? '') === '0' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-shield-lock me-2"></i>Assign Roles</h6>
                    <div class="row">
                        <?php foreach ($roles as $r): ?>
                        <div class="col-md-4 mb-2">
                            <div class="form-check">
                                <input type="checkbox" name="roles[]" value="<?= $r->id ?>" class="form-check-input"
                                    id="role_<?= $r->id ?>"
                                    <?= isset($userRoleIds) && in_array($r->id, $userRoleIds) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="role_<?= $r->id ?>"><?= e($r->name) ?></label>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary"><?= $user ? 'Update User' : 'Create User' ?></button>
                        <a href="/settings/users" class="btn btn-outline-secondary ms-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
