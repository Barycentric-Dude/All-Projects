<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Question Bank' ?></h5>
    <div>
        <a href="<?= baseUrl('questions/create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add Question
        </a>
        <a href="<?= baseUrl('questions/import') ?>" class="btn btn-info btn-sm text-white">
            <i class="fas fa-upload"></i> Import
        </a>
        <a href="<?= baseUrl('questions/export' . ($subjectId ? '/' . $subjectId : '')) ?>" class="btn btn-success btn-sm">
            <i class="fas fa-download"></i> Export
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?= baseUrl('questions') ?>" class="row g-2 mb-3">
            <div class="col-md-2">
                <select name="subject_id" class="form-select form-select-sm" id="filterSubject">
                    <option value="">All Subjects</option>
                    <?php foreach ($subjects as $s): ?>
                        <option value="<?= $s->id ?>" <?= ($subjectId ?? '') == $s->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="chapter_id" class="form-select form-select-sm" id="filterChapter">
                    <option value="">All Chapters</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    <option value="mcq" <?= ($type ?? '') === 'mcq' ? 'selected' : '' ?>>MCQ</option>
                    <option value="true_false" <?= ($type ?? '') === 'true_false' ? 'selected' : '' ?>>True/False</option>
                    <option value="descriptive" <?= ($type ?? '') === 'descriptive' ? 'selected' : '' ?>>Descriptive</option>
                    <option value="numerical" <?= ($type ?? '') === 'numerical' ? 'selected' : '' ?>>Numerical</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="difficulty" class="form-select form-select-sm">
                    <option value="">All Difficulties</option>
                    <option value="easy" <?= ($difficulty ?? '') === 'easy' ? 'selected' : '' ?>>Easy</option>
                    <option value="medium" <?= ($difficulty ?? '') === 'medium' ? 'selected' : '' ?>>Medium</option>
                    <option value="hard" <?= ($difficulty ?? '') === 'hard' ? 'selected' : '' ?>>Hard</option>
                </select>
            </div>
            <div class="col-md-2">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="Search questions..."
                           value="<?= htmlspecialchars($search ?? '') ?>">
                    <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </div>
            <div class="col-md-2">
                <a href="<?= baseUrl('questions') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="questionsTable">
                <thead class="table-light">
                    <tr>
                        <th>Question</th>
                        <th>Type</th>
                        <th>Difficulty</th>
                        <th>Subject</th>
                        <th>Chapter</th>
                        <th>Marks</th>
                        <th>Used</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($questions)): ?>
                        <?php foreach ($questions as $q): ?>
                            <tr>
                                <td><?= htmlspecialchars(truncate($q->question_text, 80)) ?></td>
                                <td>
                                    <span class="badge bg-<?= $q->question_type === 'mcq' ? 'primary' : ($q->question_type === 'true_false' ? 'info' : ($q->question_type === 'numerical' ? 'warning' : 'secondary')) ?>">
                                        <?= ucfirst(str_replace('_', ' ', $q->question_type)) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $q->difficulty === 'easy' ? 'success' : ($q->difficulty === 'medium' ? 'warning' : 'danger') ?>">
                                        <?= ucfirst($q->difficulty) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($q->subject_name ?? '-') ?></td>
                                <td><?= htmlspecialchars($q->chapter_name ?? '-') ?></td>
                                <td class="fw-bold"><?= (float)$q->marks ?></td>
                                <td><span class="badge bg-secondary"><?= (int)$q->usage_count ?></span></td>
                                <td>
                                    <a href="<?= baseUrl('questions/edit/' . $q->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete-question" data-id="<?= $q->id ?>" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">No questions found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (isset($pagination) && $pagination && $pagination['total_pages'] > 1): ?>
            <?= renderPagination($pagination, baseUrl('questions')) ?>
        <?php endif; ?>
    </div>
</div>

<form id="deleteQuestionForm" method="POST" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<script>
    $(document).ready(function () {
        $('#questionsTable').DataTable({
            ordering: true,
            pageLength: 25,
            searching: false,
            language: { lengthMenu: "Show _MENU_ entries" }
        });

        const chapters = <?= json_encode($this->db->query("SELECT id, name, subject_id FROM chapters WHERE deleted_at IS NULL ORDER BY chapter_number")->resultSet()) ?>;

        function loadChapters(subjectId, selected) {
            const $chapter = $('#filterChapter');
            $chapter.html('<option value="">All Chapters</option>');
            if (subjectId) {
                chapters.filter(function (c) { return c.subject_id == subjectId; }).forEach(function (c) {
                    $chapter.append('<option value="' + c.id + '" ' + (c.id == selected ? 'selected' : '') + '>' + htmlspecialchars(c.name) + '</option>');
                });
            }
        }

        $('#filterSubject').change(function () {
            loadChapters($(this).val(), '<?= $chapterId ?? '' ?>');
        });

        loadChapters($('#filterSubject').val(), '<?= $chapterId ?? '' ?>');

        $(document).on('click', '.btn-delete-question', function () {
            const id = $(this).data('id');
            if (confirm('Are you sure you want to delete this question?')) {
                const form = $('#deleteQuestionForm');
                form.attr('action', '<?= baseUrl('questions/delete/') ?>' + id);
                form.submit();
            }
        });
    });

    function htmlspecialchars(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }
</script>
