<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Chart of Accounts</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAccountModal"><i class="bi bi-plus-lg"></i> New Account</button>
</div>

<div class="row g-3">
    <?php 
    $typeColors = ['assets' => 'primary', 'liabilities' => 'warning', 'income' => 'success', 'expenses' => 'danger', 'equity' => 'info'];
    $grouped = [];
    foreach ($accounts as $a) { $grouped[$a['group_name']][] = $a; }
    ?>
    <?php foreach ($groups as $g): ?>
    <div class="col-md-6">
        <div class="widget-card">
            <h6 class="border-bottom pb-2">
                <span class="badge bg-<?= $typeColors[$g['group_type']] ?? 'secondary' ?> me-2"><?= e($g['group_type']) ?></span>
                <?= e($g['group_name']) ?>
            </h6>
            <table class="table table-sm mb-0">
                <tbody>
                    <?php foreach ($accounts as $a): ?>
                    <?php if ($a['group_id'] == $g['id']): ?>
                    <tr>
                        <td><span class="text-muted"><?= e($a['account_code'] ?: '') ?></span> <?= e($a['account_name']) ?></td>
                        <td width="120"><?= formatMoney($a['opening_balance']) ?></td>
                        <td width="140">
                            <a href="<?= url('accounts/ledger/' . $a['id']) ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-book"></i></a>
                            <a href="<?= url('accounts/edit/' . $a['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <a href="<?= url('accounts/delete/' . $a['id']) ?>" class="btn btn-sm btn-outline-danger btn-delete"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Add Account Modal -->
<div class="modal fade" id="addAccountModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= url('accounts/store') ?>">
                <div class="modal-header"><h5>New Account</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Account Name *</label>
                        <input type="text" name="account_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Account Code</label>
                        <input type="text" name="account_code" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Group</label>
                        <select name="group_id" class="form-control" required>
                            <?php foreach ($groups as $g): ?>
                            <option value="<?= $g['id'] ?>"><?= e($g['group_name']) ?> (<?= e($g['group_type']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Opening Balance</label>
                            <input type="number" step="0.01" name="opening_balance" class="form-control" value="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Balance Type</label>
                            <select name="balance_type" class="form-control">
                                <option value="dr">Debit</option>
                                <option value="cr">Credit</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Create</button></div>
            </form>
        </div>
    </div>
</div>
