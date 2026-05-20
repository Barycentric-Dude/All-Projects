<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Card - <?= htmlspecialchars($student->first_name . ' ' . $student->last_name) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        @media print {
            @page { size: A4; margin: 15mm; }
            body { font-size: 11pt; }
            .no-print { display: none !important; }
            .page-break { page-break-after: always; }
            .border-print { border: 2px solid #000 !important; }
        }
        body { font-family: 'Times New Roman', Times, serif; background: #f8f9fa; padding: 20px; }
        .report-card-container { max-width: 800px; margin: 0 auto; background: #fff; padding: 30px; border: 2px solid #333; }
        .header-line { border-top: 3px solid #333; border-bottom: 1px solid #333; padding: 10px 0; margin: 10px 0; }
        .school-name { font-size: 20pt; font-weight: bold; text-transform: uppercase; letter-spacing: 2px; }
        .report-title { font-size: 16pt; font-weight: bold; text-align: center; border: 2px solid #333; display: inline-block; padding: 5px 30px; margin: 10px 0; }
        .info-table td { padding: 3px 10px; font-size: 10pt; }
        .info-label { font-weight: bold; width: 140px; }
        .marks-table th { background: #e9ecef; text-align: center; font-size: 10pt; }
        .marks-table td { text-align: center; font-size: 10pt; }
        .subject-cell { text-align: left !important; font-weight: 500; }
        .signature-area { margin-top: 30px; padding-top: 20px; }
        .signature-line { width: 200px; border-top: 1px solid #333; margin-top: 40px; }
    </style>
</head>
<body>
    <div class="no-print mb-3">
        <button class="btn btn-primary" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
        <button class="btn btn-secondary" onclick="window.close()"><i class="fas fa-times"></i> Close</button>
    </div>

    <div class="report-card-container">
        <div class="text-center header-line">
            <div class="school-name"><?= htmlspecialchars($settings['school_name'] ?? SITE_NAME) ?></div>
            <div class="school-address"><?= htmlspecialchars($settings['school_address'] ?? '') ?></div>
            <div class="school-contact"><?= htmlspecialchars($settings['school_phone'] ?? SITE_PHONE) ?> | <?= htmlspecialchars($settings['school_email'] ?? SITE_EMAIL) ?></div>
        </div>

        <div class="text-center">
            <div class="report-title">ACADEMIC REPORT CARD</div>
            <div class="fw-bold"><?= htmlspecialchars($exam->title) ?> (<?= date('Y', strtotime($exam->exam_date)) ?>)</div>
        </div>

        <table class="info-table w-100 mt-3">
            <tr>
                <td class="info-label">Student Name</td>
                <td>: <strong><?= htmlspecialchars($student->first_name . ' ' . $student->last_name) ?></strong></td>
                <td class="info-label">Class</td>
                <td>: <strong><?= htmlspecialchars($student->class_name ?? '-') ?></strong></td>
            </tr>
            <tr>
                <td class="info-label">Student ID</td>
                <td>: <?= htmlspecialchars($student->student_id) ?></td>
                <td class="info-label">Division</td>
                <td>: <?= htmlspecialchars($student->division_name ?? '-') ?></td>
            </tr>
            <tr>
                <td class="info-label">Roll Number</td>
                <td>: <?= htmlspecialchars($student->roll_number ?? '-') ?></td>
                <td class="info-label">Exam Date</td>
                <td>: <?= formatDate($exam->exam_date) ?></td>
            </tr>
        </table>

        <table class="table table-bordered marks-table mt-3">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th style="text-align:left;">Subject</th>
                    <th>Max. Marks</th>
                    <th>Marks Obtained</th>
                    <th>Percentage</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; ?>
                <?php foreach ($subject_rows as $row): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td class="subject-cell"><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= $row['max_marks'] ?></td>
                    <td><strong><?= $row['marks'] ?></strong></td>
                    <td><?= $row['percentage'] ?>%</td>
                    <td><strong><?= $row['grade'] ?></strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="2" class="text-end">Total</td>
                    <td><?= $max_marks ?></td>
                    <td><?= $total_marks ?></td>
                    <td><?= $overall_pct ?>%</td>
                    <td><?= $overall_grade ? $overall_grade->grade : '-' ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="row mt-2">
            <div class="col-4">
                <strong>Percentage:</strong> <?= $overall_pct ?>%
            </div>
            <div class="col-4">
                <strong>Grade:</strong> <?= $overall_grade ? $overall_grade->grade . ' (' . $overall_grade->name . ')' : '-' ?>
            </div>
            <div class="col-4">
                <strong>Rank:</strong> <?= $rank ?>
            </div>
        </div>

        <?php if ($overall_grade && !empty($overall_grade->description)): ?>
        <div class="mt-2 p-2" style="background:#f8f9fa;">
            <em><?= htmlspecialchars($overall_grade->description) ?></em>
        </div>
        <?php endif; ?>

        <div class="row signature-area">
            <div class="col-4 text-center">
                <div class="signature-line mx-auto"></div>
                <div>Class Teacher</div>
            </div>
            <div class="col-4 text-center">
                <div class="signature-line mx-auto"></div>
                <div>Principal</div>
            </div>
            <div class="col-4 text-center">
                <div class="signature-line mx-auto"></div>
                <div>Parent/Guardian</div>
            </div>
        </div>

        <div class="text-center text-muted mt-3" style="font-size:8pt; border-top:1px solid #ccc; padding-top:8px;">
            This is a computer-generated document. Generated on: <?= date('d M Y h:i A') ?>
        </div>
    </div>
</body>
</html>
