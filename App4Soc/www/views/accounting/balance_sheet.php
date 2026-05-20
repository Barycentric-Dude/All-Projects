<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Balance Sheet</h5>
    <button class="btn btn-secondary" onclick="printElement('bsTable')"><i class="bi bi-printer"></i> Print</button>
</div>

<div class="row g-3" id="bsTable">
    <div class="col-md-6">
        <div class="widget-card">
            <h6 class="text-primary">Assets</h6>
            <table class="table table-sm">
                <?php $totalAssets = 0; foreach ($assets as $a): $totalAssets += $a['balance']; ?>
                <tr><td><?= e($a['account_name']) ?></td><td class="text-end"><?= formatMoney($a['balance']) ?></td></tr>
                <?php endforeach; ?>
                <tr class="table-primary"><th>Total Assets</th><th class="text-end"><?= formatMoney($totalAssets) ?></th></tr>
            </table>
        </div>
    </div>
    <div class="col-md-6">
        <div class="widget-card">
            <h6 class="text-warning">Liabilities & Equity</h6>
            <table class="table table-sm">
                <?php $totalLiab = 0; foreach ($liabilities as $l): $totalLiab += $l['balance']; ?>
                <tr><td><?= e($l['account_name']) ?></td><td class="text-end"><?= formatMoney($l['balance']) ?></td></tr>
                <?php endforeach; ?>
                <tr class="table-warning"><th>Total Liabilities & Equity</th><th class="text-end"><?= formatMoney($totalLiab) ?></th></tr>
            </table>
        </div>
    </div>
</div>
