<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0"><?= ucfirst($voucherType) ?> Voucher</h5>
    <a href="<?= url('accounts/vouchers') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="<?= url('accounts/vouchers/store') ?>">
    <input type="hidden" name="voucher_type" value="<?= $voucherType ?>">
    <div class="form-card">
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Voucher Date *</label>
                <input type="date" name="voucher_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-8">
                <label class="form-label">Narration</label>
                <input type="text" name="narration" class="form-control" placeholder="Description">
            </div>
        </div>

        <h6>Debit Entries</h6>
        <table class="table table-sm" id="drTable">
            <thead><tr><th>Account</th><th>Amount</th><th></th></tr></thead>
            <tbody>
                <tr>
                    <td><select name="dr_account[]" class="form-control select2"><option value="">Select Account</option><?php foreach($accounts as $a): ?><option value="<?=$a['id']?>"><?=e($a['account_name'])?></option><?php endforeach; ?></select></td>
                    <td><input type="number" step="0.01" name="dr_amount[]" class="form-control" placeholder="0.00"></td>
                    <td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove()"><i class="bi bi-x"></i></button></td>
                </tr>
            </tbody>
        </table>
        <button type="button" class="btn btn-sm btn-outline-primary mb-3" onclick="addRow('dr')"><i class="bi bi-plus"></i> Add Debit</button>

        <h6>Credit Entries</h6>
        <table class="table table-sm" id="crTable">
            <thead><tr><th>Account</th><th>Amount</th><th></th></tr></thead>
            <tbody>
                <tr>
                    <td><select name="cr_account[]" class="form-control select2"><option value="">Select Account</option><?php foreach($accounts as $a): ?><option value="<?=$a['id']?>"><?=e($a['account_name'])?></option><?php endforeach; ?></select></td>
                    <td><input type="number" step="0.01" name="cr_amount[]" class="form-control" placeholder="0.00"></td>
                    <td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove()"><i class="bi bi-x"></i></button></td>
                </tr>
            </tbody>
        </table>
        <button type="button" class="btn btn-sm btn-outline-primary mb-3" onclick="addRow('cr')"><i class="bi bi-plus"></i> Add Credit</button>

        <div class="row">
            <div class="col-md-4">
                <label class="form-label">Total Amount</label>
                <input type="number" step="0.01" name="total_amount" class="form-control" id="totalAmount" required>
            </div>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Post Voucher</button>
    </div>
</form>

<script>
function addRow(type) {
    const opts = document.querySelector('.select2').innerHTML;
    const tbody = document.querySelector('#' + type + 'Table tbody');
    const tr = document.createElement('tr');
    tr.innerHTML = `<td><select name="${type}_account[]" class="form-control">${opts}</select></td>
        <td><input type="number" step="0.01" name="${type}_amount[]" class="form-control" placeholder="0.00"></td>
        <td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove()"><i class="bi bi-x"></i></button></td>`;
    tbody.appendChild(tr);
}
</script>
