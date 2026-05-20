<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Grade System</h5>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addGradeModal">
        <i class="fas fa-plus"></i> Add Grade
    </button>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="gradesTable">
                <thead class="table-light">
                    <tr>
                        <th>Grade</th>
                        <th>Min %</th>
                        <th>Max %</th>
                        <th>Grade Point</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($grades)): ?>
                        <?php foreach ($grades as $g): ?>
                            <tr>
                                <td class="fw-bold text-center"><span class="badge bg-dark fs-6"><?= htmlspecialchars($g->grade) ?></span></td>
                                <td><?= (float)$g->min_percentage ?>%</td>
                                <td><?= (float)$g->max_percentage ?>%</td>
                                <td class="fw-bold text-center"><?= (float)$g->grade_point ?></td>
                                <td><?= htmlspecialchars($g->description ?? '-') ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning btn-edit-grade"
                                            data-id="<?= $g->id ?>"
                                            data-grade="<?= htmlspecialchars($g->grade) ?>"
                                            data-min="<?= (float)$g->min_percentage ?>"
                                            data-max="<?= (float)$g->max_percentage ?>"
                                            data-point="<?= (float)$g->grade_point ?>"
                                            data-desc="<?= htmlspecialchars($g->description ?? '') ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete-grade" data-id="<?= $g->id ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">No grade definitions found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addGradeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= baseUrl('exams/grade-system') ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Add Grade</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <?= $csrf_field ?>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Grade <span class="text-danger">*</span></label>
                            <input type="text" name="grade" class="form-control form-control-sm" required maxlength="10" placeholder="e.g., A+">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Min % <span class="text-danger">*</span></label>
                            <input type="number" name="min_percentage" class="form-control form-control-sm" required step="0.01" min="0" max="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Max % <span class="text-danger">*</span></label>
                            <input type="number" name="max_percentage" class="form-control form-control-sm" required step="0.01" min="0" max="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Grade Point <span class="text-danger">*</span></label>
                            <input type="number" name="grade_point" class="form-control form-control-sm" required step="0.5" min="0" max="10">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Description</label>
                            <input type="text" name="description" class="form-control form-control-sm" placeholder="Optional">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editGradeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="editGradeForm">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Grade</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <?= $csrf_field ?>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Grade <span class="text-danger">*</span></label>
                            <input type="text" name="grade" id="edit_grade" class="form-control form-control-sm" required maxlength="10">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Min % <span class="text-danger">*</span></label>
                            <input type="number" name="min_percentage" id="edit_min" class="form-control form-control-sm" required step="0.01" min="0" max="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Max % <span class="text-danger">*</span></label>
                            <input type="number" name="max_percentage" id="edit_max" class="form-control form-control-sm" required step="0.01" min="0" max="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Grade Point <span class="text-danger">*</span></label>
                            <input type="number" name="grade_point" id="edit_point" class="form-control form-control-sm" required step="0.5" min="0" max="10">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Description</label>
                            <input type="text" name="description" id="edit_desc" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="deleteGradeForm" method="POST" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<script>
    $(document).ready(function () {
        $('#gradesTable').DataTable({
            ordering: true,
            pageLength: 25,
            searching: true,
            language: { lengthMenu: "Show _MENU_ entries" }
        });

        $(document).on('click', '.btn-edit-grade', function () {
            const $btn = $(this);
            $('#edit_grade').val($btn.data('grade'));
            $('#edit_min').val($btn.data('min'));
            $('#edit_max').val($btn.data('max'));
            $('#edit_point').val($btn.data('point'));
            $('#edit_desc').val($btn.data('desc'));
            $('#editGradeForm').attr('action', '<?= baseUrl('exams/grade-system-edit/') ?>' + $btn.data('id'));
            $('#editGradeModal').modal('show');
        });

        $(document).on('click', '.btn-delete-grade', function () {
            if (confirm('Delete this grade definition?')) {
                const form = $('#deleteGradeForm');
                form.attr('action', '<?= baseUrl('exams/grade-system-delete/') ?>' + $(this).data('id'));
                form.submit();
            }
        });
    });
</script>
