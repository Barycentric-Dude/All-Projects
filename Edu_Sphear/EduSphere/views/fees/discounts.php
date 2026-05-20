<div class="card shadow">
    <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
        <h6 class="m-0 fw-bold">Fee Discounts & Scholarships</h6>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#discountModal">
            <i class="fas fa-plus"></i> Add Discount
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="discountsTable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Value</th>
                        <th>Status</th>
                        <th style="width: 100px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($discounts) > 0): ?>
                        <?php $i = 1; ?>
                        <?php foreach ($discounts as $d): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td class="fw-semibold"><?= $d->name ?></td>
                                <td>
                                    <span class="badge bg-<?= $d->type === 'percentage' ? 'info' : 'secondary' ?>">
                                        <?= ucfirst($d->type) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($d->type === 'percentage'): ?>
                                        <?= $d->value ?>%
                                    <?php else: ?>
                                        <?= formatMoney($d->value) ?>
                                    <?php endif; ?>
                                </td>
                                <td><?= getStatusBadge($d->status) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No discounts defined yet</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="discountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Discount / Scholarship</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="discountForm">
                <div class="modal-body">
                    <?= $csrf_field ?>
                    <div class="mb-3">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g., Merit Scholarship" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="percentage">Percentage (%)</option>
                            <option value="fixed">Fixed Amount</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Value <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text" id="valuePrefix">%</span>
                            <input type="number" name="value" class="form-control" step="0.01" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Discount
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    $('#discountsTable').DataTable({
        paging: false,
        info: false,
        searching: true,
        ordering: true,
        columnDefs: [{ orderable: false, targets: [5] }]
    });

    $('select[name="type"]').change(function () {
        $('#valuePrefix').text($(this).val() === 'percentage' ? '%' : '<?= defined('CURRENCY_SYMBOL') ? CURRENCY_SYMBOL : '$' ?>');
    });

    $('#discountForm').submit(function (e) {
        e.preventDefault();
        const btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            url: '<?= baseUrl('fees/discount-create') ?>',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message || 'Failed to create discount');
                }
            },
            error: function () {
                alert('An error occurred');
            },
            complete: function () {
                btn.prop('disabled', false).html('<i class="fas fa-save"></i> Save Discount');
            }
        });
    });
});
</script>
