<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Academic Calendar' ?></h5>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#holidayModal">
        <i class="fas fa-plus"></i> Add Holiday/Event
    </button>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?= baseUrl('academics/calendar') ?>" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="month" class="form-select">
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?= str_pad($m, 2, '0', STR_PAD_LEFT) ?>" <?= ($month ?? date('m')) == str_pad($m, 2, '0', STR_PAD_LEFT) ? 'selected' : '' ?>>
                            <?= date('F', mktime(0, 0, 0, $m, 1)) ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="year" class="form-select">
                    <?php for ($y = date('Y') - 2; $y <= date('Y') + 5; $y++): ?>
                        <option value="<?= $y ?>" <?= ($year ?? date('Y')) == $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> View</button>
            </div>
        </form>

        <div class="row">
            <div class="col-md-6">
                <div class="card border-info h-100">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-calendar-day me-1"></i> Holidays (<?= date('F', mktime(0, 0, 0, $month, 1)) . ' ' . $year ?>)
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($holidays)): ?>
                                        <?php foreach ($holidays as $h): ?>
                                            <tr>
                                                <td><?= formatDate($h->holiday_date) ?></td>
                                                <td><?= htmlspecialchars($h->title) ?></td>
                                                <td>
                                                    <?php
                                                    $badgeMap = ['holiday' => 'success', 'event' => 'info', 'break' => 'warning', 'exam' => 'danger'];
                                                    $badgeClass = $badgeMap[$h->type] ?? 'primary';
                                                    ?>
                                                    <span class="badge bg-<?= $badgeClass ?>"><?= ucfirst($h->type) ?></span>
                                                </td>
                                                <td><?= htmlspecialchars($h->description ?? '-') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">No holidays this month</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-primary h-100">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-calendar-alt me-1"></i> Events
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Event</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($events)): ?>
                                        <?php foreach ($events as $ev): ?>
                                            <tr>
                                                <td>
                                                    <?= formatDate($ev->event_date) ?>
                                                    <?php if ($ev->end_date && $ev->end_date != $ev->event_date): ?>
                                                        - <?= formatDate($ev->end_date) ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td><strong><?= htmlspecialchars($ev->title) ?></strong></td>
                                                <td><?= htmlspecialchars($ev->description ?? '-') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">No events this month</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="holidayModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="holidayForm" method="POST" action="<?= baseUrl('academics/holiday-create') ?>">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Add Holiday / Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required maxlength="200"
                               placeholder="e.g. Independence Day">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date <span class="text-danger">*</span></label>
                        <input type="date" name="holiday_date" class="form-control" required
                               value="<?= date('Y-m') . '-01' ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="holiday">Holiday</option>
                            <option value="event">Event</option>
                            <option value="break">Break</option>
                            <option value="exam">Exam</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2" maxlength="500"></textarea>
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
        $('#holidayForm').on('submit', function (e) {
            e.preventDefault();
            const form = $(this);
            const data = form.serialize();

            $.post(form.attr('action'), data, function (res) {
                if (res.success) {
                    $('#holidayModal').modal('hide');
                    location.reload();
                } else {
                    alert(res.message || 'Failed to add holiday');
                }
            }).fail(function (xhr) {
                const res = xhr.responseJSON;
                alert(res?.message || 'An error occurred');
            });
        });
    });
</script>
