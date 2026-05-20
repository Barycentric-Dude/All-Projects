<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Parcels</h5>
    <a href="<?= url('parcels/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Parcel</a>
</div>

<div class="table-container">
    <table class="table table-hover datatable">
        <thead><tr><th>Courier</th><th>Tracking No</th><th>Flat</th><th>Recipient</th><th>Received By</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($parcels as $p): ?>
            <tr>
                <td><?= e($p['courier_company'] ?? '-') ?></td>
                <td><?= e($p['tracking_no'] ?? '-') ?></td>
                <td><?= e($p['wing_name'] ?? '') ?>-<?= e($p['flat_number'] ?? '-') ?></td>
                <td><?= e($p['recipient_name'] ?? '-') ?></td>
                <td><?= e($p['received_by_name'] ?? '-') ?></td>
                <td><?= statusBadge($p['status']) ?></td>
                <td>
                    <?php if ($p['status'] == 'received'): ?>
                    <a href="<?= url('parcels/deliver/' . $p['id']) ?>" class="btn btn-sm btn-success"><i class="bi bi-check"></i> Deliver</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
