<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Societies</h5>
    <a href="<?= url('societies/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Society</a>
</div>

<div class="table-container">
    <table class="table table-hover datatable">
        <thead>
            <tr>
                <th>Code</th>
                <th>Society Name</th>
                <th>City</th>
                <th>Flats</th>
                <th>Contact</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($societies as $s): ?>
            <tr>
                <td><span class="badge bg-secondary"><?= e($s['society_code']) ?></span></td>
                <td><strong><?= e($s['society_name']) ?></strong></td>
                <td><?= e($s['city']) ?></td>
                <td><?= $s['total_flats'] ?></td>
                <td><?= e($s['contact_no']) ?></td>
                <td><?= statusBadge($s['status']) ?></td>
                <td>
                    <a href="<?= url('societies/view/' . $s['id']) ?>" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                    <a href="<?= url('societies/edit/' . $s['id']) ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                    <a href="<?= url('societies/delete/' . $s['id']) ?>" class="btn btn-sm btn-danger btn-delete"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
