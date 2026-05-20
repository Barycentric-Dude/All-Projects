<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold"><?= isset($announcement) ? 'Edit Announcement' : 'Create Announcement' ?></h6>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= baseUrl(isset($announcement) ? 'communications/announcement-store/' . $announcement->id : 'communications/announcement-store') ?>">
            <?= $csrf_field ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="title" value="<?= old('title', $announcement->title ?? '') ?>" required maxlength="255" placeholder="Announcement title">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Body <span class="text-danger">*</span></label>
                <textarea class="form-control" name="body" rows="10" required placeholder="Announcement body..."><?= old('body', $announcement->body ?? '') ?></textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
                    <select class="form-select" name="type" required>
                        <option value="">-- Select Type --</option>
                        <?php
                        $types = ['notice' => 'Notice', 'event' => 'Event', 'alert' => 'Alert', 'holiday' => 'Holiday', 'achievement' => 'Achievement', 'general' => 'General'];
                        $selectedType = old('type', $announcement->type ?? '');
                        ?>
                        <?php foreach ($types as $val => $label): ?>
                            <option value="<?= $val ?>" <?= $selectedType === $val ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Publish Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" name="publish_date" value="<?= old('publish_date', $announcement->publish_date ?? date('Y-m-d')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select class="form-select" name="status">
                        <option value="published" <?= (old('status', $announcement->status ?? 'published') === 'published') ? 'selected' : '' ?>>Published</option>
                        <option value="draft" <?= (old('status', $announcement->status ?? '') === 'draft') ? 'selected' : '' ?>>Draft</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Target Roles</label>
                    <select class="form-select select2-multiple" name="target_roles[]" multiple>
                        <?php
                        $selectedRoles = old('target_roles', !empty($announcement->target_roles) ? json_decode($announcement->target_roles, true) : []);
                        ?>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= $role->id ?>" <?= in_array($role->id, $selectedRoles) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($role->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">Leave empty to target all roles.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Target Classes</label>
                    <select class="form-select select2-multiple" name="target_classes[]" multiple>
                        <?php
                        $selectedClasses = old('target_classes', !empty($announcement->target_classes) ? json_decode($announcement->target_classes, true) : []);
                        ?>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?= $class->id ?>" <?= in_array($class->id, $selectedClasses) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($class->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">Leave empty to target all classes.</div>
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="<?= baseUrl('communications/announcements') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= isset($announcement) ? 'Update' : 'Publish' ?> Announcement
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('.select2-multiple').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Select...',
            allowClear: true
        });
    });
</script>
