<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold"><?= isset($exam) ? 'Edit' : 'Create' ?> Exam</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= isset($exam) ? baseUrl('exams/edit/' . $exam->id) : baseUrl('exams/store') ?>" class="row g-3">
            <?= $csrf_field ?>

            <div class="col-md-8">
                <label class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control form-control-sm" required maxlength="300"
                       value="<?= isset($exam) ? htmlspecialchars($exam->title) : old('title') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Exam Type <span class="text-danger">*</span></label>
                <select name="type" class="form-select form-select-sm" required>
                    <option value="">Select Type</option>
                    <option value="unit_test" <?= (isset($exam) && $exam->type === 'unit_test') || old('type') === 'unit_test' ? 'selected' : '' ?>>Unit Test</option>
                    <option value="mid_term" <?= (isset($exam) && $exam->type === 'mid_term') || old('type') === 'mid_term' ? 'selected' : '' ?>>Mid Term</option>
                    <option value="final" <?= (isset($exam) && $exam->type === 'final') || old('type') === 'final' ? 'selected' : '' ?>>Final</option>
                    <option value="quiz" <?= (isset($exam) && $exam->type === 'quiz') || old('type') === 'quiz' ? 'selected' : '' ?>>Quiz</option>
                    <option value="monthly" <?= (isset($exam) && $exam->type === 'monthly') || old('type') === 'monthly' ? 'selected' : '' ?>>Monthly</option>
                    <option value="quarterly" <?= (isset($exam) && $exam->type === 'quarterly') || old('type') === 'quarterly' ? 'selected' : '' ?>>Quarterly</option>
                    <option value="half_yearly" <?= (isset($exam) && $exam->type === 'half_yearly') || old('type') === 'half_yearly' ? 'selected' : '' ?>>Half Yearly</option>
                    <option value="annual" <?= (isset($exam) && $exam->type === 'annual') || old('type') === 'annual' ? 'selected' : '' ?>>Annual</option>
                    <option value="entrance" <?= (isset($exam) && $exam->type === 'entrance') || old('type') === 'entrance' ? 'selected' : '' ?>>Entrance</option>
                    <option value="other" <?= (isset($exam) && $exam->type === 'other') || old('type') === 'other' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Class <span class="text-danger">*</span></label>
                <select name="class_id" class="form-select form-select-sm" required>
                    <option value="">Select Class</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c->id ?>" <?= (isset($exam) && $exam->class_id == $c->id) || old('class_id') == $c->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Academic Year</label>
                <select name="academic_year_id" class="form-select form-select-sm">
                    <?php foreach ($academicYears as $ay): ?>
                        <option value="<?= $ay->id ?>" <?= (isset($exam) && $exam->academic_year_id == $ay->id) || $ay->is_current ? 'selected' : '' ?>>
                            <?= htmlspecialchars($ay->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Exam Date <span class="text-danger">*</span></label>
                <input type="date" name="exam_date" class="form-control form-control-sm" required
                       value="<?= isset($exam) ? $exam->exam_date : old('exam_date') ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label">Start Time <span class="text-danger">*</span></label>
                <input type="time" name="start_time" class="form-control form-control-sm" required
                       value="<?= isset($exam) ? $exam->start_time : old('start_time') ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label">End Time <span class="text-danger">*</span></label>
                <input type="time" name="end_time" class="form-control form-control-sm" required
                       value="<?= isset($exam) ? $exam->end_time : old('end_time') ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label">Room</label>
                <input type="text" name="room" class="form-control form-control-sm"
                       value="<?= isset($exam) ? htmlspecialchars($exam->room ?? '') : old('room') ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label">Max Marks <span class="text-danger">*</span></label>
                <input type="number" name="max_marks" class="form-control form-control-sm" step="0.5" min="1" required
                       value="<?= isset($exam) ? (float)$exam->max_marks : old('max_marks', 100) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label">Pass Marks <span class="text-danger">*</span></label>
                <input type="number" name="pass_marks" class="form-control form-control-sm" step="0.5" min="0" required
                       value="<?= isset($exam) ? (float)$exam->pass_marks : old('pass_marks', 33) ?>">
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control form-control-sm" rows="4"><?= isset($exam) ? htmlspecialchars($exam->description ?? '') : old('description') ?></textarea>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= isset($exam) ? 'Update' : 'Create' ?> Exam
                </button>
                <a href="<?= baseUrl('exams') ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
