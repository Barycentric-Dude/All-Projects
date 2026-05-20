<?php $title = $voucherType->name; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-journal-plus me-2"></i>New <?= e($voucherType->name) ?></h4>
    <a href="/vouchers" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="/vouchers" id="voucherForm">
            <?= csrf_field() ?>
            <input type="hidden" name="voucher_type_id" value="<?= $voucherType->id ?>">
            <input type="hidden" name="voucher_number" value="<?= e($voucherNumber) ?>">

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label">Voucher Number</label>
                    <input type="text" class="form-control" value="<?= e($voucherNumber) ?>" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" name="voucher_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Currency</label>
                    <select name="currency_code" class="form-select">
                        <option value="INR">INR</option>
                        <option value="USD">USD</option>
                        <option value="EUR">EUR</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Ref. Number</label>
                    <input type="text" name="reference_number" class="form-control">
                </div>
            </div>

            <!-- Voucher Lines -->
            <div class="table-responsive mb-3">
                <table class="table table-bordered" id="voucherLines">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%">#</th>
                            <th style="width:30%">Account</th>
                            <th style="width:25%">Description</th>
                            <th style="width:15%">Debit</th>
                            <th style="width:15%">Credit</th>
                            <?php foreach ($dimensionGroups as $dg): ?>
                                <th><?= e($dg['dimension']->name) ?></th>
                            <?php endforeach; ?>
                            <th style="width:5%"></th>
                        </tr>
                    </thead>
                    <tbody id="voucherLinesBody">
                        <tr class="voucher-line">
                            <td class="line-number">1</td>
                            <td>
                                <select name="lines[0][account_id]" class="form-select form-select-sm account-select" required>
                                    <option value="">Select Account</option>
                                    <?php foreach ($accounts as $a): ?>
                                        <option value="<?= $a->id ?>"><?= e($a->account_code) ?> - <?= e($a->account_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="lines[0][description]" class="form-control form-control-sm" placeholder="Description">
                            </td>
                            <td>
                                <input type="number" name="lines[0][debit]" class="form-control form-control-sm debit-input" step="0.01" min="0" value="0" onchange="updateTotals()">
                            </td>
                            <td>
                                <input type="number" name="lines[0][credit]" class="form-control form-control-sm credit-input" step="0.01" min="0" value="0" onchange="updateTotals()">
                            </td>
                            <?php foreach ($dimensionGroups as $dg): ?>
                                <td>
                                    <select name="lines[0][dimensions][<?= $dg['dimension']->id ?>]" class="form-select form-select-sm">
                                        <option value="">--</option>
                                        <?php if (isset($dg['values'])): ?>
                                            <?php foreach ($dg['values'] as $dv): ?>
                                                <option value="<?= $dv->value_id ?>"><?= e($dv->value_name) ?></option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </td>
                            <?php endforeach; ?>
                            <td>
                                <button type="button" class="btn btn-sm btn-danger" onclick="removeLine(this)"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mb-3">
                <button type="button" class="btn btn-outline-success btn-sm" onclick="addLine()"><i class="bi bi-plus-lg me-1"></i>Add Line</button>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="fw-bold">Total Debit:</label>
                    <h4 class="text-primary" id="totalDebit">0.00</h4>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Total Credit:</label>
                    <h4 class="text-danger" id="totalCredit">0.00</h4>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Difference:</label>
                    <h4 id="difference" class="text-success">0.00</h4>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Narration</label>
                <textarea name="narration" class="form-control" rows="2"></textarea>
            </div>

            <div>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Save Voucher</button>
                <a href="/vouchers" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
let lineIndex = 1;

function addLine() {
    const template = document.querySelector('.voucher-line');
    const clone = template.cloneNode(true);
    const newIndex = lineIndex++;

    clone.querySelectorAll('[name]').forEach(el => {
        el.name = el.name.replace('[0]', '[' + newIndex + ']');
        el.value = '';
    });
    clone.querySelector('.line-number').textContent = newIndex + 1;
    clone.querySelector('.debit-input').value = '0';
    clone.querySelector('.credit-input').value = '0';
    document.getElementById('voucherLinesBody').appendChild(clone);
}

function removeLine(btn) {
    const rows = document.querySelectorAll('.voucher-line');
    if (rows.length <= 1) {
        alert('At least one line is required');
        return;
    }
    btn.closest('tr').remove();
    renumberLines();
    updateTotals();
}

function renumberLines() {
    document.querySelectorAll('.voucher-line .line-number').forEach((el, i) => {
        el.textContent = i + 1;
    });
}

function updateTotals() {
    let totalDebit = 0, totalCredit = 0;
    document.querySelectorAll('.debit-input').forEach(el => totalDebit += parseFloat(el.value) || 0);
    document.querySelectorAll('.credit-input').forEach(el => totalCredit += parseFloat(el.value) || 0);
    document.getElementById('totalDebit').textContent = totalDebit.toFixed(2);
    document.getElementById('totalCredit').textContent = totalCredit.toFixed(2);
    const diff = totalDebit - totalCredit;
    const diffEl = document.getElementById('difference');
    diffEl.textContent = diff.toFixed(2);
    diffEl.className = Math.abs(diff) < 0.01 ? 'text-success' : 'text-danger';
}

document.getElementById('voucherForm').addEventListener('submit', function(e) {
    const diff = parseFloat(document.getElementById('difference').textContent);
    if (Math.abs(diff) > 0.01) {
        e.preventDefault();
        alert('Debit and Credit must be equal. Difference: ' + diff.toFixed(2));
    }
});
</script>
