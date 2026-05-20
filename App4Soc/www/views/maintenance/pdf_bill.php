<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bill - <?= e($bill['bill_no']) ?></title>
    <style>
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 12px; color: #333; padding: 30px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #3b82f6; padding-bottom: 15px; }
        .header h2 { margin: 0; color: #1e293b; }
        .header p { margin: 3px 0; color: #64748b; font-size: 11px; }
        .details { width: 100%; margin-bottom: 20px; }
        .details td { padding: 3px 8px; vertical-align: top; }
        .bill-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        .bill-table th { background: #3b82f6; color: #fff; padding: 8px; text-align: left; }
        .bill-table td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; }
        .bill-table .total-row { background: #f1f5f9; font-weight: bold; }
        .summary { margin-top: 20px; }
        .summary table { width: 300px; margin-left: auto; }
        .summary td { padding: 4px 8px; }
        .footer { text-align: center; margin-top: 40px; color: #94a3b8; font-size: 10px; border-top: 1px solid #e2e8f0; padding-top: 15px; }
        .watermark { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); opacity: 0.03; font-size: 100px; }
    </style>
</head>
<body>
    <div class="header">
        <h2><?= e($society['society_name'] ?? 'Society') ?></h2>
        <p><?= e($society['address'] ?? '') ?>, <?= e($society['city'] ?? '') ?> - <?= e($society['pincode'] ?? '') ?></p>
        <p>GST: <?= e($society['gst_no'] ?? 'N/A') ?> | PAN: <?= e($society['pan_no'] ?? 'N/A') ?></p>
    </div>

    <table class="details">
        <tr>
            <td><strong>Bill No:</strong> <?= e($bill['bill_no']) ?></td>
            <td><strong>Date:</strong> <?= formatDate($bill['generated_at']) ?></td>
        </tr>
        <tr>
            <td><strong>Flat:</strong> <?= e($flat['wing_name'] ?? '') ?>-<?= e($flat['flat_number']) ?></td>
            <td><strong>Month:</strong> <?= formatDate($bill['bill_month'], 'F Y') ?></td>
        </tr>
        <tr>
            <td><strong>Owner:</strong> <?= e($owner['owner_name'] ?? 'N/A') ?></td>
            <td><strong>Due Date:</strong> <?= formatDate($bill['due_date']) ?></td>
        </tr>
    </table>

    <h4>Maintenance Charges</h4>
    <table class="bill-table">
        <thead><tr><th>#</th><th>Particulars</th><th style="text-align:right">Amount (₹)</th></tr></thead>
        <tbody>
            <?php $i=1; foreach ($details as $d): ?>
            <tr><td><?= $i++ ?></td><td><?= e($d['head_name']) ?></td><td style="text-align:right"><?= number_format($d['amount'], 2) ?></td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="summary">
        <table>
            <tr><td>Opening Arrears</td><td style="text-align:right"><?= number_format($bill['opening_arrears'], 2) ?></td></tr>
            <tr><td>Current Charges</td><td style="text-align:right"><?= number_format($bill['current_charges'], 2) ?></td></tr>
            <tr><td>Penalty</td><td style="text-align:right"><?= number_format($bill['penalty'], 2) ?></td></tr>
            <tr><td>Adjustments</td><td style="text-align:right"><?= number_format($bill['adjustments'], 2) ?></td></tr>
            <tr style="font-weight:bold; border-top:2px solid #333;">
                <td>Total Payable</td><td style="text-align:right"><?= number_format($bill['total_payable'], 2) ?></td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>This is a computer-generated bill. No signature required.</p>
        <p><?= e($society['society_name'] ?? '') ?> | Society Management ERP</p>
    </div>
</body>
</html>
