<?php $title = 'Fiscal Years - ' . e($entity->company_name); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-calendar-range me-2"></i>Fiscal Years</h4>
    <div>
        <a href="/entities" class="btn btn-outline-secondary me-2"><i class="bi bi-arrow-left me-1"></i>Back</a>
        <a href="/fiscal-years/create/<?= $entity->id ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Fiscal Year</a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <strong><i class="bi bi-building me-2"></i><?= e($entity->company_name) ?></strong>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Fiscal Year</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th class="text-center">Periods</th>
                        <th class="text-center">Sequences</th>
                        <th>Status</th>
                        <th>Closed By</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($fiscalYears)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">No fiscal years defined. <a href="/fiscal-years/create/<?= $entity->id ?>">Add one</a></td></tr>
                    <?php else: ?>
                    <?php foreach ($fiscalYears as $fy): ?>
                    <?php 
                        $isActive = !$fy->is_closed && $fy->start_date <= date('Y-m-d') && $fy->end_date >= date('Y-m-d');
                    ?>
                    <tr class="<?= $isActive ? 'table-success' : '' ?>">
                        <td class="fw-bold"><?= e($fy->name) ?></td>
                        <td><?= format_date($fy->start_date) ?></td>
                        <td><?= format_date($fy->end_date) ?></td>
                        <td class="text-center">
                            <a href="/fiscal-years/periods/<?= $fy->id ?>" class="text-decoration-none">
                                <?= $fy->period_count ?> <i class="bi bi-boxes text-muted small"></i>
                            </a>
                        </td>
                        <td class="text-center"><?= $fy->sequence_count ?></td>
                        <td>
                            <?php if ($fy->is_closed): ?>
                                <span class="badge bg-secondary">Closed</span>
                            <?php elseif ($isActive): ?>
                                <span class="badge bg-success">Active</span>
                            <?php elseif ($fy->start_date > date('Y-m-d')): ?>
                                <span class="badge bg-info text-dark">Upcoming</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Expired</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($fy->closed_by_name ?: '-') ?></td>
                        <td class="text-center">
                            <a href="/fiscal-years/periods/<?= $fy->id ?>" class="btn btn-sm btn-outline-info" title="Periods"><i class="bi bi-boxes"></i></a>
                            <?php if (!$fy->is_closed): ?>
                            <form method="POST" action="/fiscal-years/close/<?= $fy->id ?>" class="d-inline" onsubmit="return confirm('Close this fiscal year? This will lock all periods.')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-warning" title="Close Year"><i class="bi bi-lock"></i></button>
                            </form>
                            <form method="POST" action="/fiscal-years/delete/<?= $fy->id ?>" class="d-inline" onsubmit="return confirm('Delete this fiscal year?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
