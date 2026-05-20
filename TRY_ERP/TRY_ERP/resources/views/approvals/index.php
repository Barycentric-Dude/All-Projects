<?php $title = 'Approval Requests'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-check2-circle me-2"></i>Approval Requests</h4>
    <div class="btn-group">
        <a href="/approvals?status=ALL" class="btn btn-sm <?= ($status ?? 'PENDING') == 'ALL' ? 'btn-secondary' : 'btn-outline-secondary' ?>">All</a>
        <a href="/approvals?status=PENDING" class="btn btn-sm <?= ($status ?? 'PENDING') == 'PENDING' ? 'btn-warning' : 'btn-outline-warning' ?>">Pending</a>
        <a href="/approvals?status=APPROVED" class="btn btn-sm <?= $status == 'APPROVED' ? 'btn-success' : 'btn-outline-success' ?>">Approved</a>
        <a href="/approvals?status=REJECTED" class="btn btn-sm <?= $status == 'REJECTED' ? 'btn-danger' : 'btn-outline-danger' ?>">Rejected</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Module</th>
                        <th>Ref. ID</th>
                        <th class="text-end">Amount</th>
                        <th>Requested By</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($requests)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No <?= strtolower($status ?? 'PENDING') ?> requests</td></tr>
                    <?php else: ?>
                    <?php foreach ($requests as $r): ?>
                    <tr>
                        <td><?= format_date($r->created_at) ?></td>
                        <td><span class="badge bg-info"><?= e($r->reference_type ?: $r->module) ?></span></td>
                        <td><a href="/vouchers/view/<?= $r->reference_id ?>">#<?= $r->reference_id ?></a></td>
                        <td class="text-end fw-bold"><?= number_format($r->amount ?? 0, 2) ?></td>
                        <td><?= e($r->requested_by_name ?? 'System') ?></td>
                        <td>
                            <?php if ($r->status == 'PENDING'): ?><span class="badge bg-warning text-dark">Pending</span>
                            <?php elseif ($r->status == 'APPROVED'): ?><span class="badge bg-success">Approved</span>
                            <?php elseif ($r->status == 'REJECTED'): ?><span class="badge bg-danger">Rejected</span>
                            <?php else: ?><span class="badge bg-secondary"><?= e($r->status) ?></span><?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($r->status == 'PENDING'): ?>
                            <div class="btn-group btn-group-sm">
                                <form method="POST" action="/approvals/approve/<?= $r->id ?>" class="d-inline" onsubmit="return confirm('Approve this request?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-success" title="Approve"><i class="bi bi-check-lg"></i></button>
                                </form>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal<?= $r->id ?>" title="Reject"><i class="bi bi-x-lg"></i></button>
                            </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php foreach ($requests as $r): ?>
<?php if ($r->status == 'PENDING'): ?>
<div class="modal fade" id="rejectModal<?= $r->id ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/approvals/reject/<?= $r->id ?>">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title">Reject Request #<?= $r->id ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Remarks <span class="text-danger">*</span></label>
                    <textarea name="remarks" class="form-control" rows="3" required placeholder="Reason for rejection"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
<?php endforeach; ?>
