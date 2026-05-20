<?php $title = 'Trial Balance'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-list-check me-2"></i>Trial Balance</h4>
    <div>
        <a href="/reports" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
        <button class="btn btn-outline-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print</button>
        <a href="/reports/export/trial-balance?format=csv&as_on_date=<?= e($asOnDate) ?>" class="btn btn-outline-success"><i class="bi bi-download me-1"></i>CSV</a>
        <a href="/reports/export/trial-balance?format=print&as_on_date=<?= e($asOnDate) ?>" class="btn btn-outline-danger" target="_blank"><i class="bi bi-file-pdf me-1"></i>PDF</a>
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

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <div class="text-center">
            <h5 class="fw-bold mb-0"><?= e($currentEntity->company_name ?? '') ?></h5>
            <p class="text-muted small mb-0">Trial Balance as on <?= format_date($asOnDate) ?></p>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Code</th>
                        <th>Account Name</th>
                        <th class="text-end">Debit (<?= $currentEntity->base_currency ?? 'INR' ?>)</th>
                        <th class="text-end">Credit (<?= $currentEntity->base_currency ?? 'INR' ?>)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($accounts)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">No entries found</td></tr>
                    <?php else: ?>
                        <?php foreach ($accounts as $a): ?>
                        <tr>
                            <td><?= e($a->account_code) ?></td>
                            <td>
                                <?= e($a->account_name) ?>
                                <small class="text-muted ms-2">(<?= e($a->account_type_name) ?>)</small>
                            </td>
                            <td class="text-end"><?= $a->balance >= 0 ? format_amount($a->balance) : '-' ?></td>
                            <td class="text-end"><?= $a->balance < 0 ? format_amount(abs($a->balance)) : '-' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="2" class="text-end">Total</td>
                        <td class="text-end"><?= format_amount($totalDebit) ?></td>
                        <td class="text-end"><?= format_amount($totalCredit) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
