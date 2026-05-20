<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Grade Submission</h5>
    <div>
        <a href="<?= baseUrl('assignments/show/' . $submission->assignment_id) ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Back to Assignment
        </a>
        <a href="<?= baseUrl('assignments') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-list"></i> All Assignments
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Student Information</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <th class="text-muted" style="width: 120px;">Student:</th>
                        <td class="fw-semibold"><?= htmlspecialchars($submission->student_name) ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Email:</th>
                        <td><?= htmlspecialchars($submission->student_email ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Assignment:</th>
                        <td><?= htmlspecialchars($submission->assignment_title) ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Submitted:</th>
                        <td><?= formatDateTime($submission->submitted_at) ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Max Marks:</th>
                        <td class="fw-bold"><?= (int)$submission->max_marks ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status:</th>
                        <td>
                            <?php if ($submission->status === 'graded'): ?>
                                <span class="badge bg-success">Graded</span>
                            <?php else: ?>
                                <span class="badge bg-warning">Submitted</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Submission Content</h6>
            </div>
            <div class="card-body">
                <?php if ($submission->submission_text): ?>
                    <div class="p-3 bg-light rounded mb-3">
                        <h6 class="fw-bold text-muted small">Text Submission:</h6>
                        <div><?= nl2br(htmlspecialchars($submission->submission_text)) ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($submission->file_path): ?>
                    <div class="mb-3">
                        <h6 class="fw-bold text-muted small">File Submission:</h6>
                        <a href="<?= baseUrl($submission->file_path) ?>" class="btn btn-outline-primary btn-sm" target="_blank">
                            <i class="fas fa-file"></i> <?= htmlspecialchars($submission->file_name ?? 'View File') ?>
                        </a>
                    </div>
                <?php endif; ?>

                <?php if (!$submission->submission_text && !$submission->file_path): ?>
                    <p class="text-muted text-center py-3">No submission content provided</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold"><?= $submission->status === 'graded' ? 'Update' : 'Add' ?> Grade</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= baseUrl('assignments/grade/' . $submission->id) ?>">
                    <?= $csrf_field ?>

                    <div class="mb-3">
                        <label class="form-label">Marks Obtained <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="marks_obtained" class="form-control" step="0.5" min="0"
                                   max="<?= (int)$submission->max_marks ?>" required
                                   value="<?= $submission->marks_obtained !== null ? (float)$submission->marks_obtained : old('marks_obtained') ?>">
                            <span class="input-group-text">/ <?= (int)$submission->max_marks ?></span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Feedback</label>
                        <textarea name="feedback" class="form-control" rows="4" placeholder="Provide feedback to the student..."><?= htmlspecialchars($submission->feedback ?? '') ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> <?= $submission->status === 'graded' ? 'Update Grade' : 'Submit Grade' ?>
                        </button>
                        <a href="<?= baseUrl('assignments/show/' . $submission->assignment_id) ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
