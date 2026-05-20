<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Staff</h5>
    <div>
        <a href="<?= url('staff/attendance') ?>" class="btn btn-outline-info"><i class="bi bi-calendar-check"></i> Attendance</a>
        <a href="<?= url('staff/payroll') ?>" class="btn btn-outline-warning"><i class="bi bi-cash"></i> Payroll</a>
        <a href="<?= url('staff/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Staff</a>
    </div>
</div>

<div class="table-container">
    <table class="table table-hover datatable">
        <thead><tr><th>Name</th><th>Type</th><th>Mobile</th><th>Salary</th><th>Joining</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($staff as $s): ?>
            <tr>
                <td><strong><?= e($s['staff_name']) ?></strong></td>
                <td><span class="badge bg-info"><?= ucfirst($s['staff_type']) ?></span></td>
                <td><?= e($s['mobile']) ?></td>
                <td><?= formatMoney($s['basic_salary']) ?></td>
                <td><?= formatDate($s['joining_date']) ?></td>
                <td><?= statusBadge($s['is_active'] ? 'active' : 'inactive') ?></td>
                <td>
                    <a href="<?= url('staff/edit/' . $s['id']) ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                    <a href="<?= url('staff/delete/' . $s['id']) ?>" class="btn btn-sm btn-danger btn-delete"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
