<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Results: <?= htmlspecialchars($exam->title) ?></h5>
    <div>
        <a href="<?= baseUrl('exams/marksheet/' . $exam->id) ?>" class="btn btn-primary btn-sm" target="_blank">
            <i class="fas fa-file-alt"></i> Marksheet
        </a>
        <a href="<?= baseUrl('exams/show/' . $exam->id) ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold">Select Subject</h6>
    </div>
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= baseUrl('exams/results/' . $exam->id) ?>" class="btn btn-sm <?= !$selectedSubjectId ? 'btn-dark' : 'btn-outline-secondary' ?>">
                All Subjects
            </a>
            <?php foreach ($subjects as $s): ?>
                <a href="<?= baseUrl('exams/results/' . $exam->id . '?subject_id=' . $s->subject_id) ?>"
                   class="btn btn-sm <?= $selectedSubjectId == $s->subject_id ? 'btn-dark' : 'btn-outline-secondary' ?>">
                    <?= htmlspecialchars($s->subject_name) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php if ($selectedSubjectId): ?>
    <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold">Enter Marks</h6>
            <span class="text-muted small">Auto-calculates percentage & grade based on grade system</span>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= baseUrl('exams/result-entry/' . $exam->id . '/' . $selectedSubjectId) ?>">
                <?= $csrf_field ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="resultsTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Roll No</th>
                                <th>Student Name</th>
                                <th>Student ID</th>
                                <th>Marks <small>(Max: <?= (float)$subjects[0]->max_marks ?>)</small></th>
                                <th>Percentage</th>
                                <th>Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($students)): ?>
                                <?php $i = 1; ?>
                                <?php foreach ($students as $st): ?>
                                    <?php
                                    $existingResult = null;
                                    foreach ($results as $r) {
                                        if ($r->student_id == $st->id) {
                                            $existingResult = $r;
                                            break;
                                        }
                                    }
                                    $maxMarks = $subjects[0]->max_marks ?? 100;
                                    $marksVal = $existingResult ? (float)$existingResult->total_marks : '';
                                    $pct = $existingResult && $maxMarks > 0 ? round(($marksVal / $maxMarks) * 100, 2) : 0;
                                    $gradeRow = null;
                                    if ($existingResult && $pct > 0) {
                                        $gradeRow = $this->db->query("SELECT * FROM grade_system WHERE ? BETWEEN min_percentage AND max_percentage LIMIT 1")
                                            ->bind(1, $pct)->single();
                                    }
                                    ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= htmlspecialchars($st->roll_number ?? '-') ?></td>
                                        <td class="fw-semibold"><?= htmlspecialchars($st->first_name . ' ' . $st->last_name) ?></td>
                                        <td><small class="text-muted"><?= htmlspecialchars($st->student_id) ?></small></td>
                                        <td style="min-width: 120px;">
                                            <input type="number" name="marks[<?= $st->id ?>]"
                                                   class="form-control form-control-sm marks-input"
                                                   step="0.5" min="0" max="<?= $maxMarks ?>"
                                                   value="<?= $marksVal !== '' ? $marksVal : '' ?>"
                                                   data-max="<?= $maxMarks ?>"
                                                   data-student="<?= htmlspecialchars($st->first_name . ' ' . $st->last_name) ?>">
                                        </td>
                                        <td class="pct-display fw-bold <?= $pct >= 33 ? 'text-success' : 'text-danger' ?>">
                                            <?= $existingResult ? $pct . '%' : '-' ?>
                                        </td>
                                        <td class="grade-display fw-bold">
                                            <?= $gradeRow ? htmlspecialchars($gradeRow->grade) : ($existingResult ? '-' : '-') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-3">No students found in this class</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (!empty($students)): ?>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Marks
                        </button>
                        <a href="<?= baseUrl('exams/show/' . $exam->id) ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
<?php elseif (!empty($subjects)): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> Select a subject above to enter or view results.
    </div>
<?php else: ?>
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i> No subjects have been added to this exam yet.
        <a href="<?= baseUrl('exams/show/' . $exam->id) ?>" class="alert-link">Add subjects</a> first.
    </div>
<?php endif; ?>

<script>
    $(document).ready(function () {
        const grades = <?= json_encode($grades ?? []) ?>;

        $('.marks-input').on('input', function () {
            const val = parseFloat($(this).val()) || 0;
            const max = parseFloat($(this).data('max')) || 100;
            const pct = max > 0 ? ((val / max) * 100).toFixed(2) : 0;
            const $row = $(this).closest('tr');
            const $pct = $row.find('.pct-display');
            const $grade = $row.find('.grade-display');

            $pct.text(pct + '%');
            $pct.removeClass('text-success text-danger').addClass(pct >= 33 ? 'text-success' : 'text-danger');

            let gradeLabel = '-';
            for (let i = 0; i < grades.length; i++) {
                const g = grades[i];
                if (pct >= g.min_percentage && pct <= g.max_percentage) {
                    gradeLabel = g.grade;
                    break;
                }
            }
            $grade.text(gradeLabel);
        });
    });
</script>
