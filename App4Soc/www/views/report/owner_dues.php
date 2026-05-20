<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Owner Dues Report</h5>
    <button class="btn btn-secondary" onclick="printElement('duesTable')"><i class="bi bi-printer"></i> Print</button>
</div>

<div class="widget-card" id="duesTable">
    <table class="table table-sm datatable">
        <thead><tr><th>Flat</th><th>Owner</th><th>Mobile</th><th>Last Bill</th><th>Outstanding</th></tr></thead>
        <tbody>
            <?php foreach ($dues as $d): ?>
            <tr class="<?= $d['outstanding'] > 0 ? 'table-danger' : '' ?>">
                <td><?= e($d['wing_name'] ?? '') ?>-<?= e($d['flat_number']) ?></td>
                <td><?= e($d['owner_name'] ?? 'N/A') ?></td>
                <td><?= e($d['mobile'] ?? '-') ?></td>
                <td><?= formatMoney($d['last_bill']) ?></td>
                <td><strong><?= formatMoney($d['outstanding']) ?></strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
