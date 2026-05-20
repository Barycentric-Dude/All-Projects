<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0"><?= $notice ? 'Edit' : 'Create' ?> Notice</h5>
    <a href="<?= url('notices') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="<?= $notice ? url('notices/update/' . $notice['id']) : url('notices/store') ?>">
    <div class="form-card">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Title *</label>
                <input type="text" name="title" class="form-control" value="<?= e($notice['title'] ?? '') ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Notice Type</label>
                <select name="notice_type" class="form-control">
                    <option value="general" <?= ($notice['notice_type'] ?? '') == 'general' ? 'selected' : '' ?>>General</option>
                    <option value="emergency" <?= ($notice['notice_type'] ?? '') == 'emergency' ? 'selected' : '' ?>>Emergency</option>
                    <option value="maintenance" <?= ($notice['notice_type'] ?? '') == 'maintenance' ? 'selected' : '' ?>>Maintenance</option>
                    <option value="meeting" <?= ($notice['notice_type'] ?? '') == 'meeting' ? 'selected' : '' ?>>Meeting</option>
                    <option value="event" <?= ($notice['notice_type'] ?? '') == 'event' ? 'selected' : '' ?>>Event</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Priority</label>
                <select name="priority" class="form-control">
                    <option value="normal" <?= ($notice['priority'] ?? '') == 'normal' ? 'selected' : '' ?>>Normal</option>
                    <option value="important" <?= ($notice['priority'] ?? '') == 'important' ? 'selected' : '' ?>>Important</option>
                    <option value="urgent" <?= ($notice['priority'] ?? '') == 'urgent' ? 'selected' : '' ?>>Urgent</option>
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label">Content *</label>
                <textarea name="content" class="form-control" rows="6" required><?= e($notice['content'] ?? '') ?></textarea>
            </div>
        </div>
    </div>
    <div class="mt-3"><button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?= $notice ? 'Update' : 'Create' ?> Notice</button></div>
</form>
