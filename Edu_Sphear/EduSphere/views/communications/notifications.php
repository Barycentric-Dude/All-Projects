<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold">
            Notifications
            <?php if ($unreadCount > 0): ?>
                <span class="badge bg-danger ms-2"><?= $unreadCount ?> unread</span>
            <?php endif; ?>
        </h6>
        <?php if ($unreadCount > 0): ?>
            <form method="POST" action="<?= baseUrl('communications/mark-all-read') ?>" style="display:inline">
                <?= $csrf_field ?>
                <button type="submit" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-check-double"></i> Mark All Read
                </button>
            </form>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <?php if (count($grouped) > 0): ?>
            <?php foreach ($grouped as $dateKey => $notifications): ?>
                <div class="px-3 py-2 bg-light border-bottom">
                    <small class="fw-semibold text-muted">
                        <?php
                        $today = date('Y-m-d');
                        $yesterday = date('Y-m-d', strtotime('-1 day'));
                        if ($dateKey === $today) {
                            echo 'Today';
                        } elseif ($dateKey === $yesterday) {
                            echo 'Yesterday';
                        } else {
                            echo formatDate($dateKey);
                        }
                        ?>
                    </small>
                </div>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($notifications as $n): ?>
                        <li class="notification-item border-bottom <?= $n->is_read ? '' : 'bg-light' ?>" data-id="<?= $n->id ?>">
                            <div class="d-flex align-items-start px-3 py-3">
                                <div class="me-3 mt-1">
                                    <?php if ($n->is_read): ?>
                                        <span class="text-muted"><i class="far fa-circle"></i></span>
                                    <?php else: ?>
                                        <span class="text-primary"><i class="fas fa-circle"></i></span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <?php
                                            $iconMap = [
                                                'message' => 'fa-envelope text-primary',
                                                'announcement' => 'fa-bullhorn text-warning',
                                                'assignment' => 'fa-book text-success',
                                                'fee' => 'fa-credit-card text-info',
                                                'attendance' => 'fa-calendar-check text-secondary',
                                                'exam' => 'fa-file-alt text-danger',
                                                'alert' => 'fa-exclamation-triangle text-danger',
                                                'achievement' => 'fa-trophy text-warning',
                                                'event' => 'fa-calendar-event text-success',
                                                'holiday' => 'fa-umbrella-beach text-info',
                                                'notice' => 'fa-sticky-note text-primary',
                                            ];
                                            $icon = $iconMap[$n->type] ?? 'fa-bell text-secondary';
                                            ?>
                                            <span class="me-2"><i class="fas <?= $icon ?>"></i></span>
                                            <strong class="<?= $n->is_read ? '' : 'text-dark' ?>">
                                                <?= htmlspecialchars($n->title) ?>
                                            </strong>
                                        </div>
                                        <small class="text-muted ms-3 text-nowrap"><?= timeAgo($n->created_at) ?></small>
                                    </div>
                                    <div class="mt-1 <?= $n->is_read ? 'text-muted' : 'text-dark' ?> small">
                                        <?= htmlspecialchars(substr($n->message, 0, 150)) ?>
                                        <?php if (strlen($n->message) > 150): ?>...<?php endif; ?>
                                    </div>
                                    <div class="mt-2">
                                        <?php if (!$n->is_read): ?>
                                            <form method="POST" action="<?= baseUrl('communications/mark-read/' . $n->id) ?>" style="display:inline">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                    <i class="fas fa-check"></i> Mark Read
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <?php if ($n->link): ?>
                                            <a href="<?= baseUrl($n->link) ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-external-link-alt"></i> View
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-5 text-muted">
                <i class="fas fa-bell fa-3x mb-3 d-block"></i>
                <p>No notifications yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('.notification-item').on('click', function (e) {
            if ($(e.target).closest('form, a, button').length) return;
            const form = $(this).find('form').first();
            if (form.length && !$(this).data('read')) {
                form.submit();
            }
        });
    });
</script>
