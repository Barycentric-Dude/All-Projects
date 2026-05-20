<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><?= isset($page) ? 'Edit Page' : 'Create Page' ?></h4>
    <a href="<?= baseUrl('cms/pages') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= isset($page) ? baseUrl('cms/page-edit/' . $page->id) : baseUrl('cms/page-create') ?>" method="post">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="<?= isset($page) ? htmlspecialchars($page->title) : '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control" value="<?= isset($page) ? htmlspecialchars($page->slug) : '' ?>">
                        <small class="text-muted">Leave empty to auto-generate from title.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="12" required><?= isset($page) ? htmlspecialchars($page->content) : '' ?></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" <?= isset($page) && $page->status === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= isset($page) && $page->status === 'published' ? 'selected' : '' ?>>Published</option>
                            <option value="archived" <?= isset($page) && $page->status === 'archived' ? 'selected' : '' ?>>Archived</option>
                        </select>
                    </div>
                    <hr>
                    <h6>SEO Meta</h6>
                    <div class="mb-3">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control" value="<?= isset($page) ? htmlspecialchars($page->meta_title ?? '') : '' ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="3"><?= isset($page) ? htmlspecialchars($page->meta_description ?? '') : '' ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Keywords</label>
                        <input type="text" name="meta_keywords" class="form-control" value="<?= isset($page) ? htmlspecialchars($page->meta_keywords ?? '') : '' ?>">
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?= isset($page) ? 'Update' : 'Create' ?></button>
        </form>
    </div>
</div>
