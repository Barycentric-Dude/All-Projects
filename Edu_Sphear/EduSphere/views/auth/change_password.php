<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 fw-bold">Change Password</h6></div>
            <div class="card-body">
                <form method="POST" action="<?= baseUrl('change-password') ?>">
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" class="form-control" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" class="form-control" name="new_password" required minlength="8">
                        <small class="text-muted">Minimum 8 characters</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" name="confirm_password" required minlength="8">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-key me-1"></i>Change Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
