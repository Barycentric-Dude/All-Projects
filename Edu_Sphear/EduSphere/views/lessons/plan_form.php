<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold"><?= isset($plan) ? 'Edit' : 'Create' ?> Lesson Plan</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= isset($plan) ? baseUrl('lessons/plan-edit/' . $plan->id) : baseUrl('lessons/plan-store') ?>" class="row g-3">
            <?= $csrf_field ?>

            <div class="col-md-6">
                <label class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control form-control-sm" required maxlength="200"
                       value="<?= isset($plan) ? htmlspecialchars($plan->title) : old('title') ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label">Subject <span class="text-danger">*</span></label>
                <select name="subject_id" class="form-select form-select-sm" id="planSubject" required>
                    <option value="">Select Subject</option>
                    <?php foreach ($subjects as $s): ?>
                        <option value="<?= $s->id ?>" <?= (isset($plan) && $plan->subject_id == $s->id) || old('subject_id') == $s->id ? 'selected' : '' ?>><?= htmlspecialchars($s->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Class <span class="text-danger">*</span></label>
                <select name="class_id" class="form-select form-select-sm" id="planClass" required>
                    <option value="">Select Class</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c->id ?>" <?= (isset($plan) && $plan->class_id == $c->id) || old('class_id') == $c->id ? 'selected' : '' ?>><?= htmlspecialchars($c->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Chapter</label>
                <select name="chapter_id" class="form-select form-select-sm" id="planChapter">
                    <option value="">Select Chapter</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Planned Date <span class="text-danger">*</span></label>
                <input type="date" name="planned_date" class="form-control form-control-sm" required
                       value="<?= isset($plan) ? $plan->planned_date : old('planned_date') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select form-select-sm" required>
                    <option value="draft" <?= (isset($plan) && $plan->status === 'draft') || old('status') === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= (isset($plan) && $plan->status === 'published') || old('status') === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="completed" <?= (isset($plan) && $plan->status === 'completed') || old('status') === 'completed' ? 'selected' : '' ?>>Completed</option>
                </select>
            </div>

            <div class="col-md-12">
                <label class="form-label">Objectives</label>
                <textarea name="objectives" class="form-control form-control-sm" rows="4"><?= isset($plan) ? htmlspecialchars($plan->objectives ?? '') : old('objectives') ?></textarea>
            </div>

            <div class="col-md-12">
                <label class="form-label">Materials / Resources</label>
                <textarea name="materials" class="form-control form-control-sm" rows="3"><?= isset($plan) ? htmlspecialchars($plan->materials ?? '') : old('materials') ?></textarea>
            </div>

            <div class="col-md-12">
                <label class="form-label">Activities</label>
                <textarea name="activities" class="form-control form-control-sm" rows="4"><?= isset($plan) ? htmlspecialchars($plan->activities ?? '') : old('activities') ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Assessment Method</label>
                <textarea name="assessment_method" class="form-control form-control-sm" rows="3"><?= isset($plan) ? htmlspecialchars($plan->assessment_method ?? '') : old('assessment_method') ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control form-control-sm" rows="3"><?= isset($plan) ? htmlspecialchars($plan->notes ?? '') : old('notes') ?></textarea>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= isset($plan) ? 'Update' : 'Create' ?> Lesson Plan
                </button>
                <a href="<?= baseUrl('lessons/plans') ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function () {
        const chapters = <?= json_encode($this->db->query("SELECT id, name, subject_id FROM chapters WHERE deleted_at IS NULL ORDER BY chapter_number")->resultSet()) ?>;

        function loadChapters(subjectId, selected) {
            const $chapter = $('#planChapter');
            $chapter.html('<option value="">Select Chapter</option>');
            if (subjectId) {
                chapters.filter(function (ch) { return ch.subject_id == subjectId; }).forEach(function (ch) {
                    $chapter.append('<option value="' + ch.id + '" ' + (ch.id == selected ? 'selected' : '') + '>' + $('<div>').text(ch.name).html() + '</option>');
                });
            }
        }

        $('#planSubject').change(function () {
            loadChapters($(this).val(), '');
        });

        loadChapters($('#planSubject').val(), '<?= isset($plan) ? $plan->chapter_id : old('chapter_id') ?>');
    });
</script>
