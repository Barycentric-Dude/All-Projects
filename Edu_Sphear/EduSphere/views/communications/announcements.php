<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="m-0 fw-bold">Announcements</h6>
        <a href="<?= baseUrl('communications/announcement-create') ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Create Announcement
        </a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-3">
                <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Types</option>
                    <option value="notice" <?= (isset($type) && $type === 'notice') ? 'selected' : '' ?>>Notice</option>
                    <option value="event" <?= (isset($type) && $type === 'event') ? 'selected' : '' ?>>Event</option>
                    <option value="alert" <?= (isset($type) && $type === 'alert') ? 'selected' : '' ?>>Alert</option>
                    <option value="holiday" <?= (isset($type) && $type === 'holiday') ? 'selected' : '' ?>>Holiday</option>
                    <option value="achievement" <?= (isset($type) && $type === 'achievement') ? 'selected' : '' ?>>Achievement</option>
                    <option value="general" <?= (isset($type) && $type === 'general') ? 'selected' : '' ?>>General</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="published" <?= (isset($status) && $status === 'published') ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= (isset($status) && $status === 'draft') ? 'selected' : '' ?>>Draft</option>
                    <option value="archived" <?= (isset($status) && $status === 'archived') ? 'selected' : '' ?>>Archived</option>
                </select>
            </div>
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control" placeholder="Search by title..." value="<?= htmlspecialchars($search ?? '') ?>">
                    <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                </div>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <?php if (isset($type) || isset($status) || isset($search)): ?>
                    <a href="<?= baseUrl('communications/announcements') ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-times"></i> Clear
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="announcementsTable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Target</th>
                        <th>Published Date</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th style="width: 100px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($announcements) > 0): ?>
                        <?php $i = 1; ?>
                        <?php foreach ($announcements as $a): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($a->title) ?></td>
                                <td>
                                    <?php
                                    $typeBadges = [
                                        'notice' => 'bg-info',
                                        'event' => 'bg-success',
                                        'alert' => 'bg-danger',
                                        'holiday' => 'bg-warning text-dark',
                                        'achievement' => 'bg-primary',
                                        'general' => 'bg-secondary',
                                    ];
                                    $badgeClass = $typeBadges[$a->type] ?? 'bg-secondary';
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= ucfirst($a->type) ?></span>
                                </td>
                                <td class="small">
                                    <?php
                                    $roles = !empty($a->target_roles) ? json_decode($a->target_roles, true) : [];
                                    $classes = !empty($a->target_classes) ? json_decode($a->target_classes, true) : [];
                                    $targets = [];
                                    if (!empty($roles)) $targets[] = count($roles) . ' role(s)';
                                    if (!empty($classes)) $targets[] = count($classes) . ' class(es)';
                                    if (empty($targets)) $targets[] = 'All Users';
                                    echo htmlspecialchars(implode(', ', $targets));
                                    ?>
                                </td>
                                <td class="text-nowrap small"><?= formatDate($a->publish_date) ?></td>
                                <td><?= getStatusBadge($a->status) ?></td>
                                <td class="small"><?= htmlspecialchars($a->created_by_name ?? '-') ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= baseUrl('communications/announcement-edit/' . $a->id) ?>" class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" title="Delete" onclick="deleteAnnouncement(<?= $a->id ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No announcements found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (!empty($pagination)): ?>
            <?= $pagination ?>
        <?php endif; ?>
    </div>
</div>

<form id="deleteForm" method="POST" style="display:none">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<script>
    function deleteAnnouncement(id) {
        if (confirm('Are you sure you want to delete this announcement?')) {
            const form = document.getElementById('deleteForm');
            form.action = '<?= baseUrl('communications/announcement-delete/') ?>' + id;
            form.submit();
        }
    }

    $(document).ready(function () {
        $('#announcementsTable').DataTable({
            paging: false,
            info: false,
            ordering: true,
            language: { search: "" }
        });
    });
</script>
