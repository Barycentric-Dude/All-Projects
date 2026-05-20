<form method="post" action="<?= BASE_URL ?>admin/login">
    <?= Security::csrfField() ?>
    <div class="mb-3">
        <label class="form-label">Email or Username</label>
        <input type="text" name="email" class="form-control" placeholder="admin@example.com" required autofocus>
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
    </div>
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="remember">
            <label class="form-check-label" for="remember" style="font-size: 14px;">Remember me</label>
        </div>
        <a href="<?= BASE_URL ?>admin/forgot-password" style="font-size: 13px; color: #4361ee;">Forgot password?</a>
    </div>
    <button type="submit" class="btn btn-primary w-100">Sign In</button>
</form>
