<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between">
                <h6 class="m-0 fw-bold">Academic Years</h6>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addYearModal"><i class="fas fa-plus"></i> Add Year</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Name</th><th>Start Date</th><th>End Date</th><th>Current</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($academic_years as $year): ?>
                            <tr>
                                <td class="fw-semibold"><?= $year->name ?></td>
                                <td><?= formatDate($year->start_date) ?></td>
                                <td><?= formatDate($year->end_date) ?></td>
                                <td><?= $year->is_current ? '<span class="badge bg-success">Current</span>' : '<span class="badge bg-secondary">No</span>' ?></td>
                                <td><?= getStatusBadge($year->is_active ? 'active' : 'inactive') ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></button>
                                    <?php if (!$year->is_current): ?>
                                    <form method="POST" class="d-inline" action="<?= baseUrl('settings/academic') ?>">
                                        <input type="hidden" name="current_academic_year" value="<?= $year->id ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Set as Current"><i class="fas fa-check"></i></button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 fw-bold">Current Year</h6></div>
            <div class="card-body">
                <?php if ($current_year): ?>
                <p><strong>Name:</strong> <?= $current_year->name ?></p>
                <p><strong>From:</strong> <?= formatDate($current_year->start_date) ?></p>
                <p><strong>To:</strong> <?= formatDate($current_year->end_date) ?></p>
                <?php else: ?>
                <p class="text-muted">No active academic year set.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
