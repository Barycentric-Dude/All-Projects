<form method="post" action="<?= BASE_URL ?>admin/forgot-password">
    <?= Security::csrfField() ?>
    <div class="mb-3">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="admin@example.com" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
    <div class="text-center mt-3">
        <a href="<?= BASE_URL ?>admin/login" style="font-size: 13px; color: #4361ee;">Back to Login</a>
    </div>
</form>
