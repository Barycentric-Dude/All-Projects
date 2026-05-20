<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Flat Ledger</h5>
    <form class="d-flex gap-2" method="GET"><select name="flat_id" class="form-control form-control-sm" onchange="this.form.submit()"><option value="">Select Flat</option><?php foreach($flats as $f): ?><option value="<?=$f['id']?>" <?=$flatId==$f['id']?'selected':''?>><?=e($f['wing_name']??'')?>-<?=e($f['flat_number'])?></option><?php endforeach; ?></select></form>
</div>
<?php if ($ledger): ?>
<div class="widget-card">
    <table class="table table-sm">
        <thead><tr><th>Month</th><th>Bill No</th><th>Charges</th><th>Paid</th><th>Balance</th><th>Status</th></tr></thead>
        <tbody>
            <?php foreach ($ledger as $l): ?>
            <tr>
                <td><?= formatDate($l['bill_month'], 'M Y') ?></td>
                <td><?= e($l['bill_no']) ?></td>
                <td><?= formatMoney($l['total_payable']) ?></td>
                <td><?= formatMoney($l['total_paid']) ?></td>
                <td><strong><?= formatMoney($l['closing_balance']) ?></strong></td>
                <td><?= statusBadge($l['status']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php elseif ($flatId): ?>
<p class="text-muted">No bills found for this flat</p>
<?php else: ?>
<p class="text-muted">Select a flat to view ledger</p>
<?php endif; ?>
