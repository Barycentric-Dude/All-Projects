<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Flats</h5>
    <div>
        <button class="btn btn-sm btn-outline-secondary me-2" onclick="printElement('flatTable')"><i class="bi bi-printer"></i></button>
        <a href="<?= url('flat-types/create') ?>" class="btn btn-sm btn-outline-info me-2"><i class="bi bi-tag"></i> Flat Types</a>
        <a href="<?= url('wings/create') ?>" class="btn btn-sm btn-outline-success me-2"><i class="bi bi-layers"></i> Wings</a>
        <a href="<?= url('flats/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Flat</a>
    </div>
</div>

<div class="table-container">
    <div id="flatTable">
        <table class="table table-hover datatable">
            <thead>
                <tr>
                    <th>Flat #</th>
                    <th>Wing</th>
                    <th>Floor</th>
                    <th>Area (sq.ft)</th>
                    <th>Owner</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($flats as $f): ?>
                <tr>
                    <td><strong><?= e($f['flat_number']) ?></strong></td>
                    <td><?= e($f['wing_name'] ?? '-') ?></td>
                    <td><?= $f['floor_number'] ?></td>
                    <td><?= number_format($f['built_up_area']) ?></td>
                    <td><?= e($f['owner_name'] ?? '-') ?></td>
                    <td><?= statusBadge($f['occupancy_status']) ?></td>
                    <td>
                        <a href="<?= url('flats/view/' . $f['id']) ?>" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                        <a href="<?= url('flats/edit/' . $f['id']) ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                        <a href="<?= url('flats/delete/' . $f['id']) ?>" class="btn btn-sm btn-danger btn-delete"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
