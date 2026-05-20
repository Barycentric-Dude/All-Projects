<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Settings</h4>
            <p class="text-muted mb-0">Configure system settings</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="post" action="<?= BASE_URL ?>admin/settings">
                <?= Security::csrfField() ?>
                <ul class="nav nav-tabs mb-4" id="settingsTabs">
                    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#general">General</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#seo">SEO</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#regional">Regional</a></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane active" id="general">
                        <?php $generalSettings = $settings['general'] ?? []; ?>
                        <div class="row">
                            <?php foreach ($generalSettings as $setting): ?>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><?= ucwords(str_replace('_', ' ', htmlspecialchars($setting['key']))) ?></label>
                                <?php if (str_contains($setting['key'], 'description')): ?>
                                <textarea name="<?= htmlspecialchars($setting['key']) ?>" class="form-control" rows="3"><?= htmlspecialchars($setting['value'] ?? '') ?></textarea>
                                <?php elseif (str_contains($setting['key'], 'maintenance')): ?>
                                <select name="<?= htmlspecialchars($setting['key']) ?>" class="form-select">
                                    <option value="0" <?= $setting['value'] === '0' ? 'selected' : '' ?>>Disabled</option>
                                    <option value="1" <?= $setting['value'] === '1' ? 'selected' : '' ?>>Enabled</option>
                                </select>
                                <?php else: ?>
                                <input type="text" name="<?= htmlspecialchars($setting['key']) ?>" class="form-control" value="<?= htmlspecialchars($setting['value'] ?? '') ?>">
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="tab-pane" id="seo">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Default Meta Title</label>
                                <input type="text" name="meta_title" class="form-control" value="<?= htmlspecialchars((new Setting())->get('meta_title', 'general', '')) ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Default Meta Description</label>
                                <textarea name="meta_description" class="form-control" rows="2"><?= htmlspecialchars((new Setting())->get('meta_description', 'general', '')) ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="regional">
                        <?php
                        $timezoneSetting = ['key' => 'timezone', 'value' => (new Setting())->get('timezone', 'general', 'UTC')];
                        $dateFormat = ['key' => 'date_format', 'value' => (new Setting())->get('date_format', 'general', 'Y-m-d')];
                        $timeFormat = ['key' => 'time_format', 'value' => (new Setting())->get('time_format', 'general', 'H:i:s')];
                        ?>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Timezone</label>
                                <select name="timezone" class="form-select">
                                    <option value="UTC" <?= $timezoneSetting['value'] === 'UTC' ? 'selected' : '' ?>>UTC</option>
                                    <option value="America/New_York" <?= $timezoneSetting['value'] === 'America/New_York' ? 'selected' : '' ?>>Eastern (US)</option>
                                    <option value="America/Chicago" <?= $timezoneSetting['value'] === 'America/Chicago' ? 'selected' : '' ?>>Central (US)</option>
                                    <option value="America/Denver" <?= $timezoneSetting['value'] === 'America/Denver' ? 'selected' : '' ?>>Mountain (US)</option>
                                    <option value="America/Los_Angeles" <?= $timezoneSetting['value'] === 'America/Los_Angeles' ? 'selected' : '' ?>>Pacific (US)</option>
                                    <option value="Europe/London" <?= $timezoneSetting['value'] === 'Europe/London' ? 'selected' : '' ?>>London</option>
                                    <option value="Europe/Berlin" <?= $timezoneSetting['value'] === 'Europe/Berlin' ? 'selected' : '' ?>>Berlin</option>
                                    <option value="Asia/Kolkata" <?= $timezoneSetting['value'] === 'Asia/Kolkata' ? 'selected' : '' ?>>India (IST)</option>
                                    <option value="Asia/Tokyo" <?= $timezoneSetting['value'] === 'Asia/Tokyo' ? 'selected' : '' ?>>Tokyo</option>
                                    <option value="Australia/Sydney" <?= $timezoneSetting['value'] === 'Australia/Sydney' ? 'selected' : '' ?>>Sydney</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Date Format</label>
                                <input type="text" name="date_format" class="form-control" value="<?= htmlspecialchars($dateFormat['value']) ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Time Format</label>
                                <input type="text" name="time_format" class="form-control" value="<?= htmlspecialchars($timeFormat['value']) ?>">
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Save Settings</button>
            </form>
        </div>
    </div>
</div>
