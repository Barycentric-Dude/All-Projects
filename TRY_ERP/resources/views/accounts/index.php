<?php $title = 'Chart of Accounts'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-book me-2"></i>Chart of Accounts</h4>
    <div>
        <a href="/accounts/tree" class="btn btn-outline-primary me-2"><i class="bi bi-diagram-2 me-1"></i>Tree View</a>
        <a href="/accounts/create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Account</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 datatable">
                <thead class="table-light">
                    <tr>
                        <th>Code</th>
                        <th>Account Name</th>
                        <th>Type</th>
                        <th>Parent</th>
                        <th>Posting</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($accounts as $a): ?>
                    <tr>
                        <td><strong><?= e($a->account_code) ?></strong></td>
                        <td><?= e($a->account_name) ?></td>
                        <td><span class="badge bg-<?= $a->account_type_code === 'ASSET' ? 'primary' : ($a->account_type_code === 'LIAB' ? 'warning' : ($a->account_type_code === 'EQUITY' ? 'info' : ($a->account_type_code === 'INCOME' ? 'success' : 'danger'))) ?>"><?= e($a->account_type_name) ?></span></td>
                        <td><?= e($a->parent_name ?? '-') ?></td>
                        <td><?= \FormatHelper::yesno($a->is_posting) ?></td>
                        <td><?= \FormatHelper::yesno($a->is_active) ?></td>
                        <td>
                            <a href="/accounts/edit/<?= $a->id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <?php if ($a->is_posting): ?>
                                <form method="POST" action="/accounts/delete/<?= $a->id ?>" class="d-inline" onsubmit="return confirm('Delete this account?')">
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
