<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Page</h4>
            <p class="text-muted mb-0"><?= htmlspecialchars($page['title']) ?></p>
        </div>
        <a href="<?= BASE_URL ?>admin/pages" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="post" action="<?= BASE_URL ?>admin/pages/edit/<?= $page['id'] ?>">
                <?= Security::csrfField() ?>
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label">Page Title</label>
                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($page['title']) ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" <?= $page['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= $page['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                            <option value="archived" <?= $page['status'] === 'archived' ? 'selected' : '' ?>>Archived</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">URL Slug</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">/</span>
                        <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($page['slug']) ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control" rows="12" style="font-family: monospace;"><?= htmlspecialchars($page['content'] ?? '') ?></textarea>
                </div>
                <hr>
                <h6 class="fw-bold mb-3">SEO Settings</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control" value="<?= htmlspecialchars($page['meta_title'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="2"><?= htmlspecialchars($page['meta_description'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Page</button>
                    <a href="<?= BASE_URL ?>admin/pages/builder/<?= $page['id'] ?>" class="btn btn-outline-info">
                        <i class="bi bi-layout-text-window me-1"></i>Open in Page Builder
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
