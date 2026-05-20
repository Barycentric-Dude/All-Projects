<?php $title = 'Accounts Tree'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-diagram-2 me-2"></i>Chart of Accounts - Tree View</h4>
    <div>
        <a href="/accounts" class="btn btn-outline-primary me-2"><i class="bi bi-list me-1"></i>List View</a>
        <a href="/accounts/create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Account</a>
    </div>
</div>

<div class="row">
    <?php
    $grouped = [];
    foreach ($accounts as $a) {
        $grouped[$a->account_type_name][] = $a;
    }
    ?>
    <?php foreach ($grouped as $type => $accts): ?>
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 fw-bold">
                <?= e($type) ?>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php foreach ($accts as $a): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= e($a->account_code) ?></strong> - <?= e($a->account_name) ?>
                            <?php if (!$a->is_posting): ?>
                                <span class="badge bg-secondary ms-1">Group</span>
                            <?php endif; ?>
                        </div>
                        <span class="fw-bold <?= $a->current_balance >= 0 ? 'text-success' : 'text-danger' ?>">
                            <?= format_amount($a->current_balance) ?>
                        </span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
