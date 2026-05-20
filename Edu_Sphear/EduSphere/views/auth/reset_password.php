<div class="auth-card">
    <div class="card shadow-lg border-0">
        <div class="card-body p-5">
            <h3 class="text-center mb-4 fw-bold">Reset Password</h3>
            <p class="text-center text-muted mb-4">Enter your new password</p>
            <form method="POST" action="<?= baseUrl('reset-password?token=' . $token) ?>">
                <?= $csrf_field ?>
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control form-control-lg" name="password" placeholder="Min 8 characters" required minlength="8">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Confirm Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control form-control-lg" name="password_confirmation" placeholder="Re-enter password" required minlength="8">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-sync me-2"></i>Reset Password
                </button>
            </form>
        </div>
    </div>
</div>
