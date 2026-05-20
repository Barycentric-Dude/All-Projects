<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= htmlspecialchars($exam->title) ?></h5>
    <div>
        <?php if (!$exam->is_published): ?>
            <a href="<?= baseUrl('exams/edit/' . $exam->id) ?>" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form method="POST" action="<?= baseUrl('exams/publish-results/' . $exam->id) ?>" style="display:inline;">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Publish results? Students will be able to view them.')">
                    <i class="fas fa-check-circle"></i> Publish Results
                </button>
            </form>
        <?php else: ?>
            <span class="badge bg-success fs-6 me-2">Published</span>
        <?php endif; ?>
        <a href="<?= baseUrl('exams/marksheet/' . $exam->id) ?>" class="btn btn-primary btn-sm" target="_blank">
            <i class="fas fa-file-alt"></i> Marksheet
        </a>
        <a href="<?= baseUrl('exams') ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Exam Details</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <th class="text-muted">Type:</th>
                        <td><span class="badge bg-info"><?= ucwords(str_replace('_', ' ', $exam->type)) ?></span></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Class:</th>
                        <td class="fw-semibold"><?= htmlspecialchars($exam->class_name ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Academic Year:</th>
                        <td><?= htmlspecialchars($exam->academic_year_name ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Exam Date:</th>
                        <td class="fw-bold"><?= formatDate($exam->exam_date) ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Time:</th>
                        <td>
                            <?= $exam->start_time ? date('h:i A', strtotime($exam->start_time)) : '-' ?>
                            to
                            <?= $exam->end_time ? date('h:i A', strtotime($exam->end_time)) : '-' ?>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Duration:</th>
                        <td><?= $exam->duration_minutes ? $exam->duration_minutes . ' min' : '-' ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Room:</th>
                        <td><?= htmlspecialchars($exam->room ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Max Marks:</th>
                        <td class="fw-bold"><?= (float)$exam->max_marks ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Pass Marks:</th>
                        <td class="fw-bold"><?= (float)$exam->pass_marks ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Created By:</th>
                        <td><?= htmlspecialchars($exam->created_by_name ?? '-') ?></td>
                    </tr>
                </table>

                <?php if ($exam->description): ?>
                    <hr>
                    <h6 class="fw-bold">Description</h6>
                    <p class="mb-0"><?= nl2br(htmlspecialchars($exam->description)) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold">Subjects (<?= count($subjects) ?>)</h6>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
                    <i class="fas fa-plus"></i> Add Subject
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Marks</th>
                                <th>Pass Marks</th>
                                <th>Room</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($subjects)): ?>
                                <?php foreach ($subjects as $s): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= htmlspecialchars($s->subject_name ?? '-') ?></td>
                                        <td><?= formatDate($s->exam_date ?? $exam->exam_date) ?></td>
                                        <td>
                                            <?php if ($s->start_time): ?>
                                                <?= date('h:i A', strtotime($s->start_time)) ?> - <?= date('h:i A', strtotime($s->end_time)) ?>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-bold"><?= (float)$s->max_marks ?></td>
                                        <td><?= (float)$s->pass_marks ?></td>
                                        <td><?= htmlspecialchars($s->room ?? '-') ?></td>
                                        <td>
                                            <a href="<?= baseUrl('exams/result-entry/' . $exam->id . '/' . $s->subject_id) ?>" class="btn btn-sm btn-success" title="Enter Results">
                                                <i class="fas fa-tasks"></i> Results
                                            </a>
                                            <form method="POST" action="<?= baseUrl('exams/remove-subject/' . $exam->id . '/' . $s->subject_id) ?>" style="display:inline;" onsubmit="return confirm('Remove this subject from exam?')">
                                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" title="Remove">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-3">No subjects added yet</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-body text-center">
                        <h6 class="fw-bold text-muted">Total Students</h6>
                        <h3 class="text-primary"><?= (int)$totalStudents ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-body text-center">
                        <h6 class="fw-bold text-muted">Results Entered</h6>
                        <h3 class="<?= $resultCount > 0 ? 'text-success' : 'text-warning' ?>"><?= (int)$resultCount ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="<?= baseUrl('exams/results/' . $exam->id) ?>" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-chart-bar"></i> View Results
            </a>
            <a href="<?= baseUrl('exams/seating/' . $exam->id) ?>" class="btn btn-outline-info btn-sm">
                <i class="fas fa-chair"></i> Seating Arrangement
            </a>
            <?php if ($totalStudents > 0): ?>
                <a href="<?= baseUrl('exams/hall-ticket/' . $exam->id . '/' . ($students[0]->id ?? 0)) ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-ticket-alt"></i> Hall Ticket
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="modal fade" id="addSubjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= baseUrl('exams/add-subject/' . $exam->id) ?>" class="row g-3 p-3">
                <div class="modal-header">
                    <h5 class="modal-title">Add Subject to Exam</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <?= $csrf_field ?>
                    <div class="mb-3">
                        <label class="form-label">Subject <span class="text-danger">*</span></label>
                        <select name="subject_id" class="form-select form-select-sm" required>
                            <option value="">Select Subject</option>
                            <?php foreach ($subjectsAvailable as $sub): ?>
                                <option value="<?= $sub->id ?>"><?= htmlspecialchars($sub->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Max Marks</label>
                            <input type="number" name="max_marks" class="form-control form-control-sm" step="0.5" value="<?= (float)$exam->max_marks ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Pass Marks</label>
                            <input type="number" name="pass_marks" class="form-control form-control-sm" step="0.5" value="<?= (float)$exam->pass_marks ?>">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add</button>
                </div>
            </form>
        </div>
    </div>
</div>
