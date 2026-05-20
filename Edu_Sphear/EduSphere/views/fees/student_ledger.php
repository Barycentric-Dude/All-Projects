<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h6 class="m-0 fw-bold">Student Fee Ledger</h6>
                    <small class="text-muted"><?= $student->student_id ?></small>
                </div>
                <div>
                    <a href="<?= baseUrl('fees/assign/' . $student->id) ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus-circle"></i> Assign Fees
                    </a>
                    <a href="<?= baseUrl('fees/collections?student_id=' . $student->id) ?>" class="btn btn-success btn-sm">
                        <i class="fas fa-money-bill-wave"></i> Collect Payment
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5 class="fw-bold"><?= $student->first_name ?> <?= $student->last_name ?></h5>
                        <p class="mb-1">
                            <span class="badge bg-secondary"><?= $student->student_id ?></span>
                            <span class="badge bg-info"><?= $student->class_name ?? 'N/A' ?></span>
                            <?php if ($student->division_name): ?>
                                <span class="badge bg-secondary"><?= $student->division_name ?></span>
                            <?php endif; ?>
                        </p>
                        <?php if ($student->phone): ?>
                            <p class="mb-0 small"><i class="fas fa-phone"></i> <?= $student->phone ?></p>
                        <?php endif; ?>
                        <?php if ($student->email): ?>
                            <p class="mb-0 small"><i class="fas fa-envelope"></i> <?= $student->email ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="p-2 bg-light rounded">
                                    <div class="text-muted small">Total Assigned</div>
                                    <div class="h5 mb-0 fw-bold"><?= formatMoney($summary->total_assigned) ?></div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 bg-light rounded">
                                    <div class="text-muted small">Total Paid</div>
                                    <div class="h5 mb-0 fw-bold text-success"><?= formatMoney($summary->total_paid) ?></div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 bg-light rounded">
                                    <div class="text-muted small">Outstanding</div>
                                    <div class="h5 mb-0 fw-bold <?= $summary->total_due > 0 ? 'text-danger' : 'text-success' ?>">
                                        <?= formatMoney($summary->total_due) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if ($summary->total_due > 0): ?>
                    <div class="alert alert-danger d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Outstanding Amount: <?= formatMoney($summary->total_due) ?></strong>
                        <a href="<?= baseUrl('fees/collections?student_id=' . $student->id) ?>" class="btn btn-danger btn-sm ms-auto">
                            <i class="fas fa-money-bill-wave"></i> Pay Now
                        </a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-success d-flex align-items-center">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>No Outstanding Dues. All fees paid.</strong>
                    </div>
                <?php endif; ?>

                <h6 class="fw-bold mt-4 mb-3">Fee Assignments</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-hover align-middle table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Category</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Paid</th>
                                <th class="text-end">Due</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($invoices) > 0): ?>
                                <?php foreach ($invoices as $inv): ?>
                                    <tr class="<?= $inv->status === 'paid' ? 'table-success' : ($inv->status === 'partial' ? 'table-warning' : ($inv->due_amount > 0 && strtotime($inv->due_date) < time() ? 'table-danger' : '')) ?>">
                                        <td><?= $inv->category_name ?? 'Fee' ?></td>
                                        <td class="text-end"><?= formatMoney($inv->total_amount) ?></td>
                                        <td class="text-end text-success"><?= formatMoney($inv->paid_amount) ?></td>
                                        <td class="text-end fw-semibold <?= $inv->due_amount > 0 ? 'text-danger' : '' ?>"><?= formatMoney($inv->due_amount) ?></td>
                                        <td><?= formatDate($inv->due_date) ?></td>
                                        <td><?= getStatusBadge($inv->status) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">No fees assigned yet</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <h6 class="fw-bold mb-3">Payment History</h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Receipt #</th>
                                <th class="text-end">Amount</th>
                                <th>Method</th>
                                <th style="width: 80px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($payments) > 0): ?>
                                <?php foreach ($payments as $p): ?>
                                    <tr>
                                        <td><?= formatDateTime($p->created_at) ?></td>
                                        <td><span class="badge bg-dark"><?= $p->receipt_no ?></span></td>
                                        <td class="text-end fw-semibold text-success"><?= formatMoney($p->amount) ?></td>
                                        <td><span class="badge bg-info"><?= ucfirst($p->payment_method) ?></span></td>
                                        <td>
                                            <a href="<?= baseUrl('fees/receipt/' . $p->id) ?>" class="btn btn-sm btn-outline-secondary" target="_blank">
                                                <i class="fas fa-print"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">No payments recorded yet</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
