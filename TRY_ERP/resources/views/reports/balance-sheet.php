<?php $title = 'Balance Sheet'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-pie-chart me-2"></i>Balance Sheet</h4>
    <div>
        <a href="/reports" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
        <button class="btn btn-outline-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print</button>
        <a href="/reports/export/balance-sheet?format=csv&as_on_date=<?= e($asOnDate) ?>" class="btn btn-outline-success"><i class="bi bi-download me-1"></i>CSV</a>
        <a href="/reports/export/balance-sheet?format=print&as_on_date=<?= e($asOnDate) ?>" class="btn btn-outline-danger" target="_blank"><i class="bi bi-file-pdf me-1"></i>PDF</a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label small">As On Date</label>
                <input type="date" name="as_on_date" class="form-control" value="<?= e($asOnDate) ?>">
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
                <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-building me-2"></i>Assets</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr><th>Account</th><th class="text-end">Amount</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($assets as $a): ?>
                        <tr><td><?= e($a->account_name) ?></td><td class="text-end fw-bold"><?= format_amount($a->balance) ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-primary fw-bold">
                        <tr><td>Total Assets</td><td class="text-end"><?= format_amount($totalAssets) ?></td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h6 class="fw-bold mb-0 text-warning"><i class="bi bi-credit-card me-2"></i>Liabilities & Equity</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr><th>Account</th><th class="text-end">Amount</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($liabilities as $l): ?>
                        <tr><td><?= e($l->account_name) ?></td><td class="text-end fw-bold"><?= format_amount($l->balance) ?></td></tr>
                        <?php endforeach; ?>
                        <?php foreach ($equity as $e): ?>
                        <tr><td><?= e($e->account_name) ?></td><td class="text-end fw-bold"><?= format_amount($e->balance) ?></td></tr>
                        <?php endforeach; ?>
                        <tr class="fw-bold">
                            <td>Net Profit/Loss</td>
                            <td class="text-end <?= $netProfit >= 0 ? 'text-success' : 'text-danger' ?>"><?= format_amount($netProfit) ?></td>
                        </tr>
                    </tbody>
                    <tfoot class="table-warning fw-bold">
                        <tr><td>Total Liabilities & Equity</td><td class="text-end"><?= format_amount($totalLiabilities + $totalEquity) ?></td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="mt-3">
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body text-center">
                    <small class="text-muted">Total Assets: <?= format_amount($totalAssets) ?></small>
                    <span class="mx-2">|</span>
                    <small class="text-muted">Total Liabilities & Equity: <?= format_amount($totalLiabilities + $totalEquity) ?></small>
                </div>
            </div>
        </div>
    </div>
</div>
