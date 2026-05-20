<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?> - <?= htmlspecialchars($appName) ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 11pt; color: #000; padding: 20px; }
        .print-header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .print-header h1 { font-size: 16pt; }
        .print-header h2 { font-size: 13pt; font-weight: normal; }
        .print-header .meta { font-size: 10pt; color: #555; margin-top: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 4px 8px; text-align: left; font-size: 10pt; }
        th { background: #eee; font-weight: bold; text-align: center; }
        td.num { text-align: right; }
        td.amt { text-align: right; font-family: 'Courier New', monospace; }
        .total-row td { font-weight: bold; border-top: 2px solid #000; }
        .grand-total { font-weight: bold; border-top: 3px double #000; }
        .print-footer { text-align: center; margin-top: 30px; padding-top: 10px; border-top: 1px solid #ccc; font-size: 9pt; color: #888; }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
        .no-print { margin-bottom: 10px; }
        .no-print button { padding: 6px 16px; cursor: pointer; }
    </style>
</head>
<body>
<div class="no-print">
    <button onclick="window.print()">Print / Save PDF</button>
    <button onclick="history.back()">Back</button>
</div>
<div class="print-header">
    <h1><?= htmlspecialchars($appName) ?></h1>
    <h2><?= htmlspecialchars($entity->name ?? '') ?></h2>
    <div class="meta"><?= htmlspecialchars($title) ?> | Generated: <?= date('d-m-Y H:i') ?></div>
</div>
