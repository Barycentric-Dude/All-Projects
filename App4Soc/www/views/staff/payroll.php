<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Payroll</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#payrollModal"><i class="bi bi-plus-lg"></i> New Payroll</button>
</div>

<div class="table-container">
    <table class="table table-hover datatable">
        <thead><tr><th>Staff</th><th>Type</th><th>Month</th><th>Salary</th><th>Allowances</th><th>Deductions</th><th>Net</th><th>Status</th></tr></thead>
        <tbody>
            <?php foreach ($payroll as $p): ?>
            <tr>
                <td><?= e($p['staff_name']) ?></td>
                <td><?= ucfirst($p['staff_type']) ?></td>
                <td><?= formatDate($p['salary_month'], 'M Y') ?></td>
                <td><?= formatMoney($p['basic_salary']) ?></td>
                <td><?= formatMoney($p['allowances']) ?></td>
                <td><?= formatMoney($p['deductions']) ?></td>
                <td><strong><?= formatMoney($p['net_salary']) ?></strong></td>
                <td><?= statusBadge($p['payment_status']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Payroll Modal -->
<div class="modal fade" id="payrollModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= url('staff/payroll/store') ?>">
                <div class="modal-header"><h5>New Payroll Entry</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Staff</label><select name="staff_id" class="form-control" required><?php foreach($staff as $s): ?><option value="<?=$s['id']?>"><?=e($s['staff_name'])?></option><?php endforeach; ?></select></div>
                    <div class="mb-3"><label class="form-label">Month</label><input type="month" name="salary_month" class="form-control" value="<?=date('Y-m')?>" required></div>
                    <div class="mb-3"><label class="form-label">Basic Salary</label><input type="number" step="0.01" name="basic_salary" class="form-control" value="0"></div>
                    <div class="mb-3"><label class="form-label">Allowances</label><input type="number" step="0.01" name="allowances" class="form-control" value="0"></div>
                    <div class="mb-3"><label class="form-label">Deductions</label><input type="number" step="0.01" name="deductions" class="form-control" value="0"></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Process</button></div>
            </form>
        </div>
    </div>
</div>
