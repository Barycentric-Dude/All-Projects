<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 fw-bold">Select Student</h6>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Search Student</label>
                <select name="student_id" class="form-select" id="studentSelect" required>
                    <option value="">Search by name, ID, or roll number...</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-search"></i> Load
                </button>
            </div>
        </form>
    </div>
</div>

<?php if (isset($student) && $student): ?>
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold">Student Fee Summary</h6>
                    <span class="badge bg-secondary"><?= $student->student_id ?></span>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <h5 class="fw-bold"><?= $student->first_name ?> <?= $student->last_name ?></h5>
                            <p class="mb-1 text-muted">
                                <i class="fas fa-graduation-cap"></i> <?= $student->class_name ?? 'N/A' ?>
                                <?= $student->division_name ? ' - ' . $student->division_name : '' ?>
                            </p>
                        </div>
                        <div class="col-md-8">
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="p-3 bg-light rounded">
                                        <div class="text-muted small">Total Due</div>
                                        <div class="h5 mb-0 fw-bold"><?= formatMoney($totalDue) ?></div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-3 bg-light rounded">
                                        <div class="text-muted small">Total Paid</div>
                                        <div class="h5 mb-0 fw-bold text-success"><?= formatMoney($totalPaid) ?></div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-3 bg-light rounded">
                                        <div class="text-muted small">Outstanding</div>
                                        <div class="h5 mb-0 fw-bold <?= $outstanding > 0 ? 'text-danger' : 'text-success' ?>">
                                            <?= formatMoney($outstanding) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Fee Category</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-end">Paid</th>
                                    <th class="text-end">Due</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($invoices as $inv): ?>
                                    <tr class="<?= $inv->status === 'paid' ? 'table-success' : ($inv->status === 'partial' ? 'table-warning' : '') ?>">
                                        <td><?= $inv->category_name ?? 'Fee' ?></td>
                                        <td class="text-end"><?= formatMoney($inv->total_amount) ?></td>
                                        <td class="text-end"><?= formatMoney($inv->paid_amount) ?></td>
                                        <td class="text-end fw-semibold <?= $inv->due_amount > 0 ? 'text-danger' : '' ?>"><?= formatMoney($inv->due_amount) ?></td>
                                        <td><?= formatDate($inv->due_date) ?></td>
                                        <td><?= getStatusBadge($inv->status) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($outstanding > 0): ?>
                        <div class="card border-primary">
                            <div class="card-header py-2 bg-primary text-white">
                                <h6 class="m-0"><i class="fas fa-money-bill-wave"></i> Record Payment</h6>
                            </div>
                            <div class="card-body">
                                <form id="paymentForm" class="row g-3">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <input type="hidden" name="student_id" value="<?= $student->id ?>">

                                    <div class="col-md-4">
                                        <label class="form-label">Amount <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><?= defined('CURRENCY_SYMBOL') ? CURRENCY_SYMBOL : '$' ?></span>
                                            <input type="number" name="amount" class="form-control" step="0.01" min="0.01"
                                                   max="<?= $outstanding ?>" required
                                                   placeholder="Max: <?= formatMoney($outstanding, false) ?>">
                                        </div>
                                        <small class="text-muted">Outstanding: <?= formatMoney($outstanding) ?></small>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Payment Method <span class="text-danger">*</span></label>
                                        <select name="payment_method" class="form-select" required>
                                            <option value="">Select Method</option>
                                            <?php foreach ($paymentMethods as $val => $label): ?>
                                                <option value="<?= $val ?>"><?= $label ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Transaction ID</label>
                                        <input type="text" name="transaction_id" class="form-control" placeholder="Ref/Transaction ID">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Reference Number</label>
                                        <input type="text" name="reference_number" class="form-control" placeholder="Cheque/DD No.">
                                    </div>

                                    <div class="col-md-8">
                                        <label class="form-label">Notes</label>
                                        <input type="text" name="notes" class="form-control" placeholder="Payment notes (optional)">
                                    </div>

                                    <div class="col-12">
                                        <button type="submit" class="btn btn-success" id="submitPayment">
                                            <i class="fas fa-check-circle"></i> Record Payment & Generate Receipt
                                        </button>
                                    </div>
                                </form>

                                <div id="paymentResult" class="mt-3" style="display:none"></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold">Quick Links</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="<?= baseUrl('fees/student-ledger/' . $student->id) ?>" class="btn btn-outline-primary">
                            <i class="fas fa-book"></i> View Ledger
                        </a>
                        <a href="<?= baseUrl('fees/assign/' . $student->id) ?>" class="btn btn-outline-info">
                            <i class="fas fa-plus-circle"></i> Assign Fees
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php elseif ($studentId): ?>
    <div class="alert alert-warning">Student not found. Please select a valid student.</div>
<?php endif; ?>

<script>
$(document).ready(function () {
    $('#studentSelect').select2({
        ajax: {
            url: '<?= baseUrl('students/search') ?>',
            dataType: 'json',
            data: function (params) {
                return { q: params.term, limit: 20 };
            },
            processResults: function (res) {
                if (res.success && res.data) {
                    return {
                        results: res.data.map(function (s) {
                            return {
                                id: s.id,
                                text: s.first_name + ' ' + s.last_name + ' (' + s.student_id + ') - ' + (s.class_name || 'N/A')
                            };
                        })
                    };
                }
                return { results: [] };
            },
            delay: 300
        },
        minimumInputLength: 2,
        theme: 'bootstrap-5',
        placeholder: 'Search by name, ID, or roll number...'
    });

    $('#paymentForm').submit(function (e) {
        e.preventDefault();
        const btn = $('#submitPayment');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');

        $.ajax({
            url: '<?= baseUrl('fees/collect') ?>',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    $('#paymentResult').removeClass('alert alert-danger').addClass('alert alert-success').html(
                        '<i class="fas fa-check-circle"></i> Payment recorded successfully! Receipt #: <strong>' + res.data.receipt_no + '</strong><br>' +
                        '<a href="<?= baseUrl('fees/receipt/') ?>' + res.data.payment_id + '" class="btn btn-sm btn-primary mt-2" target="_blank">' +
                        '<i class="fas fa-print"></i> View Receipt</a>' +
                        '<a href="<?= baseUrl('fees/collections?student_id=' . ($student->id ?? '')) ?>" class="btn btn-sm btn-secondary mt-2 ms-2">' +
                        '<i class="fas fa-redo"></i> Refresh</a>'
                    ).show();
                    $('#paymentForm')[0].reset();
                } else {
                    $('#paymentResult').removeClass('alert alert-success').addClass('alert alert-danger').html(
                        '<i class="fas fa-exclamation-circle"></i> ' + res.message
                    ).show();
                }
            },
            error: function () {
                $('#paymentResult').removeClass('alert alert-success').addClass('alert alert-danger').html(
                    '<i class="fas fa-exclamation-circle"></i> An error occurred. Please try again.'
                ).show();
            },
            complete: function () {
                btn.prop('disabled', false).html('<i class="fas fa-check-circle"></i> Record Payment & Generate Receipt');
            }
        });
    });
});
</script>
