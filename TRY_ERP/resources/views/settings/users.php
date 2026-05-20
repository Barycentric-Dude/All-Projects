<?php $title = 'User Management'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-people-fill me-2"></i>Users</h4>
    <a href="/users/create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New User</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 datatable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Roles</th>
                        <th>Last Login</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= $u->id ?></td>
                        <td><strong><?= e($u->username) ?></strong></td>
                        <td><?= e($u->first_name . ' ' . $u->last_name) ?></td>
                        <td><?= e($u->email) ?></td>
                        <td><?= e($u->phone ?: '-') ?></td>
                        <td><?= e($u->role_names ?: '-') ?></td>
                        <td><?= $u->last_login_at ? format_datetime($u->last_login_at) : 'Never' ?></td>
                        <td><?= \FormatHelper::status($u->is_active ? 'ACTIVE' : 'INACTIVE') ?></td>
                        <td>
                            <a href="/users/edit/<?= $u->id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <?php if ($u->id != 1): ?>
                                <form method="POST" action="/users/delete/<?= $u->id ?>" class="d-inline" onsubmit="return confirm('Delete user?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
