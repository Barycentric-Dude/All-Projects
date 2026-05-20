<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Reports</h5>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card card bg-primary text-white p-3"><small>Collection Rate</small><h3 class="mb-0"><?= $collection_summary['total'] > 0 ? round(($collection_summary['collected'] / $collection_summary['total']) * 100, 1) : 0 ?>%</h3></div></div>
    <div class="col-md-3"><div class="stat-card card bg-success text-white p-3"><small>Collected</small><h3 class="mb-0"><?= formatMoney($collection_summary['collected']) ?></h3></div></div>
    <div class="col-md-3"><div class="stat-card card bg-warning text-white p-3"><small>Outstanding</small><h3 class="mb-0"><?= formatMoney($collection_summary['outstanding']) ?></h3></div></div>
    <div class="col-md-3"><div class="stat-card card bg-info text-white p-3"><small>Total Expenses</small><h3 class="mb-0"><?= formatMoney($total_expense) ?></h3></div></div>
</div>

<div class="row g-3">
    <div class="col-md-4"><a href="<?= url('reports/flat-ledger') ?>" class="text-decoration-none">
        <div class="widget-card text-center py-4"><i class="bi bi-receipt display-6 text-primary"></i><h6 class="mt-2">Flat Ledger</h6><small class="text-muted">View flat-wise ledger</small></div></a></div>
    <div class="col-md-4"><a href="<?= url('reports/owner-dues') ?>" class="text-decoration-none">
        <div class="widget-card text-center py-4"><i class="bi bi-cash-stack display-6 text-warning"></i><h6 class="mt-2">Owner Dues</h6><small class="text-muted">Outstanding dues report</small></div></a></div>
    <div class="col-md-4"><a href="<?= url('reports/monthly-collection') ?>" class="text-decoration-none">
        <div class="widget-card text-center py-4"><i class="bi bi-graph-up display-6 text-success"></i><h6 class="mt-2">Monthly Collection</h6><small class="text-muted">Collection summary</small></div></a></div>
    <div class="col-md-4"><a href="<?= url('reports/expense-report') ?>" class="text-decoration-none">
        <div class="widget-card text-center py-4"><i class="bi bi-cash display-6 text-danger"></i><h6 class="mt-2">Expense Report</h6><small class="text-muted">Expense analysis</small></div></a></div>
    <div class="col-md-4"><a href="<?= url('reports/audit-report') ?>" class="text-decoration-none">
        <div class="widget-card text-center py-4"><i class="bi bi-journal-text display-6 text-info"></i><h6 class="mt-2">Audit Log</h6><small class="text-muted">Activity tracking</small></div></a></div>
    <div class="col-md-4"><!-- Exports -->
        <div class="widget-card text-center py-4">
            <i class="bi bi-download display-6 text-secondary"></i>
            <h6 class="mt-2">Export Data</h6>
            <div class="d-flex gap-2 justify-content-center mt-2 flex-wrap">
                <a href="<?= url('reports/export/owners') ?>" class="btn btn-sm btn-outline-primary">Owners</a>
                <a href="<?= url('reports/export/bills') ?>" class="btn btn-sm btn-outline-success">Bills</a>
                <a href="<?= url('reports/export/receipts') ?>" class="btn btn-sm btn-outline-info">Receipts</a>
                <a href="<?= url('reports/export/expenses') ?>" class="btn btn-sm btn-outline-danger">Expenses</a>
            </div>
        </div>
    </div>
</div>
