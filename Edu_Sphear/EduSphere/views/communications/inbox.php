<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="m-0 fw-bold">Inbox</h6>
        <div class="d-flex gap-2">
            <a href="<?= baseUrl('communications/compose') ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-pen"></i> Compose
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <ul class="nav nav-pills nav-sm">
                    <li class="nav-item">
                        <a class="nav-link <?= $filter === 'all' || !$filter ? 'active' : '' ?>" href="<?= baseUrl('communications/inbox') ?>">All</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $filter === 'unread' ? 'active' : '' ?>" href="<?= baseUrl('communications/inbox?filter=unread') ?>">Unread</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $filter === 'read' ? 'active' : '' ?>" href="<?= baseUrl('communications/inbox?filter=read') ?>">Read</a>
                    </li>
                </ul>
            </div>
            <div class="col-md-6">
                <form method="GET" class="d-flex">
                    <input type="hidden" name="filter" value="<?= $filter ?>">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Search messages..." value="<?= htmlspecialchars($search ?? '') ?>">
                        <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="inboxTable">
                <thead class="table-light">
                    <tr>
                        <th style="width: 40px"></th>
                        <th>Sender</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th style="width: 100px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($messages) > 0): ?>
                        <?php foreach ($messages as $msg): ?>
                            <tr class="<?= $msg->read_at ? '' : 'fw-bold bg-light' ?>">
                                <td>
                                    <?php if (!$msg->read_at): ?>
                                        <span class="badge bg-primary rounded-pill" title="Unread">&#9679;</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?= getAvatar($msg->sender_name, 32) ?>" class="rounded-circle me-2" width="32" height="32" alt="">
                                        <div><?= htmlspecialchars($msg->sender_name) ?></div>
                                    </div>
                                </td>
                                <td>
                                    <a href="<?= baseUrl('communications/show/' . $msg->id) ?>" class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($msg->subject) ?>
                                    </a>
                                </td>
                                <td class="text-muted small"><?= htmlspecialchars(substr(strip_tags($msg->body), 0, 80)) ?>...</td>
                                <td class="text-nowrap small"><?= formatDate($msg->created_at) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= baseUrl('communications/show/' . $msg->id) ?>" class="btn btn-outline-primary" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" title="Delete" onclick="deleteMessage(<?= $msg->id ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No messages found.</td>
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
    function deleteMessage(id) {
        if (confirm('Are you sure you want to delete this message?')) {
            const form = document.getElementById('deleteForm');
            form.action = '<?= baseUrl('communications/delete/') ?>' + id;
            form.submit();
        }
    }

    $(document).ready(function () {
        $('#inboxTable').DataTable({
            paging: false,
            info: false,
            ordering: true,
            language: { search: "" }
        });
    });
</script>
