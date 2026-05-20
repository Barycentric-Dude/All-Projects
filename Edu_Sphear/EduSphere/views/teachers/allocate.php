<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Subject Allocation</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= baseUrl('teachers/allocationStore') ?>">
                    <?= $csrf_field ?>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Teacher <span class="text-danger">*</span></label>
                            <select name="teacher_id" class="form-select select2" required>
                                <option value="">Select Teacher</option>
                                <?php foreach ($teachers as $teacher): ?>
                                    <option value="<?= $teacher->id ?>" <?= selected($teacher->id, old('teacher_id')) ?>>
                                        <?= $teacher->first_name ?> <?= $teacher->last_name ?> (<?= $teacher->teacher_id ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Class <span class="text-danger">*</span></label>
                            <select name="class_id" class="form-select select2" required>
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?= $class->id ?>" <?= selected($class->id, old('class_id')) ?>><?= $class->name ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Subject <span class="text-danger">*</span></label>
                            <select name="subject_id" class="form-select select2" required>
                                <option value="">Select Subject</option>
                                <?php foreach ($subjects as $subject): ?>
                                    <option value="<?= $subject->id ?>" <?= selected($subject->id, old('subject_id')) ?>>
                                        <?= $subject->name ?> (<?= $subject->code ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Division</label>
                            <select name="division_id" class="form-select select2">
                                <option value="">Select Division</option>
                                <?php foreach ($divisions as $div): ?>
                                    <option value="<?= $div->id ?>" <?= selected($div->id, old('division_id')) ?>><?= $div->name ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check">
                                <input type="checkbox" name="is_class_teacher" class="form-check-input" value="1" id="isClassTeacher">
                                <label class="form-check-label" for="isClassTeacher">Is Class Teacher</label>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-plus"></i> Allocate Subject
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Current Allocations</h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <select id="filterTeacher" class="form-select form-select-sm select2">
                            <option value="">All Teachers</option>
                            <?php foreach ($teachers as $teacher): ?>
                                <option value="<?= $teacher->id ?>"><?= $teacher->first_name ?> <?= $teacher->last_name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover" id="allocationsTable">
                        <thead>
                            <tr>
                                <th>Teacher</th>
                                <th>Subject</th>
                                <th>Class</th>
                                <th>Division</th>
                                <th>Class Teacher</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $allocations = $this->db->query("SELECT ts.*, t.first_name, t.last_name, t.teacher_id, s.name as subject_name, s.code as subject_code, c.name as class_name, d.name as division_name FROM teacher_subjects ts JOIN teachers t ON ts.teacher_id = t.id LEFT JOIN subjects s ON ts.subject_id = s.id LEFT JOIN classes c ON ts.class_id = c.id LEFT JOIN divisions d ON ts.division_id = d.id ORDER BY t.first_name, c.name, d.name, s.name")->resultSet();
                            ?>
                            <?php if (count($allocations) > 0): ?>
                                <?php foreach ($allocations as $alloc): ?>
                                <tr data-teacher-id="<?= $alloc->teacher_id ?>">
                                    <td><?= $alloc->first_name ?> <?= $alloc->last_name ?> <small class="text-muted">(<?= $alloc->teacher_id ?>)</small></td>
                                    <td><?= $alloc->subject_name ?> <small class="text-muted">(<?= $alloc->subject_code ?>)</small></td>
                                    <td><?= $alloc->class_name ?? '-' ?></td>
                                    <td><?= $alloc->division_name ?? '-' ?></td>
                                    <td><?= $alloc->is_class_teacher ? '<span class="badge bg-success"><i class="fas fa-check"></i></span>' : '-' ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-danger" onclick="removeAllocation(<?= $alloc->id ?>)"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">No allocations yet</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="removeForm" method="POST" style="display:none">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<script>
$(document).ready(function () {
    $('.select2').select2({ theme: 'bootstrap-5' });

    $('#filterTeacher').select2({ theme: 'bootstrap-5' }).on('change', function () {
        const val = $(this).val();
        $('#allocationsTable tbody tr').each(function () {
            if (!val || $(this).data('teacher-id') == val) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    $('#allocationsTable').DataTable({
        paging: false,
        info: false,
        searching: false,
        ordering: true,
        columnDefs: [
            { orderable: false, targets: [5] }
        ]
    });
});

function removeAllocation(id) {
    if (confirm('Remove this subject allocation?')) {
        const form = document.getElementById('removeForm');
        form.action = '<?= baseUrl('teachers/removeAllocation/') ?>' + id;
        form.submit();
    }
}
</script>
