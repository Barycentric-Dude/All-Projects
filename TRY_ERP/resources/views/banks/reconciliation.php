<?php $title = 'Bank Reconciliation'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-arrow-repeat me-2"></i>Bank Reconciliation</h4>
    <a href="/banks" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back to Banks</a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/banks/reconciliation" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Select Bank Account</label>
                <select name="bank_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Select Bank --</option>
                    <?php foreach ($banks as $b): ?>
                    <option value="<?= $b->id ?>" <?= ($bankId == $b->id) ? 'selected' : '' ?>><?= e($b->bank_name) ?> - <?= e($b->account_number) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if ($bank): ?>
            <div class="col-md-3">
                <label class="form-label">Current Balance</label>
                <h5 class="fw-bold <?= $bank->current_balance < 0 ? 'text-danger' : 'text-success' ?>"><?= number_format($bank->current_balance, 2) ?></h5>
            </div>
            <div class="col-md-3">
                <label class="form-label">Linked Ledger</label>
                <p class="mb-0"><?= e($bank->account_code ?? '') ?> - <?= e($bank->account_name ?? '') ?></p>
            </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php if ($bank): ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">Transaction Entries</span>
        <span>
            <a href="/banks/reconciliation?bank_id=<?= $bankId ?>&status=all" class="btn btn-sm <?= !$status || $status == 'all' ? 'btn-primary' : 'btn-outline-primary' ?>">All</a>
            <a href="/banks/reconciliation?bank_id=<?= $bankId ?>&status=uncleared" class="btn btn-sm <?= $status == 'uncleared' ? 'btn-warning' : 'btn-outline-warning' ?>">Uncleared</a>
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="reconTable">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Reference</th>
                        <th>Description</th>
                        <th>Type</th>
                        <th class="text-end">Amount</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($entries)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No entries found</td></tr>
                    <?php else: ?>
                    <?php foreach ($entries as $e): ?>
                    <tr class="<?= $e->is_cleared ? 'table-success' : '' ?>">
                        <td><?= format_date($e->transaction_date) ?></td>
                        <td><?= e($e->reference_number ?: '-') ?><br><small class="text-muted"><?= e($e->voucher_number ?? '') ?></small></td>
                        <td><?= e($e->description ?: '-') ?></td>
                        <td><span class="badge <?= $e->type == 'DEBIT' ? 'bg-danger' : 'bg-success' ?>"><?= $e->type == 'DEBIT' ? 'Dr' : 'Cr' ?></span></td>
                        <td class="text-end fw-bold"><?= number_format($e->amount, 2) ?></td>
                        <td><?= $e->is_cleared ? '<span class="badge bg-success">Cleared</span>' : '<span class="badge bg-warning text-dark">Pending</span>' ?></td>
                        <td class="text-center">
                            <?php if ($e->is_cleared): ?>
                            <form method="POST" action="/banks/unreconcile/<?= $e->id ?>" class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="Reverse">Unreconcile</button>
                            </form>
                            <?php else: ?>
                            <form method="POST" action="/banks/reconcile/<?= $e->id ?>" class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-success">Mark Cleared</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>
