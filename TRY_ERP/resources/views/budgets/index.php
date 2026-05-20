<?php $title = 'Budgets'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-pie-chart me-2"></i>Budgets</h4>
    <a href="/budgets/create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Create Budget</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="budgetsTable">
                <thead class="table-light">
                    <tr>
                        <th>Budget Name</th>
                        <th>Fiscal Year</th>
                        <th class="text-end">Total Amount</th>
                        <th class="text-center">Lines</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($budgets)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No budgets created yet. <a href="/budgets/create">Create one</a></td></tr>
                    <?php else: ?>
                    <?php foreach ($budgets as $b): ?>
                    <tr>
                        <td class="fw-bold"><?= e($b->name) ?></td>
                        <td><?= e($b->fiscal_year_name) ?></td>
                        <td class="text-end fw-bold"><?= number_format($b->total_amount ?? 0, 2) ?></td>
                        <td class="text-center"><?= $b->line_count ?? 0 ?></td>
                        <td><?= $b->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?></td>
                        <td><?= e($b->created_by_name ?? '-') ?></td>
                        <td class="text-center">
                            <a href="/budgets/view/<?= $b->id ?>" class="btn btn-sm btn-outline-info" title="View"><i class="bi bi-eye"></i></a>
                            <form method="POST" action="/budgets/delete/<?= $b->id ?>" class="d-inline" onsubmit="return confirm('Delete this budget?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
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
