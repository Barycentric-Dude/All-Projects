<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Create Page</h4>
            <p class="text-muted mb-0">Create a new website page</p>
        </div>
        <a href="<?= BASE_URL ?>admin/pages" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="post" action="<?= BASE_URL ?>admin/pages/create">
                <?= Security::csrfField() ?>
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label">Page Title</label>
                        <input type="text" name="title" class="form-control" id="pageTitle" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" selected>Draft</option>
                            <option value="published">Published</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">URL Slug</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">/</span>
                        <input type="text" name="slug" class="form-control" id="pageSlug" placeholder="leave-empty-to-auto-generate">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control" rows="12" style="font-family: monospace;"></textarea>
                    <small class="text-muted">HTML content supported</small>
                </div>
                <hr>
                <h6 class="fw-bold mb-3">SEO Settings</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control" placeholder="Leave blank to use page title">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="2" placeholder="Brief description for search engines"></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Create Page</button>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('pageTitle')?.addEventListener('input', function() {
    const slug = document.getElementById('pageSlug');
    if (slug && !slug.value) {
        slug.value = this.value.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '');
    }
});
</script>
