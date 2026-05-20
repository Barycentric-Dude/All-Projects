<?php $title = 'Forgot Password'; ?>
<div class="card shadow-sm border-0">
    <div class="card-body p-5">
        <div class="text-center mb-4">
            <i class="bi bi-lock text-primary" style="font-size: 3rem;"></i>
            <h4 class="mt-2 fw-bold">Forgot Password</h4>
            <p class="text-muted">Enter your email to receive reset link</p>
        </div>
        <form method="POST" action="/forgot-password">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Email address</label>
                <input type="email" name="email" class="form-control form-control-lg" required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100">Send Reset Link</button>
        </form>
        <div class="text-center mt-3">
            <a href="/login" class="text-decoration-none">Back to Login</a>
        </div>
    </div>
</div>
