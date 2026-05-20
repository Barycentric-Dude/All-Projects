<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold">Compose Message</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= baseUrl('communications/send') ?>" enctype="multipart/form-data">
            <?= $csrf_field ?>

            <div class="row mb-3">
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Recipient(s) <span class="text-danger">*</span></label>
                    <select class="form-select select2-multiple" name="recipient_ids[]" id="recipientSelect" multiple>
                    </select>
                    <div class="form-text">Search by name, email, or username to select recipients individually.</div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Or select by Role</label>
                    <select class="form-select" name="role_id" id="roleSelect">
                        <option value="">-- Select Role --</option>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= $role->id ?>"><?= htmlspecialchars($role->name) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">All active users with this role will be included.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Or select by Class</label>
                    <select class="form-select" name="class_id" id="classSelect">
                        <option value="">-- Select Class --</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?= $class->id ?>"><?= htmlspecialchars($class->name) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">All active students in this class will be included.</div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Subject <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="subject" value="<?= old('subject') ?>" placeholder="Message subject..." required maxlength="500">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Message <span class="text-danger">*</span></label>
                <textarea class="form-control" name="body" rows="8" placeholder="Type your message here..." required><?= old('body') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Attachment (optional)</label>
                <input type="file" class="form-control" name="attachment">
                <div class="form-text">Allowed: PDF, DOC, DOCX, JPG, PNG, ZIP. Max size: 10MB.</div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="<?= baseUrl('communications/inbox') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#recipientSelect').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Search for users...',
            allowClear: true,
            minimumInputLength: 2,
            ajax: {
                url: '<?= baseUrl('api/users/search') ?>',
                dataType: 'json',
                delay: 300,
                data: function (params) {
                    return { q: params.term };
                },
                processResults: function (data) {
                    return {
                        results: data.data.map(function (user) {
                            return {
                                id: user.id,
                                text: user.full_name + ' (' + user.email + ')'
                            };
                        })
                    };
                },
                cache: true
            }
        });
    });
</script>
