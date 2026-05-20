<?php $title = 'Vouchers'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-journal-text me-2"></i>Vouchers</h4>
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
            <i class="bi bi-plus-lg me-1"></i>New Voucher
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <?php foreach ($voucherTypes as $vt): ?>
                <li><a class="dropdown-item" href="/vouchers/create/<?= $vt->code ?>"><?= e($vt->short_name) ?> - <?= e($vt->name) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-auto">
                <select name="type" class="form-select" onchange="this.form.submit()">
                    <option value="">All Types</option>
                    <?php foreach ($voucherTypes as $vt): ?>
                        <option value="<?= $vt->code ?>" <?= ($currentType ?? '') == $vt->code ? 'selected' : '' ?>><?= e($vt->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="DRAFT" <?= ($currentStatus ?? '') == 'DRAFT' ? 'selected' : '' ?>>Draft</option>
                    <option value="POSTED" <?= ($currentStatus ?? '') == 'POSTED' ? 'selected' : '' ?>>Posted</option>
                    <option value="APPROVED" <?= ($currentStatus ?? '') == 'APPROVED' ? 'selected' : '' ?>>Approved</option>
                    <option value="REVERSED" <?= ($currentStatus ?? '') == 'REVERSED' ? 'selected' : '' ?>>Reversed</option>
                </select>
            </div>
            <div class="col">
                <input type="text" name="search" class="form-control" placeholder="Search voucher..." value="<?= e($_GET['search'] ?? '') ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 datatable">
                <thead class="table-light">
                    <tr>
                        <th>Voucher #</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Narration</th>
                        <th>Created By</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($vouchers)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">No vouchers found</td></tr>
                    <?php else: ?>
                        <?php foreach ($vouchers as $v): ?>
                        <tr>
                            <td><a href="/vouchers/view/<?= $v->id ?>" class="text-decoration-none fw-bold"><?= e($v->voucher_number) ?></a></td>
                            <td><?= format_date($v->voucher_date) ?></td>
                            <td><span class="badge bg-info"><?= e($v->short_name) ?></span></td>
                            <td class="fw-bold"><?= format_amount($v->total_debit) ?></td>
                            <td><?= e(truncate($v->narration, 40)) ?></td>
                            <td><?= e($v->created_by_name ?? '-') ?></td>
                            <td><?= \FormatHelper::status($v->status) ?></td>
                            <td>
                                <a href="/vouchers/view/<?= $v->id ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
