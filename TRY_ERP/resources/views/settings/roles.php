<?php $title = 'Role Management'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-shield-lock me-2"></i>Roles</h4>
    <a href="/roles/create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Role</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Role Name</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Users</th>
                        <th>System</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($roles as $r): ?>
                    <tr>
                        <td><?= $r->id ?></td>
                        <td><strong><?= e($r->name) ?></strong></td>
                        <td><?= e($r->slug) ?></td>
                        <td><?= e($r->description ?: '-') ?></td>
                        <td><?= $r->user_count ?></td>
                        <td><?= \FormatHelper::yesno($r->is_system) ?></td>
                        <td>
                            <a href="/roles/edit/<?= $r->id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <?php if (!$r->is_system): ?>
                                <form method="POST" action="/roles/delete/<?= $r->id ?>" class="d-inline" onsubmit="return confirm('Delete this role?')">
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
