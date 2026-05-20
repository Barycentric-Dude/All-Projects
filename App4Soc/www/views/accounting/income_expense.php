<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Income & Expense Statement</h5>
    <form class="d-flex gap-2 align-items-end" method="GET">
        <div><label class="form-label small">From</label><input type="date" name="from" class="form-control form-control-sm" value="<?= $fromDate ?>"></div>
        <div><label class="form-label small">To</label><input type="date" name="to" class="form-control form-control-sm" value="<?= $toDate ?>"></div>
        <button type="submit" class="btn btn-sm btn-primary">Refresh</button>
    </form>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="widget-card">
            <h6 class="text-success">Income</h6>
            <table class="table table-sm">
                <?php $totalIncome = 0; foreach ($income as $i): $totalIncome += $i['amount']; ?>
                <tr><td><?= e($i['account_name']) ?></td><td class="text-end"><?= formatMoney($i['amount']) ?></td></tr>
                <?php endforeach; ?>
                <tr class="table-success"><th>Total Income</th><th class="text-end"><?= formatMoney($totalIncome) ?></th></tr>
            </table>
        </div>
    </div>
    <div class="col-md-6">
        <div class="widget-card">
            <h6 class="text-danger">Expenses</h6>
            <table class="table table-sm">
                <?php $totalExpense = 0; foreach ($expense as $e): $totalExpense += $e['amount']; ?>
                <tr><td><?= e($e['account_name']) ?></td><td class="text-end"><?= formatMoney($e['amount']) ?></td></tr>
                <?php endforeach; ?>
                <tr class="table-danger"><th>Total Expenses</th><th class="text-end"><?= formatMoney($totalExpense) ?></th></tr>
            </table>
        </div>
    </div>
</div>
<div class="widget-card mt-3">
    <h5>Net <?= ($totalIncome - $totalExpense) >= 0 ? 'Surplus' : 'Deficit' ?>: <span class="text-<?= ($totalIncome - $totalExpense) >= 0 ? 'success' : 'danger' ?>"><?= formatMoney(abs($totalIncome - $totalExpense)) ?></span></h5>
</div>
