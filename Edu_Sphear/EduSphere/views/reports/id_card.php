<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card - <?= htmlspecialchars($student->first_name . ' ' . $student->last_name) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        @media print {
            @page { size: 86mm 54mm; margin: 0; }
            body { margin: 0; padding: 0; }
            .no-print { display: none !important; }
        }
        body { font-family: 'Arial', sans-serif; background: #f0f0f0; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .id-card { width: 324px; height: 204px; background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%); border: 2px solid #1a5276; border-radius: 12px; position: relative; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,.15); }
        .id-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 50px; background: linear-gradient(135deg, #1a5276 0%, #2980b9 100%); border-radius: 10px 10px 0 0; }
        .id-card-inner { padding: 10px 12px; position: relative; z-index: 1; }
        .school-name-id { font-size: 9pt; font-weight: bold; color: #fff; text-align: center; margin-top: 4px; text-transform: uppercase; letter-spacing: 1px; }
        .id-type { font-size: 7pt; color: rgba(255,255,255,.8); text-align: center; margin-top: -2px; }
        .photo-box { width: 72px; height: 90px; border: 2px solid #1a5276; border-radius: 6px; float: left; margin-right: 10px; display: flex; align-items: center; justify-content: center; background: #e9ecef; overflow: hidden; }
        .photo-box img { width: 100%; height: 100%; object-fit: cover; }
        .photo-placeholder { font-size: 24pt; color: #adb5bd; }
        .details-area { margin-left: 84px; padding-top: 2px; }
        .detail-row { font-size: 7pt; margin-bottom: 1px; line-height: 1.4; }
        .detail-label { font-weight: bold; color: #1a5276; display: inline-block; width: 60px; }
        .detail-value { font-weight: 500; color: #333; }
        .student-name-id { font-size: 8pt; font-weight: bold; color: #1a5276; margin-bottom: 3px; }
        .footer-id { position: absolute; bottom: 8px; left: 12px; right: 12px; font-size: 5.5pt; color: #666; text-align: center; border-top: 1px solid #dee2e6; padding-top: 4px; }
        .validity { font-size: 6pt; color: #e74a3b; font-weight: bold; }
    </style>
</head>
<body>
    <div class="no-print mb-3 text-center">
        <button class="btn btn-primary" onclick="window.print()"><i class="fas fa-print"></i> Print ID Card</button>
        <button class="btn btn-secondary" onclick="window.close()"><i class="fas fa-times"></i> Close</button>
    </div>

    <div class="id-card">
        <div class="school-name-id"><?= htmlspecialchars($settings['school_name'] ?? SITE_NAME) ?></div>
        <div class="id-type">STUDENT IDENTITY CARD</div>

        <div class="id-card-inner" style="margin-top:8px;">
            <div class="photo-box">
                <?php if (!empty($student->photo)): ?>
                <img src="<?= uploadUrl($student->photo) ?>" alt="Photo">
                <?php else: ?>
                <div class="photo-placeholder"><i class="fas fa-user-graduate"></i></div>
                <?php endif; ?>
            </div>

            <div class="details-area">
                <div class="student-name-id"><?= htmlspecialchars(strtoupper($student->first_name . ' ' . $student->last_name)) ?></div>
                <div class="detail-row">
                    <span class="detail-label">Class</span>
                    <span class="detail-value">: <?= htmlspecialchars($student->class_name ?? '-') ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Division</span>
                    <span class="detail-value">: <?= htmlspecialchars($student->division_name ?? '-') ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Roll No</span>
                    <span class="detail-value">: <?= htmlspecialchars($student->roll_number ?? '-') ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Student ID</span>
                    <span class="detail-value">: <?= htmlspecialchars($student->student_id) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">DOB</span>
                    <span class="detail-value">: <?= formatDate($student->dob) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Blood Grp</span>
                    <span class="detail-value">: <?= htmlspecialchars($student->blood_group ?? '-') ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Gender</span>
                    <span class="detail-value">: <?= htmlspecialchars(ucfirst($student->gender ?? '-')) ?></span>
                </div>
            </div>

            <div style="clear:both;"></div>

            <div style="margin-top:4px; font-size:6.5pt;">
                <div class="detail-row">
                    <span class="detail-label">Address</span>
                    <span class="detail-value">: <?= htmlspecialchars(trim(($student->address_line1 ?? '') . ' ' . ($student->city ?? '') . ' ' . ($student->state ?? ''))) ?: '-' ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Phone</span>
                    <span class="detail-value">: <?= htmlspecialchars($student->phone ?? '-') ?></span>
                </div>
            </div>
        </div>

        <div class="footer-id">
            <span class="validity">Valid through: <?= date('d M Y', strtotime('+1 year')) ?></span>
            &nbsp;|&nbsp; <?= htmlspecialchars($settings['school_address'] ?? '') ?>
            &nbsp;|&nbsp; <?= htmlspecialchars($settings['school_phone'] ?? SITE_PHONE) ?>
        </div>
    </div>
</body>
</html>
