<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Academic Years' ?></h5>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#yearModal">
        <i class="fas fa-plus"></i> Add Academic Year
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="yearsTable">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Current</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($academicYears)): ?>
                        <?php foreach ($academicYears as $year): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($year->name) ?></strong></td>
                                <td><?= formatDate($year->start_date) ?></td>
                                <td><?= formatDate($year->end_date) ?></td>
                                <td>
                                    <?php if ($year->is_current): ?>
                                        <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Current</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">No</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $now = time();
                                    $start = strtotime($year->start_date);
                                    $end = strtotime($year->end_date);
                                    if ($now < $start):
                                    ?>
                                        <span class="badge bg-info">Upcoming</span>
                                    <?php elseif ($now > $end): ?>
                                        <span class="badge bg-secondary">Completed</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Ongoing</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!$year->is_current): ?>
                                        <button type="button" class="btn btn-sm btn-success btn-set-current"
                                                data-id="<?= $year->id ?>" data-name="<?= htmlspecialchars($year->name) ?>"
                                                title="Set as Current">
                                            <i class="fas fa-check"></i> Set Current
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-sm btn-success" disabled>
                                            <i class="fas fa-check-circle"></i> Current
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">No academic years defined</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<form id="setCurrentForm" method="POST" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<div class="modal fade" id="yearModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="yearForm" method="POST" action="<?= baseUrl('academics/academic-year-create') ?>">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Add Academic Year</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Year Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required maxlength="100"
                               placeholder="e.g. 2025-2026">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Start Date <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">End Date <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#yearsTable').DataTable({
            ordering: true,
            pageLength: 25,
            searching: false,
            language: { lengthMenu: "Show _MENU_ entries" }
        });

        $(document).on('click', '.btn-set-current', function () {
            const id = $(this).data('id');
            const name = $(this).data('name');
            if (confirm('Set "' + name + '" as the current academic year?')) {
                const form = $('#setCurrentForm');
                form.attr('action', '<?= baseUrl('academics/academic-year-set-current/') ?>' + id);
                form.submit();
            }
        });

        $('#yearForm').on('submit', function (e) {
            e.preventDefault();
            const form = $(this);
            const data = form.serialize();

            $.post(form.attr('action'), data, function (res) {
                if (res.success) {
                    $('#yearModal').modal('hide');
                    location.reload();
                } else {
                    alert(res.message || 'Failed to create academic year');
                }
            }).fail(function (xhr) {
                const res = xhr.responseJSON;
                let msg = 'An error occurred';
                if (res?.errors) {
                    msg = Object.values(res.errors).flat().join('\n');
                } else if (res?.message) {
                    msg = res.message;
                }
                alert(msg);
            });
        });
    });
</script>
