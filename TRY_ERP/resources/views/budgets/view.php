<?php $title = 'View Budget'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-pie-chart me-2"></i><?= e($budget->name) ?></h4>
    <a href="/budgets" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted">Fiscal Year</small>
                <h6 class="fw-bold mb-0"><?= e($budget->fiscal_year_name) ?></h6>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted">Period</small>
                <h6 class="fw-bold mb-0"><?= format_date($budget->start_date) ?> - <?= format_date($budget->end_date) ?></h6>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted">Status</small>
                <h6 class="fw-bold mb-0"><?= $budget->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?></h6>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted">Total Budget</small>
                <?php
                $total = 0;
                foreach ($lines as $l) $total += $l->annual_total;
                ?>
                <h4 class="fw-bold text-primary mb-0"><?= number_format($total, 2) ?></h4>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Account</th>
                        <th class="text-end">Apr</th>
                        <th class="text-end">May</th>
                        <th class="text-end">Jun</th>
                        <th class="text-end">Jul</th>
                        <th class="text-end">Aug</th>
                        <th class="text-end">Sep</th>
                        <th class="text-end">Oct</th>
                        <th class="text-end">Nov</th>
                        <th class="text-end">Dec</th>
                        <th class="text-end">Jan</th>
                        <th class="text-end">Feb</th>
                        <th class="text-end">Mar</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lines as $l): ?>
                    <tr>
                        <td><small><?= e($l->account_code) ?></small><br><span class="fw-bold"><?= e($l->account_name) ?></span></td>
                        <td class="text-end"><?= number_format($l->apr, 2) ?></td>
                        <td class="text-end"><?= number_format($l->may, 2) ?></td>
                        <td class="text-end"><?= number_format($l->jun, 2) ?></td>
                        <td class="text-end"><?= number_format($l->jul, 2) ?></td>
                        <td class="text-end"><?= number_format($l->aug, 2) ?></td>
                        <td class="text-end"><?= number_format($l->sep, 2) ?></td>
                        <td class="text-end"><?= number_format($l->oct, 2) ?></td>
                        <td class="text-end"><?= number_format($l->nov, 2) ?></td>
                        <td class="text-end"><?= number_format($l->dec, 2) ?></td>
                        <td class="text-end"><?= number_format($l->jan, 2) ?></td>
                        <td class="text-end"><?= number_format($l->feb, 2) ?></td>
                        <td class="text-end"><?= number_format($l->mar, 2) ?></td>
                        <td class="text-end fw-bold"><?= number_format($l->annual_total, 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
