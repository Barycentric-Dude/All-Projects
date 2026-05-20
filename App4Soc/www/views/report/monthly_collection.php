<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Monthly Collection Report</h5>
</div>

<div class="widget-card">
    <table class="table table-sm datatable">
        <thead><tr><th>Month</th><th>Bills</th><th>Total</th><th>Collected</th><th>Outstanding</th><th>Collection %</th></tr></thead>
        <tbody>
            <?php foreach ($data as $d): ?>
            <tr>
                <td><?= formatDate($d['month'] . '-01', 'M Y') ?></td>
                <td><?= $d['bills'] ?></td>
                <td><?= formatMoney($d['total']) ?></td>
                <td><?= formatMoney($d['paid']) ?></td>
                <td><?= formatMoney($d['outstanding']) ?></td>
                <td><?= $d['total'] > 0 ? round(($d['paid'] / $d['total']) * 100, 1) : 0 ?>%</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
