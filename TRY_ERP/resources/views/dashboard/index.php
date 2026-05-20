<?php $title = 'Dashboard'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h4>
    <span class="text-muted small"><?= date('l, d M Y') ?></span>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50">Cash & Bank</h6>
                        <h3 class="fw-bold"><?= format_amount($cashBalance) ?></h3>
                    </div>
                    <i class="bi bi-cash-stack fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50">Revenue</h6>
                        <h3 class="fw-bold"><?= format_amount($totalRevenue) ?></h3>
                    </div>
                    <i class="bi bi-graph-up-arrow fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Receivables</h6>
                        <h3 class="fw-bold"><?= format_amount($receivables) ?></h3>
                    </div>
                    <i class="bi bi-people fs-1 text-dark-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50">Payables</h6>
                        <h3 class="fw-bold"><?= format_amount($payables) ?></h3>
                    </div>
                    <i class="bi bi-truck fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Revenue & Expense Chart -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h6 class="fw-bold mb-0">Revenue vs Expenses (Monthly)</h6>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <!-- Quick Stats -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h6 class="fw-bold mb-0">Quick Stats</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small">Net Profit</label>
                    <h5 class="<?= ($totalRevenue - $totalExpenses) >= 0 ? 'text-success' : 'text-danger' ?> fw-bold">
                        <?= format_amount($totalRevenue - $totalExpenses) ?>
                    </h5>
                </div>
                <div class="mb-3">
                    <label class="text-muted small">Expenses</label>
                    <h5 class="text-danger fw-bold"><?= format_amount($totalExpenses) ?></h5>
                </div>
                <div class="mb-3">
                    <label class="text-muted small">Pending Approvals</label>
                    <h5 class="fw-bold"><?= $pendingApprovals ?></h5>
                </div>
                <div class="mb-3">
                    <label class="text-muted small">Profit Margin</label>
                    <h5 class="text-success fw-bold">
                        <?= $totalRevenue > 0 ? number_format((($totalRevenue - $totalExpenses) / $totalRevenue) * 100, 1) : 0 ?>%
                    </h5>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Recent Vouchers -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-journal-text me-2"></i>Recent Vouchers</h6>
                <a href="/vouchers" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentVouchers)): ?>
                                <tr><td colspan="5" class="text-center text-muted py-3">No vouchers yet</td></tr>
                            <?php else: ?>
                                <?php foreach ($recentVouchers as $v): ?>
                                <tr>
                                    <td><a href="/vouchers/view/<?= $v->id ?>" class="text-decoration-none"><?= e($v->voucher_number) ?></a></td>
                                    <td><?= format_date($v->voucher_date) ?></td>
                                    <td><?= e($v->voucher_type_name) ?></td>
                                    <td><?= format_amount($v->total_debit) ?></td>
                                    <td><?= \FormatHelper::status($v->status) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Top Customers -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-people me-2"></i>Top Customers</h6>
                <a href="/customers" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Customer</th>
                                <th>Code</th>
                                <th class="text-end">Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($topCustomers)): ?>
                                <tr><td colspan="3" class="text-center text-muted py-3">No customers yet</td></tr>
                            <?php else: ?>
                                <?php foreach ($topCustomers as $c): ?>
                                <tr>
                                    <td><?= e($c->customer_name) ?></td>
                                    <td><?= e($c->customer_code) ?></td>
                                    <td class="text-end fw-bold"><?= format_amount($c->balance) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    const revData = new Array(12).fill(0);
    const expData = new Array(12).fill(0);

    <?php foreach ($monthlyRevenue as $r): ?>
        revData[<?= $r->month ?> - 1] = <?= $r->amount ?>;
    <?php endforeach; ?>
    <?php foreach ($monthlyExpenses as $e): ?>
        expData[<?= $e->month ?> - 1] = <?= $e->amount ?>;
    <?php endforeach; ?>

    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'Revenue',
                data: revData,
                backgroundColor: 'rgba(40, 167, 69, 0.7)',
                borderColor: 'rgb(40, 167, 69)',
                borderWidth: 1
            }, {
                label: 'Expenses',
                data: expData,
                backgroundColor: 'rgba(220, 53, 69, 0.7)',
                borderColor: 'rgb(220, 53, 69)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true } }
        }
    });
});
</script>
