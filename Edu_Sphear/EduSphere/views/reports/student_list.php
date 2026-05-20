<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><i class="fas fa-users me-2"></i>Student List Report</h5>
    <div>
        <a href="<?= baseUrl('reports/student-list?format=csv&class_id=' . ($classId ?? '') . '&status=' . ($status ?? 'active')) ?>" class="btn btn-success btn-sm">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
        <a href="javascript:window.print()" class="btn btn-secondary btn-sm">
            <i class="fas fa-print"></i> Print
        </a>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form method="GET" action="<?= baseUrl('reports/student-list') ?>" class="row g-2">
            <input type="hidden" name="format" value="html">
            <div class="col-md-4">
                <label class="form-label">Class</label>
                <select name="class_id" class="form-select">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $c): ?>
                    <option value="<?= $c->id ?>" <?= ($classId ?? '') == $c->id ? 'selected' : '' ?>><?= htmlspecialchars($c->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active" <?= ($status ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= ($status ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    <option value="pending" <?= ($status ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="" <?= ($status ?? '') === '' ? 'selected' : '' ?>>All</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Filter</button>
                <a href="<?= baseUrl('reports/student-list') ?>" class="btn btn-outline-secondary btn-sm ms-2"><i class="fas fa-times"></i> Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold">Student Records (<?= count($students) ?>)</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0" id="studentTable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Student ID</th>
                        <th>Roll No</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Class</th>
                        <th>Division</th>
                        <th>Gender</th>
                        <th>DOB</th>
                        <th>Phone</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($students as $s): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><small><?= htmlspecialchars($s->student_id) ?></small></td>
                        <td><?= htmlspecialchars($s->roll_number ?? '-') ?></td>
                        <td><?= htmlspecialchars($s->first_name) ?></td>
                        <td><?= htmlspecialchars($s->last_name) ?></td>
                        <td><?= htmlspecialchars($s->class_name ?? '-') ?></td>
                        <td><?= htmlspecialchars($s->division_name ?? '-') ?></td>
                        <td><?= htmlspecialchars($s->gender ?? '-') ?></td>
                        <td><?= formatDate($s->dob) ?></td>
                        <td><?= htmlspecialchars($s->phone ?? '-') ?></td>
                        <td><?= getStatusBadge($s->status) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($students)): ?>
                    <tr><td colspan="11" class="text-center text-muted py-3">No records found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    $('#studentTable').DataTable({
        ordering: true,
        paging: true,
        info: true,
        pageLength: 25,
        order: [[2, 'asc']]
    });
});
</script>

<style media="print">
.btn, form, .dataTables_filter, .dataTables_length, .dataTables_paginate, .sidebar, nav, #sidebarToggle, .dropdown { display: none !important; }
.card { border: none !important; box-shadow: none !important; }
.card-header { background: #f8f9fc !important; border-bottom: 2px solid #000 !important; }
.table { border-collapse: collapse !important; font-size: 10pt; }
.table th { background: #e9ecef !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
#page-content-wrapper { margin-left: 0 !important; width: 100% !important; }
</style>
