<?php $title = 'Login'; ?>
<div class="card shadow-sm border-0">
    <div class="card-body p-5">
        <div class="text-center mb-4">
            <i class="bi bi-calculator-fill text-primary" style="font-size: 3rem;"></i>
            <h3 class="mt-2 fw-bold">TRY ERP</h3>
            <p class="text-muted">Sign in to your account</p>
        </div>
        <form method="POST" action="/login">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Username / Email</label>
                <input type="text" name="username" class="form-control form-control-lg" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control form-control-lg" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100">Sign In</button>
        </form>
        <div class="text-center mt-3">
            <a href="/forgot-password" class="text-decoration-none small">Forgot Password?</a>
        </div>
        <div class="text-center mt-4">
            <small class="text-muted">Default: admin / Admin@123</small>
        </div>
    </div>
</div>
