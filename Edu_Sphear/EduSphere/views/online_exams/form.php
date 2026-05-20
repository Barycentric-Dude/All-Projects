<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold"><?= isset($exam) ? 'Edit' : 'Create' ?> Online Exam</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= isset($exam) ? baseUrl('online-exams/edit/' . $exam->id) : baseUrl('online-exams/store') ?>" class="row g-3">
            <?= $csrf_field ?>

            <div class="col-md-8">
                <label class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control form-control-sm" required maxlength="300"
                       value="<?= isset($exam) ? htmlspecialchars($exam->title) : old('title') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Duration (Minutes) <span class="text-danger">*</span></label>
                <input type="number" name="duration_minutes" class="form-control form-control-sm" required min="1" max="600"
                       value="<?= isset($exam) ? (int)$exam->duration_minutes : old('duration_minutes', 60) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Max Marks <span class="text-danger">*</span></label>
                <input type="number" name="max_marks" class="form-control form-control-sm" step="0.5" min="1" required
                       value="<?= isset($exam) ? (float)$exam->max_marks : old('max_marks', 100) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Pass Marks <span class="text-danger">*</span></label>
                <input type="number" name="pass_marks" class="form-control form-control-sm" step="0.5" min="0" required
                       value="<?= isset($exam) ? (float)$exam->pass_marks : old('pass_marks', 33) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Valid From <span class="text-danger">*</span></label>
                <input type="datetime-local" name="valid_from" class="form-control form-control-sm" required
                       value="<?= isset($exam) ? str_replace(' ', 'T', $exam->valid_from) : old('valid_from') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Valid To <span class="text-danger">*</span></label>
                <input type="datetime-local" name="valid_to" class="form-control form-control-sm" required
                       value="<?= isset($exam) ? str_replace(' ', 'T', $exam->valid_to) : old('valid_to') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Random Question Count</label>
                <input type="number" name="random_question_count" class="form-control form-control-sm" min="0"
                       value="<?= isset($exam) ? (int)$exam->random_question_count : old('random_question_count') ?>">
                <small class="text-muted">0 = all questions</small>
            </div>

            <div class="col-12">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-check">
                            <input type="checkbox" name="shuffle_questions" class="form-check-input" value="1" id="sq" <?= (isset($exam) && $exam->shuffle_questions) || old('shuffle_questions') ? 'checked' : '' ?>>
                            <label class="form-check-label" for="sq">Shuffle Questions</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-check">
                            <input type="checkbox" name="shuffle_options" class="form-check-input" value="1" id="so" <?= (isset($exam) && $exam->shuffle_options) || old('shuffle_options') ? 'checked' : '' ?>>
                            <label class="form-check-label" for="so">Shuffle Options</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-check">
                            <input type="checkbox" name="allow_review" class="form-check-input" value="1" id="ar" <?= (isset($exam) && $exam->allow_review) || old('allow_review') ? 'checked' : '' ?>>
                            <label class="form-check-label" for="ar">Allow Review</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-check">
                            <input type="checkbox" name="show_result" class="form-check-input" value="1" id="sr" <?= (isset($exam) && $exam->show_result) || old('show_result') ? 'checked' : '' ?>>
                            <label class="form-check-label" for="sr">Show Result Immediately</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-check">
                            <input type="checkbox" name="negative_marking" class="form-check-input" value="1" id="nm" <?= (isset($exam) && $exam->negative_marking) || old('negative_marking') ? 'checked' : '' ?>>
                            <label class="form-check-label" for="nm">Negative Marking</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control form-control-sm" rows="3"><?= isset($exam) ? htmlspecialchars($exam->description ?? '') : old('description') ?></textarea>
            </div>

            <div class="col-12">
                <hr>
                <h6 class="fw-bold text-primary">Select Questions from Question Bank</h6>
                <div class="row g-2 mb-2">
                    <div class="col-md-4">
                        <select id="qbSubject" class="form-select form-select-sm">
                            <option value="">All Subjects</option>
                            <?php foreach ($subjects as $sub): ?>
                                <option value="<?= $sub->id ?>"><?= htmlspecialchars($sub->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select id="qbChapter" class="form-select form-select-sm">
                            <option value="">All Chapters</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-outline-primary btn-sm" id="loadQuestionsBtn">
                            <i class="fas fa-search"></i> Load Questions
                        </button>
                    </div>
                </div>
                <div id="questionList" class="border rounded p-2 mb-2" style="max-height: 300px; overflow-y: auto;">
                    <p class="text-muted text-center mb-0">Select filters and click Load Questions</p>
                </div>
                <div>
                    <span id="selectedCount" class="badge bg-primary">0 questions selected</span>
                    <button type="button" class="btn btn-sm btn-link" id="clearSelection">Clear Selection</button>
                </div>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= isset($exam) ? 'Update' : 'Create' ?> Online Exam
                </button>
                <a href="<?= baseUrl('online-exams') ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function () {
        const chapters = <?= json_encode($this->db->query("SELECT id, name, subject_id FROM chapters WHERE deleted_at IS NULL ORDER BY chapter_number")->resultSet()) ?>;
        let selectedQuestions = new Set();
        let allQuestions = [];

        <?php if (isset($selectedQuestions) && !empty($selectedQuestions)): ?>
            <?php foreach ($selectedQuestions as $sq): ?>
                selectedQuestions.add(<?= (int)($sq->question_bank_id ?: 0) ?>);
            <?php endforeach; ?>
        <?php endif; ?>

        function updateSelectedCount() {
            $('#selectedCount').text(selectedQuestions.size + ' questions selected');
            $('#questionList input[type="checkbox"]').each(function () {
                $(this).prop('checked', selectedQuestions.has(parseInt($(this).val())));
            });
        }

        function renderQuestions(questions) {
            const $list = $('#questionList');
            if (questions.length === 0) {
                $list.html('<p class="text-muted text-center mb-0">No questions found</p>');
                return;
            }
            let html = '<div class="table-responsive"><table class="table table-sm table-hover mb-0"><thead><tr><th style="width:40px"></th><th>Question</th><th>Type</th><th>Difficulty</th><th>Marks</th></tr></thead><tbody>';
            questions.forEach(function (q) {
                const checked = selectedQuestions.has(q.id) ? 'checked' : '';
                html += '<tr><td><input type="checkbox" class="q-checkbox" value="' + q.id + '" ' + checked + '></td>';
                html += '<td><small>' + $('<div>').text(q.question.substring(0, 80)).html() + (q.question.length > 80 ? '...' : '') + '</small></td>';
                html += '<td><span class="badge bg-info">' + q.question_type + '</span></td>';
                html += '<td><span class="badge bg-' + (q.difficulty === 'easy' ? 'success' : q.difficulty === 'medium' ? 'warning' : 'danger') + '">' + q.difficulty + '</span></td>';
                html += '<td>' + q.marks + '</td></tr>';
            });
            html += '</tbody></table></div>';
            $list.html(html);
        }

        function loadQuestions() {
            const subjectId = $('#qbSubject').val();
            const chapterId = $('#qbChapter').val();
            let url = '<?= baseUrl('online-exams/get-questions/') ?>' + subjectId;
            if (chapterId) url += '?chapter_id=' + chapterId;

            $.getJSON(url, function (res) {
                if (res.success) {
                    allQuestions = res.data;
                    renderQuestions(allQuestions);
                }
            }).fail(function () {
                $('#questionList').html('<p class="text-danger text-center mb-0">Failed to load questions</p>');
            });
        }

        $('#qbSubject').change(function () {
            const subId = $(this).val();
            const $ch = $('#qbChapter');
            $ch.html('<option value="">All Chapters</option>');
            if (subId) {
                chapters.filter(function (c) { return c.subject_id == subId; }).forEach(function (c) {
                    $ch.append('<option value="' + c.id + '">' + $('<div>').text(c.name).html() + '</option>');
                });
            }
        });

        $('#loadQuestionsBtn').click(loadQuestions);

        $(document).on('change', '.q-checkbox', function () {
            const id = parseInt($(this).val());
            if ($(this).is(':checked')) {
                selectedQuestions.add(id);
            } else {
                selectedQuestions.delete(id);
            }
            updateSelectedCount();
        });

        $('#clearSelection').click(function () {
            selectedQuestions.clear();
            updateSelectedCount();
        });

        $('form').submit(function () {
            $(this).find('input[name="question_ids[]"]').remove();
            const ids = Array.from(selectedQuestions);
            ids.forEach(function (id) {
                $('form').append('<input type="hidden" name="question_ids[]" value="' + id + '">');
            });
        });

        <?php if (isset($exam)): ?>
            loadQuestions();
        <?php endif; ?>
    });
</script>