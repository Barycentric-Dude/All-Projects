<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Subject Form' ?></h5>
    <a href="<?= baseUrl('academics/subjects') ?>" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Back to Subjects
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= baseUrl(isset($subject) ? 'academics/subject-edit/' . $subject->id : 'academics/subject-create') ?>">
            <?= $csrf_field ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Subject Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required
                           value="<?= htmlspecialchars($data['name'] ?? $subject->name ?? '') ?>"
                           placeholder="e.g. Mathematics">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Code <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control" required
                           value="<?= htmlspecialchars($data['code'] ?? $subject->code ?? '') ?>"
                           placeholder="e.g. MATH-101">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Class <span class="text-danger">*</span></label>
                    <select name="class_id" class="form-select" required>
                        <option value="">Select Class</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= $c->id ?>" <?= (($data['class_id'] ?? $subject->class_id ?? '') == $c->id) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Type <span class="text-danger">*</span></label>
                    <select name="type" class="form-select" required>
                        <option value="">Select Type</option>
                        <option value="core" <?= (($data['type'] ?? $subject->type ?? '') == 'core') ? 'selected' : '' ?>>Core</option>
                        <option value="elective" <?= (($data['type'] ?? $subject->type ?? '') == 'elective') ? 'selected' : '' ?>>Elective</option>
                        <option value="language" <?= (($data['type'] ?? $subject->type ?? '') == 'language') ? 'selected' : '' ?>>Language</option>
                        <option value="practical" <?= (($data['type'] ?? $subject->type ?? '') == 'practical') ? 'selected' : '' ?>>Practical</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Total Marks <span class="text-danger">*</span></label>
                    <input type="number" name="total_marks" class="form-control" required min="0" max="1000"
                           value="<?= htmlspecialchars($data['total_marks'] ?? $subject->total_marks ?? '100') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Pass Marks <span class="text-danger">*</span></label>
                    <input type="number" name="pass_marks" class="form-control" required min="0" max="1000"
                           value="<?= htmlspecialchars($data['pass_marks'] ?? $subject->pass_marks ?? '33') ?>">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2"
                              placeholder="Optional subject description"><?= htmlspecialchars($data['description'] ?? $subject->description ?? '') ?></textarea>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= isset($subject) ? 'Update' : 'Create' ?> Subject
                </button>
                <a href="<?= baseUrl('academics/subjects') ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
