<?php $title = $seq ? 'Edit Number Sequence' : 'New Number Sequence'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-sort-numeric-up me-2"></i><?= $title ?></h4>
    <a href="/settings/number-sequences" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="<?= $seq ? '/settings/number-sequences/update/' . $seq->id : '/settings/number-sequences' ?>" id="seqForm">
            <?= csrf_field() ?>

            <div class="row g-3 mb-4">
                <?php if ($seq): ?>
                <div class="col-md-4">
                    <label class="form-label">Voucher Type</label>
                    <input type="text" class="form-control" value="<?= e($seq->voucher_type_name) ?>" readonly>
                </div>
                <?php else: ?>
                <div class="col-md-4">
                    <label class="form-label">Voucher Type <span class="text-danger">*</span></label>
                    <select name="voucher_type_id" class="form-select" required>
                        <option value="">Select Type</option>
                        <?php foreach ($voucherTypes as $vt): ?>
                        <option value="<?= $vt->id ?>"><?= e($vt->name) ?> (<?= e($vt->short_name) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fiscal Year <span class="text-danger">*</span></label>
                    <select name="fiscal_year_id" class="form-select" required>
                        <option value="">Select FY</option>
                        <?php foreach ($fiscalYears as $fy): ?>
                        <option value="<?= $fy->id ?>"><?= e($fy->name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                <div class="col-md-4">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control" value="<?= e($seq->description ?? '') ?>" placeholder="e.g. Standard Journal Sequence">
                </div>
            </div>

            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-gear me-1"></i>Number Format</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label">Prefix</label>
                    <input type="text" name="prefix" class="form-control font-monospace" id="prefix" value="<?= e($seq->prefix ?? '') ?>" placeholder="e.g. JV-" oninput="previewSeq()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Suffix</label>
                    <input type="text" name="suffix" class="form-control font-monospace" id="suffix" value="<?= e($seq->suffix ?? '') ?>" placeholder="e.g. -IN" oninput="previewSeq()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Padding (digits)</label>
                    <input type="number" name="padding_length" class="form-control" id="padding" value="<?= $seq->padding_length ?? 4 ?>" min="1" max="10" oninput="previewSeq()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Reset Period</label>
                    <select name="reset_period" class="form-select">
                        <option value="YEARLY" <?= ($seq->reset_period ?? 'YEARLY') == 'YEARLY' ? 'selected' : '' ?>>Yearly</option>
                        <option value="MONTHLY" <?= ($seq->reset_period ?? '') == 'MONTHLY' ? 'selected' : '' ?>>Monthly</option>
                        <option value="NEVER" <?= ($seq->reset_period ?? '') == 'NEVER' ? 'selected' : '' ?>>Never</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Format Template</label>
                    <input type="text" name="format" class="form-control font-monospace" id="format" value="<?= e($seq->format ?? '{PREFIX}{NUMBER}{SUFFIX}') ?>" oninput="previewSeq()">
                    <small class="text-muted">Use <code>{PREFIX}</code>, <code>{NUMBER}</code>, <code>{SUFFIX}</code></small>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Last Used Number</label>
                    <input type="number" name="last_number" class="form-control" value="<?= $seq->last_number ?? 0 ?>" min="0">
                    <small class="text-muted">Next voucher will be #<?= ($seq->last_number ?? 0) + 1 ?></small>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" value="1" id="isActive" <?= (!isset($seq) || $seq->is_active) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isActive">Active</label>
                    </div>
                </div>
            </div>

            <!-- Preview -->
            <div class="alert alert-info" id="previewBox">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-eye me-1"></i><strong>Preview:</strong></span>
                    <span id="previewNext" class="fw-bold fs-5 font-monospace"></span>
                </div>
                <hr class="my-2">
                <small class="text-muted">Recent numbers: </small>
                <span id="previewSamples" class="small font-monospace"></span>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i><?= $seq ? 'Update' : 'Create' ?> Sequence</button>
        </form>
    </div>
</div>

<script>
function previewSeq() {
    var prefix = document.getElementById('prefix').value;
    var suffix = document.getElementById('suffix').value;
    var format = document.getElementById('format').value;
    var padding = parseInt(document.getElementById('padding').value) || 4;
    
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '/settings/number-sequences/preview', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        var d = JSON.parse(xhr.responseText);
        document.getElementById('previewNext').textContent = d.next;
        document.getElementById('previewSamples').textContent = d.samples.join(', ');
    };
    xhr.send('csrf_token=' + encodeURIComponent(document.querySelector('[name=csrf_token]').value) + '&prefix=' + encodeURIComponent(prefix) + '&suffix=' + encodeURIComponent(suffix) + '&format=' + encodeURIComponent(format) + '&padding_length=' + padding + '&last_number=0');
}
setTimeout(previewSeq, 100);
</script>
