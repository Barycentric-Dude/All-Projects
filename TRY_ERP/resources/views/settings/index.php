<?php $title = 'Settings'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-gear me-2"></i>Settings</h4>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold"><i class="bi bi-building me-2"></i>Current Entity</div>
            <div class="card-body">
                <?php if ($entity): ?>
                <table class="table table-sm">
                    <tr><td>Company Name</td><td class="fw-bold"><?= e($entity->company_name) ?></td></tr>
                    <tr><td>Legal Name</td><td><?= e($entity->legal_name) ?></td></tr>
                    <tr><td>GST</td><td><?= e($entity->gst_number ?: '-') ?></td></tr>
                    <tr><td>PAN</td><td><?= e($entity->pan_number ?: '-') ?></td></tr>
                    <tr><td>Currency</td><td><?= e($entity->base_currency) ?></td></tr>
                    <tr><td>Financial Year</td><td><?= format_date($entity->financial_year_start) ?> to <?= format_date($entity->financial_year_end) ?></td></tr>
                </table>
                <a href="/entities/edit/<?= $entity->id ?>" class="btn btn-sm btn-outline-primary">Edit Entity</a>
                <?php else: ?>
                <p class="text-muted">No entity selected</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-people-fill text-primary fs-1"></i>
                <h6 class="mt-2 fw-bold">User Management</h6>
                <p class="small text-muted">Manage users and roles</p>
                <a href="/settings/users" class="btn btn-outline-primary btn-sm">Manage Users</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-shield-lock text-success fs-1"></i>
                <h6 class="mt-2 fw-bold">Roles & Permissions</h6>
                <p class="small text-muted">Define roles and access</p>
                <a href="/settings/roles" class="btn btn-outline-success btn-sm">Manage Roles</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-bank text-info fs-1"></i>
                <h6 class="mt-2 fw-bold">Bank Accounts</h6>
                <p class="small text-muted">Manage bank accounts</p>
                <a href="/banks" class="btn btn-outline-info btn-sm">Manage Banks</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-pie-chart text-warning fs-1"></i>
                <h6 class="mt-2 fw-bold">Budgets</h6>
                <p class="small text-muted">Annual budget planning</p>
                <a href="/budgets" class="btn btn-outline-warning btn-sm">Manage Budgets</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-layers text-secondary fs-1"></i>
                <h6 class="mt-2 fw-bold">Dimensions</h6>
                <p class="small text-muted">Multi-dimensional tracking</p>
                <a href="/dimensions" class="btn btn-outline-secondary btn-sm">Manage Dimensions</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-check2-circle text-success fs-1"></i>
                <h6 class="mt-2 fw-bold">Approval Workflows</h6>
                <p class="small text-muted">Define approval rules</p>
                <a href="/approvals/workflows" class="btn btn-outline-success btn-sm">Manage Workflows</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-arrow-repeat text-primary fs-1"></i>
                <h6 class="mt-2 fw-bold">Bank Recon</h6>
                <p class="small text-muted">Reconcile bank entries</p>
                <a href="/banks/reconciliation" class="btn btn-outline-primary btn-sm">Reconcile</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-sort-numeric-up text-danger fs-1"></i>
                <h6 class="mt-2 fw-bold">Number Sequences</h6>
                <p class="small text-muted">Define voucher numbering</p>
                <a href="/settings/number-sequences" class="btn btn-outline-danger btn-sm">Manage</a>
            </div>
        </div>
    </div>
</div>
