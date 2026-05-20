<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Users</h4>
            <p class="text-muted mb-0">Manage system users</p>
        </div>
        <a href="<?= BASE_URL ?>admin/users/create" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Add User
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar" style="background: #4361ee; color: #fff;">
                                        <?= strtoupper(substr($user['username'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <span class="fw-medium d-block"><?= htmlspecialchars($user['first_name'] ?: $user['username']) ?> <?= htmlspecialchars($user['last_name'] ?? '') ?></span>
                                        <small class="text-muted">@<?= htmlspecialchars($user['username']) ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted"><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <span class="badge bg-<?= $user['role_slug'] === 'super-admin' ? 'danger' : ($user['role_slug'] === 'admin' ? 'primary' : 'secondary') ?> bg-opacity-10 text-<?= $user['role_slug'] === 'super-admin' ? 'danger' : ($user['role_slug'] === 'admin' ? 'primary' : 'secondary') ?>">
                                    <?= htmlspecialchars($user['role_name'] ?? 'N/A') ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?= $user['status'] ? 'success' : 'secondary' ?> bg-opacity-10 text-<?= $user['status'] ? 'success' : 'secondary' ?>">
                                    <?= $user['status'] ? 'Active' : 'Inactive' ?>
                                </span>
                            </td>
                            <td class="text-muted small"><?= $user['last_login'] ? date('M d, Y H:i', strtotime($user['last_login'])) : 'Never' ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="<?= BASE_URL ?>admin/users/edit/<?= $user['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php if ($user['id'] !== Session::get('user_id')): ?>
                                    <form method="post" action="<?= BASE_URL ?>admin/users/delete/<?= $user['id'] ?>" class="d-inline" onsubmit="return confirm('Delete this user?')">
                                        <?= Security::csrfField() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($users)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">No users found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
