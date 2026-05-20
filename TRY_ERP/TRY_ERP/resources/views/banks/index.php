<?php $title = 'Bank Accounts'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-bank me-2"></i>Bank Accounts</h4>
    <div>
        <a href="/banks/reconciliation" class="btn btn-outline-warning me-2"><i class="bi bi-arrow-repeat me-1"></i>Reconciliation <?= $unmatched > 0 ? '<span class="badge bg-danger">' . $unmatched . '</span>' : '' ?></a>
        <a href="/banks/create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Bank</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="banksTable">
                <thead class="table-light">
                    <tr>
                        <th>Bank Name</th>
                        <th>Branch</th>
                        <th>Account No.</th>
                        <th>Type</th>
                        <th>IFSC</th>
                        <th>Ledger</th>
                        <th class="text-end">Balance</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($banks)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No bank accounts found. <a href="/banks/create">Add one</a></td></tr>
                    <?php else: ?>
                    <?php foreach ($banks as $b): ?>
                    <tr>
                        <td class="fw-bold"><?= e($b->bank_name) ?></td>
                        <td><?= e($b->branch_name ?: '-') ?></td>
                        <td><?= e($b->account_number) ?></td>
                        <td><span class="badge bg-info"><?= e($b->account_type) ?></span></td>
                        <td><?= e($b->ifsc_code ?: '-') ?></td>
                        <td><small><?= e($b->account_code ?? '') ?> <?= e($b->account_name ?? '') ?></small></td>
                        <td class="text-end fw-bold <?= $b->current_balance < 0 ? 'text-danger' : 'text-success' ?>"><?= number_format($b->current_balance, 2) ?></td>
                        <td><?= $b->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?></td>
                        <td class="text-center">
                            <a href="/banks/edit/<?= $b->id ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="/banks/delete/<?= $b->id ?>" class="d-inline" onsubmit="return confirm('Delete this bank account?')">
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
