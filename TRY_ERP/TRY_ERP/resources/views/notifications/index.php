<?php $title = 'Notifications'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-bell me-2"></i>Notifications
        <?php if ($unreadCount > 0): ?>
        <span class="badge bg-danger ms-2"><?= $unreadCount ?> unread</span>
        <?php endif; ?>
    </h4>
    <div>
        <?php if ($unreadCount > 0): ?>
        <form method="POST" action="/notifications/mark-all-read" class="d-inline">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-outline-primary btn-sm"><i class="bi bi-check-all me-1"></i>Mark All Read</button>
        </form>
        <?php endif; ?>
        <a href="/dashboard" class="btn btn-outline-secondary btn-sm ms-2"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($notifications)): ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-bell-slash" style="font-size: 3rem;"></i>
            <p class="mt-2">No notifications yet</p>
        </div>
        <?php else: ?>
        <div class="list-group list-group-flush">
            <?php foreach ($notifications as $n): ?>
            <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= !$n->is_read ? 'fw-bold' : 'text-muted' ?>">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <?php if ($n->type == 'voucher'): ?>
                        <i class="bi bi-journal-text text-primary fs-5"></i>
                        <?php elseif ($n->type == 'approval'): ?>
                        <i class="bi bi-check2-circle text-success fs-5"></i>
                        <?php elseif ($n->type == 'payment'): ?>
                        <i class="bi bi-credit-card text-info fs-5"></i>
                        <?php else: ?>
                        <i class="bi bi-bell text-warning fs-5"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <div><?= e($n->title) ?></div>
                        <small class="text-muted"><?= e($n->message) ?></small>
                        <br><small class="text-secondary"><?= format_datetime($n->created_at) ?></small>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <?php if ($n->link): ?>
                    <a href="<?= e($n->link) ?>" class="btn btn-sm btn-outline-primary me-2">View</a>
                    <?php endif; ?>
                    <?php if (!$n->is_read): ?>
                    <form method="POST" action="/notifications/mark-read/<?= $n->id ?>" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Mark as read"><i class="bi bi-check"></i></button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
