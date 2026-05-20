<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Owners</h5>
    <a href="<?= url('owners/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Owner</a>
</div>

<div class="table-container">
    <table class="table table-hover datatable">
        <thead>
            <tr>
                <th>Name</th>
                <th>Flat</th>
                <th>Mobile</th>
                <th>Email</th>
                <th>Family</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($owners as $o): ?>
            <tr>
                <td><strong><?= e($o['owner_name']) ?></strong></td>
                <td><?= e($o['wing_name'] ?? '') ?>-<?= e($o['flat_number'] ?? 'N/A') ?></td>
                <td><?= e($o['mobile']) ?></td>
                <td><?= e($o['email'] ?: '-') ?></td>
                <td><?= $o['family_members'] ?></td>
                <td>
                    <a href="<?= url('owners/view/' . $o['id']) ?>" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                    <a href="<?= url('owners/edit/' . $o['id']) ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                    <a href="<?= url('owners/delete/' . $o['id']) ?>" class="btn btn-sm btn-danger btn-delete"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
