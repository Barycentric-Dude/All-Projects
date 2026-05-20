<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Syllabus Tracking' ?></h5>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?= baseUrl('lessons/syllabus') ?>" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="teacher_id" class="form-select form-select-sm">
                    <option value="">All Teachers</option>
                    <?php foreach ($teachers as $t): ?>
                        <option value="<?= $t->id ?>" <?= ($teacherId ?? '') == $t->id ? 'selected' : '' ?>><?= htmlspecialchars($t->full_name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="subject_id" class="form-select form-select-sm">
                    <option value="">All Subjects</option>
                    <?php foreach ($subjects as $s): ?>
                        <option value="<?= $s->id ?>" <?= ($subjectId ?? '') == $s->id ? 'selected' : '' ?>><?= htmlspecialchars($s->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="class_id" class="form-select form-select-sm">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c->id ?>" <?= ($classId ?? '') == $c->id ? 'selected' : '' ?>><?= htmlspecialchars($c->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <a href="<?= baseUrl('lessons/syllabus') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="syllabusTable">
                <thead class="table-light">
                    <tr>
                        <th>Teacher</th>
                        <th>Subject</th>
                        <th>Class</th>
                        <th>Chapter</th>
                        <th>Status</th>
                        <th>Start Date</th>
                        <th>Completion Date</th>
                        <th>Hours Spent</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($syllabus)): ?>
                        <?php foreach ($syllabus as $sc): ?>
                            <tr>
                                <td><?= htmlspecialchars($sc->teacher_name ?? '-') ?></td>
                                <td><?= htmlspecialchars($sc->subject_name ?? '-') ?> (<?= htmlspecialchars($sc->subject_code ?? '') ?>)</td>
                                <td><?= htmlspecialchars($sc->class_name ?? '-') ?></td>
                                <td>
                                    <span class="fw-semibold">Ch. <?= (int)$sc->chapter_number ?>:</span>
                                    <?= htmlspecialchars($sc->chapter_name) ?>
                                    <?php if ($sc->estimated_hours): ?>
                                        <br><small class="text-muted">Est. <?= (int)$sc->estimated_hours ?> hrs</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($sc->status === 'not_started' || !$sc->status): ?>
                                        <span class="badge bg-secondary">Not Started</span>
                                    <?php elseif ($sc->status === 'in_progress'): ?>
                                        <span class="badge bg-warning text-dark">In Progress</span>
                                    <?php elseif ($sc->status === 'completed'): ?>
                                        <span class="badge bg-success">Completed</span>
                                    <?php elseif ($sc->status === 'revised'): ?>
                                        <span class="badge bg-primary">Revised</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $sc->start_date ? formatDate($sc->start_date) : '-' ?></td>
                                <td><?= $sc->completion_date ? formatDate($sc->completion_date) : '-' ?></td>
                                <td><?= $sc->hours_spent ? (int)$sc->hours_spent . ' hrs' : '-' ?></td>
                                <td>
                                    <?php if ($sc->notes): ?>
                                        <span title="<?= htmlspecialchars($sc->notes) ?>"><?= htmlspecialchars(mb_substr($sc->notes, 0, 50)) ?><?= mb_strlen($sc->notes) > 50 ? '...' : '' ?></span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-3">No syllabus records found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#syllabusTable').DataTable({
            ordering: true,
            pageLength: 25,
            searching: false,
            language: { lengthMenu: "Show _MENU_ entries" }
        });
    });
</script>
