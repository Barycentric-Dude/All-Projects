<?php $title = 'Accounting Periods - ' . e($fy->name); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-boxes me-2"></i>Accounting Periods</h4>
    <div>
        <a href="/entities/fiscal-years/<?= $fy->entity_id ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <span><strong><?= e($fy->company_name) ?></strong> — <?= e($fy->name) ?> (<?= format_date($fy->start_date) ?> to <?= format_date($fy->end_date) ?>)</span>
        <?php
        $lockedCount = 0;
        foreach ($periods as $p) if ($p->is_locked) $lockedCount++;
        ?>
        <span class="badge bg-<?= $lockedCount == count($periods) ? 'secondary' : 'success' ?> fs-6">
            <?= $lockedCount ?>/<?= count($periods) ?> locked
        </span>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Period</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Locked By</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($periods as $p): ?>
                    <tr class="<?= $p->is_locked ? 'table-secondary' : '' ?>">
                        <td class="fw-bold"><?= e($p->name) ?></td>
                        <td><?= format_date($p->start_date) ?></td>
                        <td><?= format_date($p->end_date) ?></td>
                        <td>
                            <?php if ($p->is_locked): ?>
                                <span class="badge bg-secondary">Locked</span>
                            <?php else: ?>
                                <span class="badge bg-success">Open</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($p->locked_by_name ?: '-') ?></td>
                        <td class="text-center">
                            <form method="POST" action="/fiscal-years/periods/toggle/<?= $p->id ?>" class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-<?= $p->is_locked ? 'success' : 'warning' ?>">
                                    <?= $p->is_locked ? '<i class="bi bi-unlock"></i> Unlock' : '<i class="bi bi-lock"></i> Lock' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
