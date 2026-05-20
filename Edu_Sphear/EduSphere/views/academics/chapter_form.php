<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Chapter Form' ?></h5>
    <a href="<?= baseUrl('academics/chapters/' . ($subject->id ?? $chapter->subject_id ?? 0)) ?>" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Back to Chapters
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST"
              action="<?= baseUrl(isset($chapter) ? 'academics/chapter-edit/' . $chapter->id : 'academics/chapter-create/' . ($subject->id ?? 0)) ?>">
            <?= $csrf_field ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Chapter Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required maxlength="200"
                           value="<?= htmlspecialchars($data['name'] ?? $chapter->name ?? '') ?>"
                           placeholder="e.g. Real Numbers">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Chapter Number <span class="text-danger">*</span></label>
                    <input type="number" name="chapter_number" class="form-control" required min="0"
                           value="<?= htmlspecialchars($data['chapter_number'] ?? $chapter->chapter_number ?? '1') ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Estimated Hours</label>
                    <input type="number" name="estimated_hours" class="form-control" min="0" max="999" step="0.5"
                           value="<?= htmlspecialchars($data['estimated_hours'] ?? $chapter->estimated_hours ?? '') ?>"
                           placeholder="e.g. 4.5">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" maxlength="1000"
                              placeholder="Optional chapter description"><?= htmlspecialchars($data['description'] ?? $chapter->description ?? '') ?></textarea>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= isset($chapter) ? 'Update' : 'Create' ?> Chapter
                </button>
                <a href="<?= baseUrl('academics/chapters/' . ($subject->id ?? $chapter->subject_id ?? 0)) ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
