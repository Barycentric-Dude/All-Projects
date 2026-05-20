<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="page-title mb-0">Dashboard</h5>
    <div>
        <span class="badge bg-primary me-2"><?= e($society['society_name'] ?? 'N/A') ?></span>
        <span class="text-muted small"><?= date('l, d M Y') ?></span>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card card bg-primary text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="opacity-75">Total Flats</small>
                    <h3 class="mb-0"><?= $total_flats ?></h3>
                </div>
                <div class="stat-icon bg-white bg-opacity-25">
                    <i class="bi bi-building"></i>
                </div>
            </div>
            <small class="opacity-75 mt-2"><?= $occupied_flats ?> occupied</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card card bg-success text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="opacity-75">Collected</small>
                    <h3 class="mb-0"><?= formatMoney($total_collected) ?></h3>
                </div>
                <div class="stat-icon bg-white bg-opacity-25">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
            <small class="opacity-75">of <?= formatMoney($total_receivable) ?> receivable</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card card bg-warning text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="opacity-75">Outstanding</small>
                    <h3 class="mb-0"><?= formatMoney($outstanding) ?></h3>
                </div>
                <div class="stat-icon bg-white bg-opacity-25">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
            <small class="opacity-75">pending collection</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card card bg-info text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="opacity-75">Open Complaints</small>
                    <h3 class="mb-0"><?= $open_complaints ?></h3>
                </div>
                <div class="stat-icon bg-white bg-opacity-25">
                    <i class="bi bi-ticket"></i>
                </div>
            </div>
            <small class="opacity-75"><?= $total_tenants ?> tenants</small>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="widget-card">
            <h6>Income vs Expense (Last 6 Months)</h6>
            <canvas id="financeChart" height="250"></canvas>
        </div>
    </div>
    <div class="col-md-4">
        <div class="widget-card">
            <h6>Quick Actions</h6>
            <div class="d-grid gap-2 mt-3">
                <a href="<?= url('maintenance/bills/generate') ?>" class="btn btn-primary"><i class="bi bi-receipt me-2"></i>Generate Bills</a>
                <a href="<?= url('maintenance/receipts') ?>" class="btn btn-success"><i class="bi bi-cash me-2"></i>New Receipt</a>
                <a href="<?= url('complaints') ?>" class="btn btn-info text-white"><i class="bi bi-ticket me-2"></i>View Complaints</a>
                <a href="<?= url('notices/create') ?>" class="btn btn-warning text-white"><i class="bi bi-megaphone me-2"></i>New Notice</a>
                <a href="<?= url('expenses/create') ?>" class="btn btn-danger"><i class="bi bi-cash me-2"></i>Add Expense</a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
    <div class="col-md-6">
        <div class="widget-card">
            <h6>Recent Bills</h6>
            <div class="table-responsive mt-3">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Flat</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_bills as $bill): ?>
                        <tr>
                            <td><?= e($bill['wing_name'] ?? '') ?>-<?= e($bill['flat_number']) ?></td>
                            <td><?= formatMoney($bill['total_payable']) ?></td>
                            <td><?= statusBadge($bill['status']) ?></td>
                            <td><?= formatDate($bill['bill_month']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recent_bills)): ?>
                        <tr><td colspan="4" class="text-muted text-center">No bills generated yet</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="widget-card">
            <h6>Recent Complaints</h6>
            <div class="table-responsive mt-3">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Flat</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_complaints as $c): ?>
                        <tr>
                            <td><?= e(truncate($c['subject'], 30)) ?></td>
                            <td><?= e($c['flat_number'] ?? 'N/A') ?></td>
                            <td><?= statusBadge($c['status']) ?></td>
                            <td><?= formatDate($c['created_at']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recent_complaints)): ?>
                        <tr><td colspan="4" class="text-muted text-center">No complaints</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="widget-card">
            <h6>Recent Notices</h6>
            <?php foreach ($recent_notices as $n): ?>
            <div class="border-bottom py-2">
                <strong><?= e($n['title']) ?></strong>
                <span class="badge bg-<?= $n['priority'] == 'urgent' ? 'danger' : ($n['priority'] == 'important' ? 'warning' : 'secondary') ?> ms-2"><?= e($n['priority']) ?></span>
                <small class="text-muted ms-2"><?= formatDateTime($n['published_at']) ?></small>
            </div>
            <?php endforeach; ?>
            <?php if (empty($recent_notices)): ?>
            <p class="text-muted text-center my-3">No published notices</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('financeChart').getContext('2d');
const months = <?= json_encode(array_column($monthly_income, 'month')) ?>;
const income = <?= json_encode(array_column($monthly_income, 'income')) ?>;
const expense = <?= json_encode(array_column($monthly_income, 'expense')) ?>;

new Chart(ctx, {
    type: 'line',
    data: {
        labels: months,
        datasets: [
            { label: 'Income', data: income, borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.1)', tension: 0.3, fill: true },
            { label: 'Expense', data: expense, borderColor: '#ef4444', backgroundColor: 'rgba(239,68,68,0.1)', tension: 0.3, fill: true }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'top' } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>
