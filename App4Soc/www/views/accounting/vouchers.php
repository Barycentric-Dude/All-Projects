<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Vouchers</h5>
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-plus-lg"></i> New Voucher</button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= url('accounts/vouchers/create/receipt') ?>">Receipt Voucher</a></li>
            <li><a class="dropdown-item" href="<?= url('accounts/vouchers/create/payment') ?>">Payment Voucher</a></li>
            <li><a class="dropdown-item" href="<?= url('accounts/vouchers/create/journal') ?>">Journal Voucher</a></li>
            <li><a class="dropdown-item" href="<?= url('accounts/vouchers/create/contra') ?>">Contra Voucher</a></li>
        </ul>
    </div>
</div>

<div class="table-container">
    <table class="table table-hover datatable">
        <thead><tr><th>Voucher No</th><th>Date</th><th>Type</th><th>Amount</th><th>Narration</th><th>Status</th><th>Created By</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($vouchers as $v): ?>
            <tr>
                <td><strong><?= e($v['voucher_no']) ?></strong></td>
                <td><?= formatDate($v['voucher_date']) ?></td>
                <td><span class="badge bg-info"><?= ucfirst($v['voucher_type']) ?></span></td>
                <td><?= formatMoney($v['total_amount']) ?></td>
                <td><?= e(truncate($v['narration'] ?? '', 50)) ?></td>
                <td><?= statusBadge($v['status']) ?></td>
                <td><?= e($v['created_by_name'] ?? '-') ?></td>
                <td><a href="<?= url('accounts/vouchers/view/' . $v['id']) ?>" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
