<div class="auth-card">
    <div class="card shadow-lg border-0">
        <div class="card-body p-5">
            <h3 class="text-center mb-4 fw-bold">Forgot Password</h3>
            <p class="text-center text-muted mb-4">Enter your email and we'll send you a reset link</p>
            <form method="POST" action="<?= baseUrl('forgot-password') ?>">
                <?= $csrf_field ?>
                <div class="mb-4">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control form-control-lg" name="email" placeholder="Enter your registered email" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-paper-plane me-2"></i>Send Reset Link
                </button>
            </form>
            <div class="text-center mt-3">
                <a href="<?= baseUrl('login') ?>" class="text-decoration-none"><i class="fas fa-arrow-left me-1"></i>Back to Login</a>
            </div>
        </div>
    </div>
</div>
