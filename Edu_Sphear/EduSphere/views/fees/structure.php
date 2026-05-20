<div class="card shadow">
    <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
        <h6 class="m-0 fw-bold">Fee Structure</h6>
        <a href="<?= baseUrl('fees/structure-create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add New
        </a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Academic Year</label>
                <select name="academic_year_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Years</option>
                    <?php foreach ($academicYears as $year): ?>
                        <option value="<?= $year->id ?>" <?= (isset($academicYearId) && $academicYearId == $year->id) ? 'selected' : '' ?>>
                            <?= $year->name ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Class</label>
                <select name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?= $class->id ?>" <?= (isset($classId) && $classId == $class->id) ? 'selected' : '' ?>>
                            <?= $class->name ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <?php if (isset($academicYearId) || isset($classId)): ?>
                    <a href="<?= baseUrl('fees/structure') ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-times"></i> Clear Filters
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="structureTable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Academic Year</th>
                        <th>Class</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                        <th>Installments</th>
                        <th>Status</th>
                        <th style="width: 120px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($structures) > 0): ?>
                        <?php $i = 1; ?>
                        <?php foreach ($structures as $s): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= $s->academic_year_name ?? '-' ?></td>
                                <td><?= $s->class_name ?? '-' ?></td>
                                <td><?= $s->category_name ?? '-' ?></td>
                                <td class="fw-semibold"><?= formatMoney($s->amount) ?></td>
                                <td><?= formatDate($s->due_date) ?></td>
                                <td>
                                    <?php if ($s->is_installment): ?>
                                        <span class="badge bg-info"><?= $s->installment_count ?> installments</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">One-time</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= getStatusBadge(($s->deleted_at ? 'inactive' : 'active')) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= baseUrl('fees/structure-edit/' . $s->id) ?>" class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" title="Delete" onclick="deleteStructure(<?= $s->id ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No fee structures found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" style="display:none">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<script>
function deleteStructure(id) {
    if (confirm('Are you sure you want to delete this fee structure?')) {
        const form = document.getElementById('deleteForm');
        form.action = '<?= baseUrl('fees/structure-delete/') ?>' + id;
        form.submit();
    }
}

$(document).ready(function () {
    $('#structureTable').DataTable({
        paging: false,
        info: false,
        searching: false,
        ordering: true,
        columnDefs: [{ orderable: false, targets: [8] }]
    });
});
</script>
