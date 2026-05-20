<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold"><?= isset($question) ? 'Edit' : 'Add' ?> Question</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= isset($question) ? baseUrl('questions/edit/' . $question->id) : baseUrl('questions/store') ?>" class="row g-3">
            <?= $csrf_field ?>

            <div class="col-md-4">
                <label class="form-label">Subject <span class="text-danger">*</span></label>
                <select name="subject_id" class="form-select form-select-sm" id="questionSubject" required>
                    <option value="">Select Subject</option>
                    <?php foreach ($subjects as $sub): ?>
                        <option value="<?= $sub->id ?>" <?= (isset($question) && $question->subject_id == $sub->id) || old('subject_id') == $sub->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sub->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Chapter <span class="text-danger">*</span></label>
                <select name="chapter_id" class="form-select form-select-sm" id="questionChapter" required>
                    <option value="">Select Chapter</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Question Type <span class="text-danger">*</span></label>
                <select name="question_type" class="form-select form-select-sm" id="questionType" required>
                    <option value="">Select Type</option>
                    <option value="mcq" <?= (isset($question) && $question->question_type === 'mcq') || old('question_type') === 'mcq' ? 'selected' : '' ?>>MCQ</option>
                    <option value="true_false" <?= (isset($question) && $question->question_type === 'true_false') || old('question_type') === 'true_false' ? 'selected' : '' ?>>True/False</option>
                    <option value="descriptive" <?= (isset($question) && $question->question_type === 'descriptive') || old('question_type') === 'descriptive' ? 'selected' : '' ?>>Descriptive</option>
                    <option value="numerical" <?= (isset($question) && $question->question_type === 'numerical') || old('question_type') === 'numerical' ? 'selected' : '' ?>>Numerical</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Difficulty <span class="text-danger">*</span></label>
                <select name="difficulty" class="form-select form-select-sm" required>
                    <option value="">Select</option>
                    <option value="easy" <?= (isset($question) && $question->difficulty === 'easy') || old('difficulty') === 'easy' ? 'selected' : '' ?>>Easy</option>
                    <option value="medium" <?= (isset($question) && $question->difficulty === 'medium') || old('difficulty') === 'medium' ? 'selected' : '' ?>>Medium</option>
                    <option value="hard" <?= (isset($question) && $question->difficulty === 'hard') || old('difficulty') === 'hard' ? 'selected' : '' ?>>Hard</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Question Text <span class="text-danger">*</span></label>
                <textarea name="question_text" class="form-control form-control-sm" rows="4" required><?= isset($question) ? htmlspecialchars($question->question_text) : old('question_text') ?></textarea>
            </div>

            <div class="row" id="mcqOptions" style="display: none;">
                <div class="col-12"><hr><h6 class="text-primary">MCQ Options</h6></div>
                <?php
                $options = [];
                if (isset($question) && $question->question_type === 'mcq') {
                    $options = json_decode($question->options, true);
                }
                ?>
                <div class="col-md-3">
                    <label class="form-label">Option A</label>
                    <input type="text" name="option_a" class="form-control form-control-sm" value="<?= htmlspecialchars($options['A'] ?? old('option_a')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Option B</label>
                    <input type="text" name="option_b" class="form-control form-control-sm" value="<?= htmlspecialchars($options['B'] ?? old('option_b')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Option C</label>
                    <input type="text" name="option_c" class="form-control form-control-sm" value="<?= htmlspecialchars($options['C'] ?? old('option_c')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Option D</label>
                    <input type="text" name="option_d" class="form-control form-control-sm" value="<?= htmlspecialchars($options['D'] ?? old('option_d')) ?>">
                </div>
                <div class="col-md-3 mt-2">
                    <label class="form-label">Correct Answer</label>
                    <select name="correct_answer" class="form-select form-select-sm">
                        <option value="">Select</option>
                        <option value="A" <?= (isset($question) && $question->correct_answer === 'A') ? 'selected' : '' ?>>A</option>
                        <option value="B" <?= (isset($question) && $question->correct_answer === 'B') ? 'selected' : '' ?>>B</option>
                        <option value="C" <?= (isset($question) && $question->correct_answer === 'C') ? 'selected' : '' ?>>C</option>
                        <option value="D" <?= (isset($question) && $question->correct_answer === 'D') ? 'selected' : '' ?>>D</option>
                    </select>
                </div>
            </div>

            <div class="row" id="trueFalseOptions" style="display: none;">
                <div class="col-12"><hr><h6 class="text-info">True/False</h6></div>
                <div class="col-md-3">
                    <label class="form-label">Correct Answer</label>
                    <select name="correct_answer" class="form-select form-select-sm">
                        <option value="">Select</option>
                        <option value="True" <?= (isset($question) && $question->correct_answer === 'True') ? 'selected' : '' ?>>True</option>
                        <option value="False" <?= (isset($question) && $question->correct_answer === 'False') ? 'selected' : '' ?>>False</option>
                    </select>
                </div>
            </div>

            <div class="row" id="numericalOptions" style="display: none;">
                <div class="col-12"><hr><h6 class="text-warning">Numerical Answer</h6></div>
                <div class="col-md-3">
                    <label class="form-label">Correct Value <span class="text-danger">*</span></label>
                    <input type="number" name="correct_value" class="form-control form-control-sm" step="any"
                           value="<?= isset($question) && $question->question_type === 'numerical' ? htmlspecialchars($question->correct_answer) : old('correct_value') ?>">
                </div>
            </div>

            <div class="row" id="descriptiveOptions" style="display: none;">
                <div class="col-12"><hr><h6 class="text-secondary">Model Answer (Optional)</h6></div>
                <div class="col-12">
                    <textarea name="model_answer" class="form-control form-control-sm" rows="4"><?= isset($question) && $question->question_type === 'descriptive' ? htmlspecialchars($question->correct_answer) : old('model_answer') ?></textarea>
                </div>
            </div>

            <div class="col-md-3">
                <label class="form-label">Marks <span class="text-danger">*</span></label>
                <input type="number" name="marks" class="form-control form-control-sm" step="0.5" min="0" max="1000" required
                       value="<?= isset($question) ? (float)$question->marks : old('marks', 1) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label">Negative Marks</label>
                <input type="number" name="negative_marks" class="form-control form-control-sm" step="0.5" min="0" max="1000"
                       value="<?= isset($question) ? (float)$question->negative_marks : old('negative_marks', 0) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Explanation (Optional)</label>
                <textarea name="explanation" class="form-control form-control-sm" rows="2"><?= isset($question) ? htmlspecialchars($question->explanation ?? '') : old('explanation') ?></textarea>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= isset($question) ? 'Update' : 'Save' ?> Question
                </button>
                <a href="<?= baseUrl('questions') ?>" class="btn btn-secondary">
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
            const $chapter = $('#questionChapter');
            $chapter.html('<option value="">Select Chapter</option>');
            if (subjectId) {
                chapters.filter(function (c) { return c.subject_id == subjectId; }).forEach(function (c) {
                    $chapter.append('<option value="' + c.id + '" ' + (c.id == selected ? 'selected' : '') + '>' + $('<div>').text(c.name).html() + '</option>');
                });
            }
        }

        $('#questionSubject').change(function () {
            loadChapters($(this).val(), '');
        });

        loadChapters($('#questionSubject').val(), '<?= isset($question) ? $question->chapter_id : old('chapter_id') ?>');

        function toggleQuestionType(type) {
            $('#mcqOptions, #trueFalseOptions, #numericalOptions, #descriptiveOptions').hide();
            $('[name="correct_answer"]').prop('disabled', true);
            $('[name="correct_value"]').prop('disabled', true);
            $('[name="model_answer"]').prop('disabled', true);
            if (type === 'mcq') {
                $('#mcqOptions').show();
                $('#mcqOptions [name="correct_answer"]').prop('disabled', false);
            } else if (type === 'true_false') {
                $('#trueFalseOptions').show();
                $('#trueFalseOptions [name="correct_answer"]').prop('disabled', false);
            } else if (type === 'numerical') {
                $('#numericalOptions').show();
                $('#numericalOptions [name="correct_value"]').prop('disabled', false);
            } else if (type === 'descriptive') {
                $('#descriptiveOptions').show();
                $('#descriptiveOptions [name="model_answer"]').prop('disabled', false);
            }
        }

        $('#questionType').change(function () {
            toggleQuestionType($(this).val());
        });

        toggleQuestionType($('#questionType').val());
    });
</script>
