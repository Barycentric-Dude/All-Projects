<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Complaints</h5>
    <a href="<?= url('complaints/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Raise Complaint</a>
</div>

<div class="table-container">
    <table class="table table-hover datatable">
        <thead><tr><th>#</th><th>Subject</th><th>Flat</th><th>Category</th><th>Priority</th><th>Assigned To</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($complaints as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= e(truncate($c['subject'], 40)) ?></td>
                <td><?= e($c['wing_name'] ?? '') ?>-<?= e($c['flat_number'] ?? '-') ?></td>
                <td><?= e($c['category_name'] ?? '-') ?></td>
                <td><?= statusBadge($c['priority']) ?></td>
                <td><?= e($c['assigned_name'] ?? '-') ?></td>
                <td><?= statusBadge($c['status']) ?></td>
                <td><?= formatDate($c['created_at']) ?></td>
                <td>
                    <a href="<?= url('complaints/view/' . $c['id']) ?>" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                    <?php if (Auth::checkRole(['super_admin','secretary','chairman']) && $c['status'] == 'open'): ?>
                    <a href="<?= url('complaints/assign/' . $c['id']) ?>" class="btn btn-sm btn-primary"><i class="bi bi-person-plus"></i></a>
                    <?php endif; ?>
                    <?php if ($c['status'] == 'assigned' || $c['status'] == 'in_progress'): ?>
                    <a href="<?= url('complaints/resolve/' . $c['id']) ?>" class="btn btn-sm btn-success"><i class="bi bi-check"></i></a>
                    <?php endif; ?>
                    <?php if ($c['status'] == 'resolved'): ?>
                    <a href="<?= url('complaints/close/' . $c['id']) ?>" class="btn btn-sm btn-secondary"><i class="bi bi-x"></i></a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
