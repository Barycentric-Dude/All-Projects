<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 fw-bold">My Children</h6></div>
            <div class="card-body">
                <?php if (empty($children)): ?>
                <p class="text-muted text-center mb-0">No children linked to your account.</p>
                <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($children as $child): ?>
                    <div class="col-md-6">
                        <div class="card border">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <img src="<?= getAvatar($child->first_name . ' ' . $child->last_name, 60) ?>" class="rounded-circle me-3" width="60" height="60">
                                    <div>
                                        <h5 class="fw-bold mb-1"><?= $child->first_name ?> <?= $child->last_name ?></h5>
                                        <p class="text-muted mb-0"><?= $child->class_name ?? 'N/A' ?> | <?= $child->division_name ?? 'N/A' ?></p>
                                        <p class="text-muted small mb-0">ID: <?= $child->student_id ?></p>
                                    </div>
                                </div>
                                <hr>
                                <div class="d-flex gap-2">
                                    <a href="<?= baseUrl('attendance?student=' . $child->id) ?>" class="btn btn-sm btn-outline-info"><i class="fas fa-calendar-check me-1"></i>Attendance</a>
                                    <a href="<?= baseUrl('results?student=' . $child->id) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-file-alt me-1"></i>Results</a>
                                    <a href="<?= baseUrl('fees?student=' . $child->id) ?>" class="btn btn-sm btn-outline-success"><i class="fas fa-money-bill me-1"></i>Fees</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
