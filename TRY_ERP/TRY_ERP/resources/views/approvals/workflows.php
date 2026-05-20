<?php $title = 'Approval Workflows'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-diagram-3 me-2"></i>Approval Workflows</h4>
    <a href="/approvals/workflows/create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Workflow</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Module</th>
                        <th>Min Amount</th>
                        <th>Max Amount</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($workflows)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No workflows defined.</td></tr>
                    <?php else: ?>
                    <?php foreach ($workflows as $w): ?>
                    <tr>
                        <td class="fw-bold"><?= e($w->name) ?></td>
                        <td><span class="badge bg-primary"><?= e($w->module) ?></span></td>
                        <td><?= number_format($w->min_amount, 2) ?></td>
                        <td><?= number_format($w->max_amount, 2) ?></td>
                        <td><?= $w->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?></td>
                        <td class="text-center">
                            <a href="/approvals/workflows/edit/<?= $w->id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="/approvals/workflows/delete/<?= $w->id ?>" class="d-inline" onsubmit="return confirm('Delete this workflow?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
