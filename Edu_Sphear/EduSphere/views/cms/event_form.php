<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><?= isset($event) ? 'Edit Event' : 'Create Event' ?></h4>
    <a href="<?= baseUrl('cms/events') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= isset($event) ? baseUrl('cms/event-edit/' . $event->id) : baseUrl('cms/event-create') ?>" method="post">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="<?= isset($event) ? htmlspecialchars($event->title) : '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="10" required><?= isset($event) ? htmlspecialchars($event->description) : '' ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Venue</label>
                        <input type="text" name="venue" class="form-control" value="<?= isset($event) ? htmlspecialchars($event->venue ?? '') : '' ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Start Date <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="start_date" class="form-control"
                            value="<?= isset($event) ? date('Y-m-d\TH:i', strtotime($event->start_date)) : '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">End Date <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="end_date" class="form-control"
                            value="<?= isset($event) ? date('Y-m-d\TH:i', strtotime($event->end_date)) : '' ?>" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_all_day" class="form-check-input" value="1" id="isAllDay" <?= isset($event) && !empty($event->is_all_day) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isAllDay">All Day Event</label>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="">Select Category</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat) ?>" <?= isset($event) && $event->category === $cat ? 'selected' : '' ?>><?= htmlspecialchars($cat) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" <?= isset($event) && $event->status === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= isset($event) && $event->status === 'published' ? 'selected' : '' ?>>Published</option>
                            <option value="archived" <?= isset($event) && $event->status === 'archived' ? 'selected' : '' ?>>Archived</option>
                        </select>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?= isset($event) ? 'Update' : 'Create' ?></button>
        </form>
    </div>
</div>
