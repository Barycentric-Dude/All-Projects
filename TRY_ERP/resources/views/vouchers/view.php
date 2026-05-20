<?php $title = 'Voucher - ' . e($voucher->voucher_number); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-journal-text me-2"></i>Voucher: <?= e($voucher->voucher_number) ?></h4>
    <div>
        <a href="/vouchers" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
        <?php if ($voucher->status === 'DRAFT'): ?>
            <form method="POST" action="/vouchers/approve/<?= $voucher->id ?>" class="d-inline">
                <?= csrf_field() ?>
                <button class="btn btn-info"><i class="bi bi-check-lg me-1"></i>Approve</button>
            </form>
            <form method="POST" action="/vouchers/post/<?= $voucher->id ?>" class="d-inline" onsubmit="return confirm('Post this voucher to ledger?')">
                <?= csrf_field() ?>
                <button class="btn btn-success"><i class="bi bi-send me-1"></i>Post</button>
            </form>
        <?php elseif ($voucher->status === 'POSTED'): ?>
            <form method="POST" action="/vouchers/reverse/<?= $voucher->id ?>" class="d-inline" onsubmit="return confirm('Reverse this voucher? This will create a reversal entry.')">
                <?= csrf_field() ?>
                <input type="text" name="reversal_reason" class="form-control form-control-sm d-inline" style="width:200px" placeholder="Reversal reason" required>
                <button class="btn btn-warning"><i class="bi bi-arrow-counterclockwise me-1"></i>Reverse</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between">
                <span class="fw-bold">Voucher Details</span>
                <span><?= \FormatHelper::status($voucher->status) ?></span>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Account</th>
                            <th>Description</th>
                            <th class="text-end">Debit</th>
                            <th class="text-end">Credit</th>
                            <?php if (!empty($lines[0]->dimensions ?? [])): ?>
                                <th>Dimensions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lines as $i => $line): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong><?= e($line->account_code) ?></strong> - <?= e($line->account_name) ?><br><small class="text-muted"><?= e($line->account_type_name) ?></small></td>
                            <td><?= e($line->description) ?: '-' ?></td>
                            <td class="text-end fw-bold"><?= $line->debit_amount > 0 ? format_amount($line->debit_amount) : '-' ?></td>
                            <td class="text-end fw-bold"><?= $line->credit_amount > 0 ? format_amount($line->credit_amount) : '-' ?></td>
                            <?php if (!empty($lines[0]->dimensions ?? [])): ?>
                                <td>
                                    <?php foreach ($line->dimensions as $d): ?>
                                        <span class="badge bg-secondary"><?= e($d->dimension_name) ?>: <?= e($d->value_name) ?></span>
                                    <?php endforeach; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="3" class="text-end">Total</td>
                            <td class="text-end"><?= format_amount($voucher->total_debit) ?></td>
                            <td class="text-end"><?= format_amount($voucher->total_credit) ?></td>
                            <?php if (!empty($lines[0]->dimensions ?? [])): ?>
                                <td></td>
                            <?php endif; ?>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <?php if ($voucher->narration): ?>
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white fw-bold">Narration</div>
            <div class="card-body">
                <p class="mb-0"><?= e($voucher->narration) ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Information</div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr><td>Voucher Type</td><td class="fw-bold"><?= e($voucher->voucher_type_name) ?></td></tr>
                    <tr><td>Date</td><td><?= format_date($voucher->voucher_date) ?></td></tr>
                    <tr><td>Currency</td><td><?= e($voucher->currency_code) ?></td></tr>
                    <tr><td>Exchange Rate</td><td><?= $voucher->exchange_rate ?></td></tr>
                    <tr><td>Reference</td><td><?= e($voucher->reference_number ?: '-') ?></td></tr>
                    <tr><td>Created By</td><td><?= e($voucher->created_by_name ?: '-') ?></td></tr>
                    <tr><td>Created At</td><td><?= format_datetime($voucher->created_at) ?></td></tr>
                    <?php if ($voucher->approved_by): ?>
                        <tr><td>Approved By</td><td><?= e($voucher->approved_by_name) ?></td></tr>
                        <tr><td>Approved At</td><td><?= format_datetime($voucher->approved_at) ?></td></tr>
                    <?php endif; ?>
                    <?php if ($voucher->posted_by): ?>
                        <tr><td>Posted By</td><td><?= e($voucher->posted_by_name) ?></td></tr>
                        <tr><td>Posted At</td><td><?= format_datetime($voucher->posted_at) ?></td></tr>
                    <?php endif; ?>
                    <?php if ($voucher->is_reversed): ?>
                        <tr><td colspan="2" class="text-danger">
                            <i class="bi bi-exclamation-triangle me-1"></i>This voucher has been reversed
                        </td></tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>
