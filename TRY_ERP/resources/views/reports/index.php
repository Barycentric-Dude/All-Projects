<?php $title = 'Reports'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-graph-up me-2"></i>Financial Reports</h4>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center p-4">
                <i class="bi bi-list-check text-primary" style="font-size: 3rem;"></i>
                <h5 class="mt-3 fw-bold">Trial Balance</h5>
                <p class="text-muted small">View trial balance with all account balances</p>
                <a href="/reports/trial-balance" class="btn btn-outline-primary">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center p-4">
                <i class="bi bi-graph-up-arrow text-success" style="font-size: 3rem;"></i>
                <h5 class="mt-3 fw-bold">Profit & Loss</h5>
                <p class="text-muted small">Income and expense statement for a period</p>
                <a href="/reports/profit-loss" class="btn btn-outline-success">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center p-4">
                <i class="bi bi-pie-chart text-info" style="font-size: 3rem;"></i>
                <h5 class="mt-3 fw-bold">Balance Sheet</h5>
                <p class="text-muted small">Assets, liabilities and equity position</p>
                <a href="/reports/balance-sheet" class="btn btn-outline-info">View Report</a>
            </div>
        </div>
    </div>
</div>
