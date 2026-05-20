<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 fw-bold">General Settings</h6></div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <ul class="nav nav-tabs mb-4" role="tablist">
                        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-general">General</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-branding">Branding</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-local">Localization</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tab-general">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Institution Name</label>
                                    <input type="text" class="form-control" name="site_name" value="<?= $settings['site_name'] ?? SITE_NAME ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tagline</label>
                                    <input type="text" class="form-control" name="site_tagline" value="<?= $settings['site_tagline'] ?? '' ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="site_email" value="<?= $settings['site_email'] ?? '' ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" name="site_phone" value="<?= $settings['site_phone'] ?? '' ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address</label>
                                    <textarea class="form-control" name="address" rows="2"><?= $settings['address'] ?? '' ?></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-branding">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Logo</label>
                                    <input type="file" class="form-control" name="logo" accept="image/*">
                                    <?php if (!empty($settings['logo'])): ?>
                                    <div class="mt-2"><img src="<?= baseUrl($settings['logo']) ?>" height="50"></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Favicon</label>
                                    <input type="file" class="form-control" name="favicon" accept=".ico,.png,.svg">
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-local">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Timezone</label>
                                    <select class="form-select" name="timezone">
                                        <option value="America/New_York" <?= ($settings['timezone'] ?? '') == 'America/New_York' ? 'selected' : '' ?>>America/New_York</option>
                                        <option value="America/Chicago" <?= ($settings['timezone'] ?? '') == 'America/Chicago' ? 'selected' : '' ?>>America/Chicago</option>
                                        <option value="America/Denver" <?= ($settings['timezone'] ?? '') == 'America/Denver' ? 'selected' : '' ?>>America/Denver</option>
                                        <option value="America/Los_Angeles" <?= ($settings['timezone'] ?? '') == 'America/Los_Angeles' ? 'selected' : '' ?>>America/Los_Angeles</option>
                                        <option value="Europe/London" <?= ($settings['timezone'] ?? '') == 'Europe/London' ? 'selected' : '' ?>>Europe/London</option>
                                        <option value="Asia/Dubai" <?= ($settings['timezone'] ?? '') == 'Asia/Dubai' ? 'selected' : '' ?>>Asia/Dubai</option>
                                        <option value="Asia/Kolkata" <?= ($settings['timezone'] ?? '') == 'Asia/Kolkata' ? 'selected' : '' ?>>Asia/Kolkata</option>
                                        <option value="UTC" <?= ($settings['timezone'] ?? '') == 'UTC' ? 'selected' : '' ?>>UTC</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Currency</label>
                                    <select class="form-select" name="currency">
                                        <option value="USD" <?= ($settings['currency'] ?? '') == 'USD' ? 'selected' : '' ?>>USD - Dollar</option>
                                        <option value="EUR" <?= ($settings['currency'] ?? '') == 'EUR' ? 'selected' : '' ?>>EUR - Euro</option>
                                        <option value="GBP" <?= ($settings['currency'] ?? '') == 'GBP' ? 'selected' : '' ?>>GBP - Pound</option>
                                        <option value="INR" <?= ($settings['currency'] ?? '') == 'INR' ? 'selected' : '' ?>>INR - Rupee</option>
                                        <option value="AED" <?= ($settings['currency'] ?? '') == 'AED' ? 'selected' : '' ?>>AED - Dirham</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Currency Symbol</label>
                                    <input type="text" class="form-control" name="currency_symbol" value="<?= $settings['currency_symbol'] ?? '$' ?>" maxlength="5">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Date Format</label>
                                    <select class="form-select" name="date_format">
                                        <option value="Y-m-d">YYYY-MM-DD</option>
                                        <option value="m/d/Y">MM/DD/YYYY</option>
                                        <option value="d/m/Y">DD/MM/YYYY</option>
                                        <option value="d M Y">DD Mon YYYY</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4"><button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save Settings</button></div>
                </form>
            </div>
        </div>
    </div>
</div>
