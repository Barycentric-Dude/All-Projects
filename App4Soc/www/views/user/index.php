<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Users</h5>
    <a href="<?= url('users/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New User</a>
</div>

<div class="table-container">
    <table class="table table-hover datatable">
        <thead><tr><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Society</th><th>Status</th><th>Last Login</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><strong><?= e($u['full_name']) ?></strong></td>
                <td><?= e($u['username']) ?></td>
                <td><?= e($u['email'] ?: '-') ?></td>
                <td><span class="badge bg-info"><?= e($u['role_name']) ?></span></td>
                <td><?= e($u['society_name'] ?: 'All') ?></td>
                <td><?= statusBadge($u['is_active'] ? 'active' : 'inactive') ?></td>
                <td><?= $u['last_login'] ? formatDateTime($u['last_login']) : '-') ?></td>
                <td>
                    <a href="<?= url('users/edit/' . $u['id']) ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                    <a href="<?= url('users/delete/' . $u['id']) ?>" class="btn btn-sm btn-danger btn-delete"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
