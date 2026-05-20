<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Gallery</h4>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal"><i class="fas fa-upload"></i> Upload Images</button>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($images)): ?>
            <div class="row g-3">
                <?php foreach ($images as $image): ?>
                    <div class="col-md-3 col-sm-4 col-6">
                        <div class="card">
                            <img src="<?= htmlspecialchars($image->path ?? $image->url ?? '') ?>" class="card-img-top" alt="<?= htmlspecialchars($image->alt_text ?? $image->title ?? '') ?>" style="height: 180px; object-fit: cover;">
                            <div class="card-body text-center p-2">
                                <small class="d-block text-truncate"><?= htmlspecialchars($image->title ?? $image->filename ?? '') ?></small>
                                <a href="<?= baseUrl('cms/gallery-delete/' . $image->id) ?>" class="btn btn-sm btn-danger mt-1" onclick="return confirm('Delete this image?')"><i class="fas fa-trash"></i> Delete</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-muted mb-0">No images in the gallery yet.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= baseUrl('cms/gallery-upload') ?>" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Images</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select Images</label>
                        <input type="file" name="images[]" class="form-control" accept="image/*" multiple required>
                        <small class="text-muted">You can select multiple images at once.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alt Text (optional)</label>
                        <input type="text" name="alt_text" class="form-control" placeholder="Alternative text for accessibility">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>
