<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold"><?= isset($assignment) ? 'Edit' : 'Create' ?> Assignment</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= isset($assignment) ? baseUrl('assignments/edit/' . $assignment->id) : baseUrl('assignments/store') ?>" class="row g-3" enctype="multipart/form-data">
            <?= $csrf_field ?>

            <div class="col-md-8">
                <label class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control form-control-sm" required maxlength="200"
                       value="<?= isset($assignment) ? htmlspecialchars($assignment->title) : old('title') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Assignment Type <span class="text-danger">*</span></label>
                <select name="assignment_type" class="form-select form-select-sm" required>
                    <option value="">Select Type</option>
                    <option value="homework" <?= (isset($assignment) && $assignment->assignment_type === 'homework') || old('assignment_type') === 'homework' ? 'selected' : '' ?>>Homework</option>
                    <option value="classwork" <?= (isset($assignment) && $assignment->assignment_type === 'classwork') || old('assignment_type') === 'classwork' ? 'selected' : '' ?>>Classwork</option>
                    <option value="project" <?= (isset($assignment) && $assignment->assignment_type === 'project') || old('assignment_type') === 'project' ? 'selected' : '' ?>>Project</option>
                    <option value="quiz" <?= (isset($assignment) && $assignment->assignment_type === 'quiz') || old('assignment_type') === 'quiz' ? 'selected' : '' ?>>Quiz</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Class <span class="text-danger">*</span></label>
                <select name="class_id" class="form-select form-select-sm" id="assignClass" required>
                    <option value="">Select Class</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c->id ?>" <?= (isset($assignment) && $assignment->class_id == $c->id) || old('class_id') == $c->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Subject <span class="text-danger">*</span></label>
                <select name="subject_id" class="form-select form-select-sm" id="assignSubject" required>
                    <option value="">Select Subject</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Due Date <span class="text-danger">*</span></label>
                <input type="date" name="due_date" class="form-control form-control-sm" required
                       value="<?= isset($assignment) ? $assignment->due_date : old('due_date') ?>">
            </div>

            <div class="col-md-2">
                <label class="form-label">Max Marks <span class="text-danger">*</span></label>
                <input type="number" name="max_marks" class="form-control form-control-sm" min="1" max="1000" required
                       value="<?= isset($assignment) ? (int)$assignment->max_marks : old('max_marks', 100) ?>">
            </div>

            <div class="col-md-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control form-control-sm" rows="5"><?= isset($assignment) ? htmlspecialchars($assignment->description ?? '') : old('description') ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Attachment File</label>
                <input type="file" name="assignment_file" class="form-control form-control-sm">
                <?php if (isset($assignment) && $assignment->file_name): ?>
                    <small class="text-muted">Current file: <?= htmlspecialchars($assignment->file_name) ?></small>
                <?php endif; ?>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= isset($assignment) ? 'Update' : 'Create' ?> Assignment
                </button>
                <a href="<?= baseUrl('assignments') ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function () {
        const subjects = <?= json_encode($this->db->query("SELECT id, name, class_id FROM subjects WHERE deleted_at IS NULL ORDER BY name")->resultSet()) ?>;

        function loadSubjects(classId, selected) {
            const $subject = $('#assignSubject');
            $subject.html('<option value="">Select Subject</option>');
            if (classId) {
                subjects.filter(function (s) { return s.class_id == classId; }).forEach(function (s) {
                    $subject.append('<option value="' + s.id + '" ' + (s.id == selected ? 'selected' : '') + '>' + $('<div>').text(s.name).html() + '</option>');
                });
            }
        }

        $('#assignClass').change(function () {
            loadSubjects($(this).val(), '');
        });

        loadSubjects($('#assignClass').val(), '<?= isset($assignment) ? $assignment->subject_id : old('subject_id') ?>');
    });
</script>
