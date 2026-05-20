<?php $title = 'Reset Password'; ?>
<div class="card shadow-sm border-0">
    <div class="card-body p-5">
        <div class="text-center mb-4">
            <i class="bi bi-key text-primary" style="font-size: 3rem;"></i>
            <h4 class="mt-2 fw-bold">Reset Password</h4>
        </div>
        <form method="POST" action="/reset-password">
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= e($token) ?>">
            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control form-control-lg" required minlength="6">
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control form-control-lg" required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100">Reset Password</button>
        </form>
    </div>
</div>
