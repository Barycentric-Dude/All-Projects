<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Expenses</h5>
    <div>
        <a href="<?= url('expenses/vendors') ?>" class="btn btn-outline-info"><i class="bi bi-building"></i> Vendors</a>
        <a href="<?= url('expenses/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Expense</a>
    </div>
</div>

<div class="table-container">
    <table class="table table-hover datatable">
        <thead><tr><th>Date</th><th>Head</th><th>Vendor</th><th>Invoice</th><th>Amount</th><th>GST</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($expenses as $e): ?>
            <tr>
                <td><?= formatDate($e['expense_date']) ?></td>
                <td><?= e($e['expense_head']) ?></td>
                <td><?= e($e['vendor_name'] ?? '-') ?></td>
                <td><?= e($e['invoice_no'] ?: '-') ?></td>
                <td><?= formatMoney($e['amount']) ?></td>
                <td><?= formatMoney($e['gst_amount']) ?></td>
                <td><strong><?= formatMoney($e['total_amount']) ?></strong></td>
                <td><?= statusBadge($e['payment_status']) ?></td>
                <td>
                    <a href="<?= url('expenses/edit/' . $e['id']) ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                    <?php if (!$e['approved_by']): ?>
                    <a href="<?= url('expenses/approve/' . $e['id']) ?>" class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i></a>
                    <?php endif; ?>
                    <a href="<?= url('expenses/delete/' . $e['id']) ?>" class="btn btn-sm btn-danger btn-delete"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
