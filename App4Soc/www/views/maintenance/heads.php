<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Maintenance Charge Heads</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addHeadModal"><i class="bi bi-plus-lg"></i> New Head</button>
</div>

<div class="table-container">
    <table class="table table-hover datatable">
        <thead>
            <tr>
                <th>Head Name</th>
                <th>Code</th>
                <th>Charge Type</th>
                <th>Calc Type</th>
                <th>Amount</th>
                <th>Mandatory</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($heads as $h): ?>
            <tr>
                <td><?= e($h['head_name']) ?></td>
                <td><?= e($h['head_code'] ?: '-') ?></td>
                <td><?= ucfirst(str_replace('_', ' ', $h['charge_type'])) ?></td>
                <td><?= ucfirst(str_replace('_', ' ', $h['calculation_type'])) ?></td>
                <td><?= formatMoney($h['default_amount']) ?></td>
                <td><?= $h['is_mandatory'] ? '<i class="bi bi-check text-success"></i>' : '<i class="bi bi-x text-danger"></i>' ?></td>
                <td><?= statusBadge($h['is_active'] ? 'active' : 'inactive') ?></td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="editHead(<?= $h['id'] ?>)"><i class="bi bi-pencil"></i></button>
                    <a href="<?= url('maintenance/heads/delete/' . $h['id']) ?>" class="btn btn-sm btn-danger btn-delete"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add Head Modal -->
<div class="modal fade" id="addHeadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= url('maintenance/heads/store') ?>">
                <div class="modal-header"><h5>Add Charge Head</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Head Name *</label>
                        <input type="text" name="head_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Head Code</label>
                        <input type="text" name="head_code" class="form-control">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Charge Type</label>
                            <select name="charge_type" class="form-control">
                                <option value="fixed">Fixed</option>
                                <option value="area_based">Area Based</option>
                                <option value="usage_based">Usage Based</option>
                                <option value="hybrid">Hybrid</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Calculation Type</label>
                            <select name="calculation_type" class="form-control">
                                <option value="per_flat">Per Flat</option>
                                <option value="per_sqft">Per Sq.Ft</option>
                                <option value="per_unit">Per Unit</option>
                                <option value="percentage">Percentage</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Default Amount</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" step="0.01" name="default_amount" class="form-control" value="0">
                        </div>
                    </div>
                    <div class="form-check mb-2">
                        <input type="checkbox" name="is_mandatory" class="form-check-input" value="1" checked>
                        <label class="form-check-label">Mandatory</label>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editHead(id) {
    $.get('<?= url('maintenance/heads/edit') ?>/' + id, function(data) {
        const form = `
        <form method="POST" action="<?= url('maintenance/heads/update') ?>/` + id + `">
            <div class="modal-header"><h5>Edit Charge Head</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Head Name</label><input type="text" name="head_name" class="form-control" value="` + data.head_name + `"></div>
                <div class="mb-3"><label class="form-label">Charge Type</label><select name="charge_type" class="form-control">
                    <option value="fixed" ` + (data.charge_type=='fixed'?'selected':'') + `>Fixed</option>
                    <option value="area_based" ` + (data.charge_type=='area_based'?'selected':'') + `>Area Based</option>
                    <option value="usage_based" ` + (data.charge_type=='usage_based'?'selected':'') + `>Usage Based</option>
                </select></div>
                <div class="mb-3"><label class="form-label">Amount</label><input type="number" step="0.01" name="default_amount" class="form-control" value="` + data.default_amount + `"></div>
                <div class="form-check mb-2">
                    <input type="checkbox" name="is_mandatory" class="form-check-input" value="1" ` + (data.is_mandatory?'checked':'') + `>
                    <label class="form-check-label">Mandatory</label>
                </div>
                <div class="form-check mb-2">
                    <input type="checkbox" name="is_active" class="form-check-input" value="1" ` + (data.is_active?'checked':'') + `>
                    <label class="form-check-label">Active</label>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div>
        </form>`;
        const modal = new bootstrap.Modal(document.createElement('div'));
        modal._element.innerHTML = '<div class="modal-dialog"><div class="modal-content">' + form + '</div></div>';
        document.body.appendChild(modal._element);
        modal.show();
    });
}
</script>
