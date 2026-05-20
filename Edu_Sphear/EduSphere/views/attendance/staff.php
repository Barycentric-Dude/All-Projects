<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Staff Attendance' ?></h5>
    <a href="<?= baseUrl('attendance/staff-report') ?>" class="btn btn-outline-info btn-sm">
        <i class="fas fa-chart-bar"></i> Staff Report
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 bg-primary text-white shadow-sm h-100">
            <div class="card-body text-center py-4">
                <i class="fas fa-calendar-day fa-3x mb-2"></i>
                <h6>Today</h6>
                <h4><?= date('d M Y') ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 bg-<?= $todayRecord ? ($todayRecord->check_out ? 'secondary' : 'success') : 'warning' ?> text-white shadow-sm h-100">
            <div class="card-body text-center py-4">
                <i class="fas fa-<?= $todayRecord ? 'check-circle' : 'clock' ?> fa-3x mb-2"></i>
                <h6>Status</h6>
                <h4>
                    <?php if ($todayRecord): ?>
                        <?= $todayRecord->check_out ? 'Completed' : 'Checked In' ?>
                    <?php else: ?>
                        Not Checked In
                    <?php endif; ?>
                </h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 bg-info text-white shadow-sm h-100">
            <div class="card-body text-center py-4">
                <i class="fas fa-clock fa-3x mb-2"></i>
                <h6><?= $todayRecord && $todayRecord->check_in ? 'Check In' : 'Current Time' ?></h6>
                <h4>
                    <?php if ($todayRecord && $todayRecord->check_in): ?>
                        <?= date('h:i A', strtotime($todayRecord->check_in)) ?>
                    <?php else: ?>
                        <?= date('h:i A') ?>
                    <?php endif; ?>
                </h4>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-4">
                <?php if (!$todayRecord || !$todayRecord->check_in): ?>
                    <form method="POST" action="<?= baseUrl('attendance/staff-attendance') ?>" style="display:inline;">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <input type="hidden" name="action" value="checkin">
                        <button type="submit" class="btn btn-success btn-lg px-5 me-3">
                            <i class="fas fa-sign-in-alt"></i> Check In
                        </button>
                    </form>
                <?php endif; ?>
                <?php if ($todayRecord && $todayRecord->check_in && !$todayRecord->check_out): ?>
                    <form method="POST" action="<?= baseUrl('attendance/staff-attendance') ?>" style="display:inline;">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <input type="hidden" name="action" value="checkout">
                        <button type="submit" class="btn btn-danger btn-lg px-5">
                            <i class="fas fa-sign-out-alt"></i> Check Out
                        </button>
                    </form>
                <?php endif; ?>
                <?php if ($todayRecord && $todayRecord->check_in && $todayRecord->check_out): ?>
                    <div class="text-muted">
                        <i class="fas fa-check-circle text-success fa-2x mb-2"></i>
                        <p class="mb-0 fw-semibold">Today's attendance completed</p>
                        <small>Check In: <?= date('h:i A', strtotime($todayRecord->check_in)) ?> |
                               Check Out: <?= date('h:i A', strtotime($todayRecord->check_out)) ?></small>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="mb-0"><i class="fas fa-calendar-week me-2"></i>This Week Attendance</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Day</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Duration</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($weekRecords)): ?>
                        <?php foreach ($weekRecords as $w): ?>
                            <?php
                            $duration = '';
                            if ($w->check_in && $w->check_out) {
                                $in = strtotime($w->check_in);
                                $out = strtotime($w->check_out);
                                $diff = $out - $in;
                                $hours = floor($diff / 3600);
                                $mins = floor(($diff % 3600) / 60);
                                $duration = $hours . 'h ' . $mins . 'm';
                            }
                            ?>
                            <tr>
                                <td><?= formatDate($w->attendance_date) ?></td>
                                <td><?= date('l', strtotime($w->attendance_date)) ?></td>
                                <td><?= $w->check_in ? date('h:i A', strtotime($w->check_in)) : '-' ?></td>
                                <td><?= $w->check_out ? date('h:i A', strtotime($w->check_out)) : '-' ?></td>
                                <td><?= $duration ?: '-' ?></td>
                                <td><?= getStatusBadge($w->status) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">No attendance records for this week</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
