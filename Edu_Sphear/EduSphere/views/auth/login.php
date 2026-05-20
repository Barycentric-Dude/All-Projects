<div class="auth-card">
    <div class="card shadow-lg border-0">
        <div class="card-body p-5">
            <h3 class="text-center mb-4 fw-bold">Welcome Back</h3>
            <p class="text-center text-muted mb-4">Sign in to your account</p>
            <form method="POST" action="<?= baseUrl('login') ?>" id="loginForm" autocomplete="off">
                <?= $csrf_field ?>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control form-control-lg" name="email" placeholder="Enter your email" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control form-control-lg" name="password" placeholder="Enter your password" required>
                        <button class="btn btn-outline-secondary toggle-password" type="button"><i class="fas fa-eye"></i></button>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    <a href="<?= baseUrl('forgot-password') ?>" class="text-decoration-none small">Forgot Password?</a>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-sign-in-alt me-2"></i>Sign In
                </button>
            </form>
        </div>
    </div>
    <p class="text-center mt-3 text-muted">
        &copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.
    </p>
</div>
<script>
document.getElementById('loginForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Signing in...';
    this.submit();
});
</script>
