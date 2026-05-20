<?php $title = 'Profit & Loss'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-graph-up-arrow me-2"></i>Profit & Loss Statement</h4>
    <div>
        <a href="/reports" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
        <button class="btn btn-outline-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print</button>
        <a href="/reports/export/profit-loss?format=csv&from_date=<?= e($fromDate) ?>&to_date=<?= e($toDate) ?>" class="btn btn-outline-success"><i class="bi bi-download me-1"></i>CSV</a>
        <a href="/reports/export/profit-loss?format=print&from_date=<?= e($fromDate) ?>&to_date=<?= e($toDate) ?>" class="btn btn-outline-danger" target="_blank"><i class="bi bi-file-pdf me-1"></i>PDF</a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label small">From Date</label>
                <input type="date" name="from_date" class="form-control" value="<?= e($fromDate) ?>">
            </div>
            <div class="col-auto">
                <label class="form-label small">To Date</label>
                <input type="date" name="to_date" class="form-control" value="<?= e($toDate) ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Generate</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h6 class="fw-bold mb-0 text-success"><i class="bi bi-arrow-up-circle me-2"></i>Income</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr><th>Account</th><th class="text-end">Amount</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($income as $i): ?>
                        <tr><td><?= e($i->account_name) ?></td><td class="text-end fw-bold"><?= format_amount($i->amount) ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-success fw-bold">
                        <tr><td>Total Income</td><td class="text-end"><?= format_amount($totalIncome) ?></td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h6 class="fw-bold mb-0 text-danger"><i class="bi bi-arrow-down-circle me-2"></i>Expenses</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr><th>Account</th><th class="text-end">Amount</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($expenses as $e): ?>
                        <tr><td><?= e($e->account_name) ?></td><td class="text-end fw-bold"><?= format_amount($e->amount) ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-danger fw-bold">
                        <tr><td>Total Expenses</td><td class="text-end"><?= format_amount($totalExpenses) ?></td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <h5 class="fw-bold <?= $netProfit >= 0 ? 'text-success' : 'text-danger' ?>">
                    Net <?= $netProfit >= 0 ? 'Profit' : 'Loss' ?>: <?= format_amount(abs($netProfit)) ?>
                </h5>
                <p class="text-muted small">For the period <?= format_date($fromDate) ?> to <?= format_date($toDate) ?></p>
            </div>
        </div>
    </div>
</div>
