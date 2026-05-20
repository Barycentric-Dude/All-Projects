<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card border-left-primary shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs text-primary fw-bold text-uppercase mb-1">Collected Today</div>
                        <div class="h5 mb-0 fw-bold"><?= formatMoney($totalCollectedToday) ?></div>
                    </div>
                    <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-left-success shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs text-success fw-bold text-uppercase mb-1">This Month</div>
                        <div class="h5 mb-0 fw-bold"><?= formatMoney($totalCollectedMonth) ?></div>
                    </div>
                    <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-left-info shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs text-info fw-bold text-uppercase mb-1">This Year</div>
                        <div class="h5 mb-0 fw-bold"><?= formatMoney($totalCollectedYear) ?></div>
                    </div>
                    <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-left-warning shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs text-warning fw-bold text-uppercase mb-1">Outstanding</div>
                        <div class="h5 mb-0 fw-bold text-warning"><?= formatMoney($outstandingAmount) ?></div>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white shadow h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-bold h5 mb-0"><?= $paidStudents ?></div>
                    <small>Paid Students</small>
                </div>
                <i class="fas fa-user-check fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-danger text-white shadow h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-bold h5 mb-0"><?= $defaulters ?></div>
                    <small>Defaulters (Overdue)</small>
                </div>
                <i class="fas fa-user-times fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= baseUrl('fees/collections') ?>" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> New Collection
                    </a>
                    <a href="<?= baseUrl('fees/structure') ?>" class="btn btn-info text-white">
                        <i class="fas fa-sitemap"></i> Fee Structure
                    </a>
                    <a href="<?= baseUrl('fees/outstanding') ?>" class="btn btn-warning">
                        <i class="fas fa-file-invoice"></i> Outstanding Report
                    </a>
                    <a href="<?= baseUrl('fees/discounts') ?>" class="btn btn-secondary">
                        <i class="fas fa-tags"></i> Discounts
                    </a>
                    <a href="<?= baseUrl('fees/assignments') ?>" class="btn btn-success">
                        <i class="fas fa-tasks"></i> Fee Assignments
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold">Recent Payments</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Receipt #</th>
                        <th>Student</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($recentPayments) > 0): ?>
                        <?php foreach ($recentPayments as $p): ?>
                            <tr>
                                <td><span class="badge bg-dark"><?= $p->receipt_no ?></span></td>
                                <td class="fw-semibold">
                                    <a href="<?= baseUrl('fees/student-ledger/' . $p->student_id) ?>" class="text-decoration-none">
                                        <?= $p->first_name ?> <?= $p->last_name ?>
                                    </a>
                                    <br><small class="text-muted"><?= $p->student_id ?></small>
                                </td>
                                <td class="fw-bold text-success"><?= formatMoney($p->amount) ?></td>
                                <td><span class="badge bg-info"><?= ucfirst($p->payment_method) ?></span></td>
                                <td><?= formatDateTime($p->created_at) ?></td>
                                <td>
                                    <a href="<?= baseUrl('fees/receipt/' . $p->id) ?>" class="btn btn-sm btn-outline-secondary" target="_blank">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No payments recorded yet</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
