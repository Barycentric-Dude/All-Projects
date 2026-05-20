<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= htmlspecialchars($assignment->title) ?></h5>
    <div>
        <?php if ($assignment->file_path): ?>
            <a href="<?= baseUrl('assignments/download/' . $assignment->id) ?>" class="btn btn-success btn-sm">
                <i class="fas fa-download"></i> Download Assignment
            </a>
        <?php endif; ?>
        <?php if (isAdmin() || isTeacher()): ?>
            <a href="<?= baseUrl('assignments/edit/' . $assignment->id) ?>" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
        <?php endif; ?>
        <a href="<?= baseUrl('assignments') ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Assignment Details</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <th class="text-muted" style="width: 140px;">Subject:</th>
                        <td class="fw-semibold"><?= htmlspecialchars($assignment->subject_name ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Class:</th>
                        <td><?= htmlspecialchars($assignment->class_name ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Type:</th>
                        <td><span class="badge bg-info"><?= ucfirst($assignment->assignment_type) ?></span></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Due Date:</th>
                        <td class="<?= strtotime($assignment->due_date) < strtotime(date('Y-m-d')) ? 'text-danger fw-bold' : '' ?>">
                            <?= formatDate($assignment->due_date) ?>
                            <?= strtotime($assignment->due_date) < strtotime(date('Y-m-d')) ? '<span class="badge bg-danger ms-2">Overdue</span>' : '' ?>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Max Marks:</th>
                        <td class="fw-bold"><?= (int)$assignment->max_marks ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Created By:</th>
                        <td><?= htmlspecialchars($assignment->teacher_name ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Total Students:</th>
                        <td><?= (int)$totalStudents ?></td>
                    </tr>
                </table>

                <?php if ($assignment->description): ?>
                    <hr>
                    <h6 class="fw-bold">Description</h6>
                    <div class="p-3 bg-light rounded"><?= nl2br(htmlspecialchars($assignment->description)) ?></div>
                <?php endif; ?>

                <?php if ($assignment->file_name): ?>
                    <hr>
                    <h6 class="fw-bold">Attachment</h6>
                    <a href="<?= baseUrl('assignments/download/' . $assignment->id) ?>" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-paperclip"></i> <?= htmlspecialchars($assignment->file_name) ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Summary</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Submissions:</span>
                    <span class="fw-bold"><?= count($submissions) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Students:</span>
                    <span class="fw-bold"><?= (int)$totalStudents ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Submission Rate:</span>
                    <span class="fw-bold <?= $totalStudents > 0 ? (count($submissions) / $totalStudents * 100 >= 75 ? 'text-success' : 'text-warning') : '' ?>">
                        <?= $totalStudents > 0 ? round((count($submissions) / $totalStudents) * 100) : 0 ?>%
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!isStudent()): ?>
    <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold">Submissions (<?= count($submissions) ?>)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="submissionsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Student</th>
                            <th>Submitted Date</th>
                            <th>Status</th>
                            <th>Marks</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($submissions)): ?>
                            <?php foreach ($submissions as $sub): ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($sub->student_name ?? 'Unknown') ?></td>
                                    <td><?= formatDateTime($sub->submitted_at) ?></td>
                                    <td>
                                        <?php if ($sub->status === 'graded'): ?>
                                            <span class="badge bg-success">Graded</span>
                                        <?php elseif ($sub->status === 'submitted'): ?>
                                            <span class="badge bg-warning">Submitted</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary"><?= ucfirst($sub->status) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold">
                                        <?php if ($sub->marks_obtained !== null): ?>
                                            <?= (float)$sub->marks_obtained ?> / <?= (int)$assignment->max_marks ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?= baseUrl('assignments/grade/' . $sub->id) ?>" class="btn btn-sm btn-primary" title="<?= $sub->status === 'graded' ? 'Regrade' : 'Grade' ?>">
                                            <i class="fas fa-<?= $sub->status === 'graded' ? 'edit' : 'check-circle' ?>"></i>
                                            <?= $sub->status === 'graded' ? 'Regrade' : 'Grade' ?>
                                        </a>
                                        <?php if ($sub->file_path): ?>
                                            <a href="<?= baseUrl('uploads/submissions/' . basename($sub->file_path)) ?>" class="btn btn-sm btn-outline-secondary" title="Download" target="_blank">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">No submissions yet</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            $('#submissionsTable').DataTable({
                ordering: true,
                pageLength: 25,
                language: { lengthMenu: "Show _MENU_ entries" }
            });
        });
    </script>
<?php endif; ?>
