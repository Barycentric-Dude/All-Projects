<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Staff Attendance</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#attModal"><i class="bi bi-plus-lg"></i> Mark Attendance</button>
</div>

<div class="table-container">
    <table class="table table-hover datatable">
        <thead><tr><th>Staff</th><th>Date</th><th>Status</th><th>Remarks</th></tr></thead>
        <tbody>
            <?php foreach ($records as $r): ?>
            <tr>
                <td><?= e($r['staff_name']) ?></td>
                <td><?= formatDate($r['attendance_date']) ?></td>
                <td><?= statusBadge($r['status']) ?></td>
                <td><?= e($r['remarks'] ?: '-') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Attendance Modal -->
<div class="modal fade" id="attModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= url('staff/atendance/store') ?>">
                <div class="modal-header"><h5>Mark Attendance</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Staff</label><select name="staff_id" class="form-control" required><?php foreach($staff as $s): ?><option value="<?=$s['id']?>"><?=e($s['staff_name'])?></option><?php endforeach; ?></select></div>
                    <div class="mb-3"><label class="form-label">Date</label><input type="date" name="attendance_date" class="form-control" value="<?=date('Y-m-d')?>" required></div>
                    <div class="mb-3"><label class="form-label">Status</label><select name="status" class="form-control"><option value="present">Present</option><option value="absent">Absent</option><option value="leave">Leave</option><option value="half_day">Half Day</option></select></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Save</button></div>
            </form>
        </div>
    </div>
</div>
