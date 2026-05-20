<?php $title = 'Create Budget'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-pie-chart me-2"></i>Create Budget</h4>
    <a href="/budgets" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="/budgets" id="budgetForm">
            <?= csrf_field() ?>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Budget Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required>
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
                <div class="col-md-4">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control">
                </div>
            </div>

            <div class="table-responsive mb-3">
                <table class="table table-bordered" id="budgetLines">
                    <thead class="table-light">
                        <tr>
                            <th style="width:22%">Account</th>
                            <th style="width:6%">Apr</th>
                            <th style="width:6%">May</th>
                            <th style="width:6%">Jun</th>
                            <th style="width:6%">Jul</th>
                            <th style="width:6%">Aug</th>
                            <th style="width:6%">Sep</th>
                            <th style="width:6%">Oct</th>
                            <th style="width:6%">Nov</th>
                            <th style="width:6%">Dec</th>
                            <th style="width:6%">Jan</th>
                            <th style="width:6%">Feb</th>
                            <th style="width:6%">Mar</th>
                            <th style="width:8%">Total</th>
                            <th style="width:5%"></th>
                        </tr>
                    </thead>
                    <tbody id="budgetLinesBody">
                        <tr class="budget-line">
                            <td>
                                <select name="lines[0][account_id]" class="form-select form-select-sm account-select" required>
                                    <option value="">Select Account</option>
                                    <?php foreach ($accounts as $a): ?>
                                    <option value="<?= $a->id ?>"><?= e($a->account_code) ?> - <?= e($a->account_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <?php foreach (['apr','may','jun','jul','aug','sep','oct','nov','dec','jan','feb','mar'] as $m): ?>
                            <td><input type="number" name="lines[0][<?= $m ?>]" class="form-control form-control-sm budget-month" step="0.01" min="0" value="0" onchange="updateLineTotal(this)"></td>
                            <?php endforeach; ?>
                            <td class="line-total fw-bold text-end pt-2">0.00</td>
                            <td><button type="button" class="btn btn-sm btn-danger" onclick="removeBudgetLine(this)"><i class="bi bi-trash"></i></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mb-3">
                <button type="button" class="btn btn-outline-success btn-sm" onclick="addBudgetLine()"><i class="bi bi-plus-lg me-1"></i>Add Account</button>
            </div>

            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="fw-bold">Grand Total:</label>
                    <h4 class="text-primary" id="grandTotal">0.00</h4>
                </div>
            </div>

            <div class="form-check mb-4">
                <input type="checkbox" name="is_active" class="form-check-input" value="1" id="isActive" checked>
                <label class="form-check-label" for="isActive">Active</label>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Save Budget</button>
        </form>
    </div>
</div>

<script>
let budgetLineIndex = 1;
function addBudgetLine() {
    const template = document.querySelector('.budget-line').cloneNode(true);
    template.querySelectorAll('select, input').forEach(el => {
        const name = el.getAttribute('name');
        if (name) el.setAttribute('name', name.replace(/\[\d+\]/g, '[' + budgetLineIndex + ']'));
        if (el.type === 'number') el.value = '0';
        if (el.tagName === 'SELECT') el.selectedIndex = 0;
    });
    template.querySelector('.line-total').textContent = '0.00';
    template.querySelectorAll('.budget-month').forEach(el => el.onchange = function() { updateLineTotal(this); });
    document.getElementById('budgetLinesBody').appendChild(template);
    budgetLineIndex++;
}
function removeBudgetLine(btn) {
    const rows = document.querySelectorAll('.budget-line');
    if (rows.length <= 1) return;
    btn.closest('tr').remove();
    calcGrandTotal();
}
function updateLineTotal(el) {
    const row = el.closest('tr');
    let total = 0;
    row.querySelectorAll('.budget-month').forEach(inp => total += parseFloat(inp.value || 0));
    row.querySelector('.line-total').textContent = total.toFixed(2);
    calcGrandTotal();
}
function calcGrandTotal() {
    let grand = 0;
    document.querySelectorAll('.line-total').forEach(el => grand += parseFloat(el.textContent || 0));
    document.getElementById('grandTotal').textContent = grand.toFixed(2);
}
</script>
