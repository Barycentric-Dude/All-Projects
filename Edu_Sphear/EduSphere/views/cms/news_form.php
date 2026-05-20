<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><?= isset($news) ? 'Edit Article' : 'Create Article' ?></h4>
    <a href="<?= baseUrl('cms/news') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= isset($news) ? baseUrl('cms/news-edit/' . $news->id) : baseUrl('cms/news-create') ?>" method="post">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="<?= isset($news) ? htmlspecialchars($news->title) : '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Excerpt</label>
                        <textarea name="excerpt" class="form-control" rows="3"><?= isset($news) ? htmlspecialchars($news->excerpt ?? '') : '' ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="12" required><?= isset($news) ? htmlspecialchars($news->content) : '' ?></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="">Select Category</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat) ?>" <?= isset($news) && $news->category === $cat ? 'selected' : '' ?>><?= htmlspecialchars($cat) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" <?= isset($news) && $news->status === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= isset($news) && $news->status === 'published' ? 'selected' : '' ?>>Published</option>
                            <option value="archived" <?= isset($news) && $news->status === 'archived' ? 'selected' : '' ?>>Archived</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Featured Image URL</label>
                        <input type="text" name="featured_image" class="form-control" value="<?= isset($news) ? htmlspecialchars($news->featured_image ?? '') : '' ?>">
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_featured" class="form-check-input" value="1" id="isFeatured" <?= isset($news) && !empty($news->is_featured) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isFeatured">Featured Article</label>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?= isset($news) ? 'Update' : 'Create' ?></button>
        </form>
    </div>
</div>
