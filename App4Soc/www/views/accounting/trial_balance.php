<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Trial Balance</h5>
    <button class="btn btn-secondary" onclick="printElement('trialTable')"><i class="bi bi-printer"></i> Print</button>
</div>

<div class="widget-card" id="trialTable">
    <h6 class="text-center mb-4">Trial Balance as on <?= date('d-m-Y') ?></h6>
    <table class="table table-sm table-bordered">
        <thead class="table-dark">
            <tr><th>Account</th><th>Group</th><th class="text-end">Debit (₹)</th><th class="text-end">Credit (₹)</th></tr>
        </thead>
        <tbody>
            <?php $totalDr = 0; $totalCr = 0; ?>
            <?php foreach ($data as $d): ?>
            <?php 
                $drBal = $d['dr_total'] + ($d['balance_type'] == 'dr' ? $d['opening_balance'] : 0);
                $crBal = $d['cr_total'] + ($d['balance_type'] == 'cr' ? $d['opening_balance'] : 0);
                $netDr = max(0, $drBal - $crBal);
                $netCr = max(0, $crBal - $drBal);
                $totalDr += $netDr; $totalCr += $netCr;
            ?>
            <tr>
                <td><?= e($d['account_name']) ?></td>
                <td><small class="text-muted"><?= e($d['group_name'] ?? '-') ?></small></td>
                <td class="text-end"><?= $netDr > 0 ? number_format($netDr, 2) : '-' ?></td>
                <td class="text-end"><?= $netCr > 0 ? number_format($netCr, 2) : '-' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot class="table-info">
            <tr>
                <th colspan="2">Total</th>
                <th class="text-end"><?= number_format($totalDr, 2) ?></th>
                <th class="text-end"><?= number_format($totalCr, 2) ?></th>
            </tr>
        </tfoot>
    </table>
</div>
