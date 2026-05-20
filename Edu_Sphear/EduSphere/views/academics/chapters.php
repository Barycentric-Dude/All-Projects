<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0"><?= $pageTitle ?? 'Manage Chapters' ?></h5>
        <small class="text-muted">Subject: <strong><?= htmlspecialchars($subject->name) ?></strong>
            (<?= htmlspecialchars($subject->class_name ?? '') ?>)</small>
    </div>
    <div>
        <a href="<?= baseUrl('academics/subjects') ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Back to Subjects
        </a>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#chapterModal">
            <i class="fas fa-plus"></i> Add Chapter
        </button>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="chaptersTable">
                <thead class="table-light">
                    <tr>
                        <th style="width:50px;">#</th>
                        <th>Chapter Name</th>
                        <th style="width:120px;">Chapter No.</th>
                        <th style="width:140px;">Est. Hours</th>
                        <th style="width:100px;">Status</th>
                        <th style="width:120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($chapters)): ?>
                        <?php $i = 1; foreach ($chapters as $ch): ?>
                            <tr data-id="<?= $ch->id ?>">
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($ch->name) ?></td>
                                <td class="text-center"><?= (int)$ch->chapter_number ?></td>
                                <td class="text-center"><?= $ch->estimated_hours ? (float)$ch->estimated_hours . ' hrs' : '-' ?></td>
                                <td class="text-center">
                                    <span class="badge bg-success">Active</span>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-warning btn-edit-chapter"
                                            data-id="<?= $ch->id ?>"
                                            data-name="<?= htmlspecialchars($ch->name) ?>"
                                            data-number="<?= (int)$ch->chapter_number ?>"
                                            data-description="<?= htmlspecialchars($ch->description ?? '') ?>"
                                            data-hours="<?= (float)$ch->estimated_hours ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete-chapter" data-id="<?= $ch->id ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">No chapters found for this subject</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<form id="deleteChapterForm" method="POST" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<div class="modal fade" id="chapterModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="chapterForm" method="POST" action="<?= baseUrl('academics/chapter-create/' . $subject->id) ?>">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <input type="hidden" name="chapter_id" id="chapterId" value="">
                <div class="modal-header">
                    <h5 class="modal-title" id="chapterModalLabel">Add Chapter</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Chapter Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="chapterName" class="form-control" required maxlength="200">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Chapter Number <span class="text-danger">*</span></label>
                            <input type="number" name="chapter_number" id="chapterNumber" class="form-control" required min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Estimated Hours</label>
                            <input type="number" name="estimated_hours" id="chapterHours" class="form-control" min="0" max="999" step="0.5">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="chapterDescription" class="form-control" rows="3" maxlength="1000"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="chapterSubmitBtn">
                        <i class="fas fa-save"></i> Save Chapter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#chaptersTable').DataTable({
            ordering: true,
            pageLength: 25,
            language: { search: "Search:", lengthMenu: "Show _MENU_ entries" }
        });

        let editMode = false;

        $('#chapterModal').on('hidden.bs.modal', function () {
            $('#chapterForm')[0].reset();
            $('#chapterId').val('');
            editMode = false;
            $('#chapterModalLabel').text('Add Chapter');
            $('#chapterForm').attr('action', '<?= baseUrl('academics/chapter-create/' . $subject->id) ?>');
        });

        $(document).on('click', '.btn-edit-chapter', function () {
            const id = $(this).data('id');
            $('#chapterId').val(id);
            $('#chapterName').val($(this).data('name'));
            $('#chapterNumber').val($(this).data('number'));
            $('#chapterHours').val($(this).data('hours'));
            $('#chapterDescription').val($(this).data('description'));
            $('#chapterModalLabel').text('Edit Chapter');
            $('#chapterForm').attr('action', '<?= baseUrl('academics/chapter-edit/') ?>' + id);
            $('#chapterModal').modal('show');
        });

        $(document).on('click', '.btn-delete-chapter', function () {
            const id = $(this).data('id');
            if (confirm('Delete this chapter?')) {
                const form = $('#deleteChapterForm');
                form.attr('action', '<?= baseUrl('academics/chapter-delete/') ?>' + id);
                form.submit();
            }
        });
    });
</script>
