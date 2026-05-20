<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold">Message</h6>
                <div>
                    <a href="<?= baseUrl('communications/inbox') ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back to Inbox
                    </a>
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteMessage(<?= $message->id ?>)">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-4">
                    <img src="<?= getAvatar($message->sender_name, 48) ?>" class="rounded-circle me-3" width="48" height="48" alt="">
                    <div>
                        <div class="fw-semibold fs-5"><?= htmlspecialchars($message->sender_name) ?></div>
                        <small class="text-muted">
                            <?= htmlspecialchars($message->sender_email ?? '') ?>
                            &middot; <?= formatDateTime($message->created_at) ?>
                        </small>
                    </div>
                </div>

                <h5 class="mb-3"><?= htmlspecialchars($message->subject) ?></h5>

                <div class="mb-4 p-3 bg-light rounded">
                    <?= nl2br(htmlspecialchars($message->body)) ?>
                </div>

                <?php if ($message->attachment): ?>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Attachments</label>
                        <div class="d-flex align-items-center p-2 border rounded">
                            <i class="fas fa-paperclip text-primary me-2"></i>
                            <a href="<?= baseUrl('uploads/message_attachments/' . $message->attachment) ?>" class="text-decoration-none" target="_blank">
                                <?= htmlspecialchars($message->attachment) ?>
                            </a>
                            <span class="ms-auto">
                                <a href="<?= baseUrl('uploads/message_attachments/' . $message->attachment) ?>" class="btn btn-sm btn-outline-primary" download>
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </span>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($message->read_at): ?>
                    <div class="text-muted small">
                        <i class="fas fa-check-double"></i> Read at <?= formatDateTime($message->read_at) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Reply</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= baseUrl('communications/reply/' . $message->id) ?>">
                    <?= $csrf_field ?>
                    <div class="mb-3">
                        <textarea class="form-control" name="body" rows="6" placeholder="Type your reply..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-reply"></i> Send Reply
                    </button>
                </form>
            </div>
        </div>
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
</script>
