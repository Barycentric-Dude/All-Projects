<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Tenants</h5>
    <a href="<?= url('tenants/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Tenant</a>
</div>

<div class="table-container">
    <table class="table table-hover datatable">
        <thead>
            <tr>
                <th>Name</th>
                <th>Flat</th>
                <th>Mobile</th>
                <th>Owner</th>
                <th>Rental Period</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tenants as $t): ?>
            <tr>
                <td><strong><?= e($t['tenant_name']) ?></strong></td>
                <td><?= e($t['wing_name'] ?? '') ?>-<?= e($t['flat_number']) ?></td>
                <td><?= e($t['mobile']) ?></td>
                <td><?= e($t['owner_name'] ?? '-') ?></td>
                <td><?= formatDate($t['rental_start_date']) ?> - <?= formatDate($t['rental_end_date']) ?></td>
                <td><?= statusBadge($t['status']) ?></td>
                <td>
                    <?php if ($t['status'] == 'pending'): ?>
                    <a href="<?= url('tenants/approve/' . $t['id']) ?>" class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i></a>
                    <?php endif; ?>
                    <a href="<?= url('tenants/edit/' . $t['id']) ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                    <a href="<?= url('tenants/delete/' . $t['id']) ?>" class="btn btn-sm btn-danger btn-delete"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
