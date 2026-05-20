<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Visitors</h5>
    <a href="<?= url('visitors/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Visitor</a>
</div>

<div class="table-container">
    <table class="table table-hover datatable">
        <thead><tr><th>Name</th><th>Contact</th><th>Flat</th><th>Purpose</th><th>Vehicle</th><th>Entry</th><th>Exit</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($visitors as $v): ?>
            <tr>
                <td><strong><?= e($v['visitor_name']) ?></strong></td>
                <td><?= e($v['contact_no'] ?? '-') ?></td>
                <td><?= e($v['wing_name'] ?? '') ?>-<?= e($v['flat_number'] ?? '-') ?></td>
                <td><?= e($v['purpose'] ?? '-') ?></td>
                <td><?= e($v['vehicle_no'] ?? '-') ?></td>
                <td><?= formatDateTime($v['entry_time']) ?></td>
                <td><?= $v['exit_time'] ? formatDateTime($v['exit_time']) : '<span class="badge bg-warning">In</span>' ?></td>
                <td>
                    <?php if (!$v['exit_time']): ?>
                    <a href="<?= url('visitors/exit/' . $v['id']) ?>" class="btn btn-sm btn-success"><i class="bi bi-box-arrow-right"></i> Exit</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
