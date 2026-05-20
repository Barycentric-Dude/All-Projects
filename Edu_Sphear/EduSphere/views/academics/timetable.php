<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Timetable Management' ?></h5>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#timetableModal">
        <i class="fas fa-plus"></i> Add Entry
    </button>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?= baseUrl('academics/timetable') ?>" class="row g-2 mb-3">
            <div class="col-md-4">
                <select name="class_id" class="form-select" required>
                    <option value="">Select Class</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c->id ?>" <?= ($classId ?? '') == $c->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c->name) ?> <?= $c->section ? '(' . htmlspecialchars($c->section) . ')' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="day" class="form-select">
                    <option value="MONDAY" <?= ($day ?? 'MONDAY') == 'MONDAY' ? 'selected' : '' ?>>Monday</option>
                    <option value="TUESDAY" <?= ($day ?? '') == 'TUESDAY' ? 'selected' : '' ?>>Tuesday</option>
                    <option value="WEDNESDAY" <?= ($day ?? '') == 'WEDNESDAY' ? 'selected' : '' ?>>Wednesday</option>
                    <option value="THURSDAY" <?= ($day ?? '') == 'THURSDAY' ? 'selected' : '' ?>>Thursday</option>
                    <option value="FRIDAY" <?= ($day ?? '') == 'FRIDAY' ? 'selected' : '' ?>>Friday</option>
                    <option value="SATURDAY" <?= ($day ?? '') == 'SATURDAY' ? 'selected' : '' ?>>Saturday</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-eye"></i> View</button>
            </div>
        </form>

        <?php if ($classId): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th style="width:80px;">#</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Subject</th>
                            <th>Teacher</th>
                            <th>Room</th>
                            <th style="width:80px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($timetable)): ?>
                            <?php $i = 1; foreach ($timetable as $entry): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= date('h:i A', strtotime($entry->start_time)) ?></td>
                                    <td><?= date('h:i A', strtotime($entry->end_time)) ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($entry->subject_name) ?></strong>
                                        <small class="d-block text-muted"><?= htmlspecialchars($entry->subject_code ?? '') ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($entry->teacher_name ?? '-') ?></td>
                                    <td><?= htmlspecialchars($entry->room ?? '-') ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-danger btn-delete-timetable" data-id="<?= $entry->id ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    No timetable entries for this class on <?= ucfirst(strtolower($day ?? 'MONDAY')) ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if (!empty($days)): ?>
                <div class="mt-3">
                    <div class="btn-group btn-group-sm">
                        <?php foreach ($days as $d): ?>
                            <a href="<?= baseUrl('academics/timetable?class_id=' . $classId . '&day=' . $d) ?>"
                               class="btn <?= ($day ?? '') == $d ? 'btn-primary' : 'btn-outline-primary' ?>">
                                <?= ucfirst(strtolower($d)) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="text-center text-muted py-5">
                <i class="fas fa-calendar-alt fa-3x mb-3"></i>
                <p>Select a class and day to view the timetable</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<form id="deleteTimetableForm" method="POST" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<div class="modal fade" id="timetableModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="timetableForm" method="POST" action="<?= baseUrl('academics/timetable-create') ?>">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Add Timetable Entry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Class <span class="text-danger">*</span></label>
                        <select name="class_id" class="form-select" required>
                            <option value="">Select Class</option>
                            <?php foreach ($classes as $c): ?>
                                <option value="<?= $c->id ?>" <?= ($classId ?? '') == $c->id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c->name) ?> <?= $c->section ? '(' . htmlspecialchars($c->section) . ')' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject <span class="text-danger">*</span></label>
                        <select name="subject_id" class="form-select subject-select" required>
                            <option value="">Select Subject</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teacher <span class="text-danger">*</span></label>
                        <select name="teacher_id" class="form-select" required>
                            <option value="">Select Teacher</option>
                            <?php foreach ($teachers as $t): ?>
                                <option value="<?= $t->id ?>"><?= htmlspecialchars($t->full_name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Day <span class="text-danger">*</span></label>
                        <select name="day" class="form-select" required>
                            <option value="">Select Day</option>
                            <option value="MONDAY">Monday</option>
                            <option value="TUESDAY">Tuesday</option>
                            <option value="WEDNESDAY">Wednesday</option>
                            <option value="THURSDAY">Thursday</option>
                            <option value="FRIDAY">Friday</option>
                            <option value="SATURDAY">Saturday</option>
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Start Time <span class="text-danger">*</span></label>
                            <input type="time" name="start_time" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">End Time <span class="text-danger">*</span></label>
                            <input type="time" name="end_time" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Room</label>
                        <input type="text" name="room" class="form-control" maxlength="50" placeholder="e.g. Room 101">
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
        $('select[name="class_id"]').on('change', function () {
            const classId = $(this).val();
            const $subjectSelect = $('.subject-select');
            $subjectSelect.html('<option value="">Loading...</option>');
            if (classId) {
                $.get('<?= baseUrl('api/subjects/by-class/') ?>' + classId, function (res) {
                    if (res.success && res.data) {
                        let options = '<option value="">Select Subject</option>';
                        res.data.forEach(function (s) {
                            options += '<option value="' + s.id + '">' + s.name + ' (' + s.code + ')</option>';
                        });
                        $subjectSelect.html(options);
                    } else {
                        $subjectSelect.html('<option value="">No subjects available</option>');
                    }
                }).fail(function () {
                    $subjectSelect.html('<option value="">Error loading subjects</option>');
                });
            } else {
                $subjectSelect.html('<option value="">Select Subject</option>');
            }
        });

        $(document).on('click', '.btn-delete-timetable', function () {
            const id = $(this).data('id');
            if (confirm('Delete this timetable entry?')) {
                const form = $('#deleteTimetableForm');
                form.attr('action', '<?= baseUrl('academics/timetable-delete/') ?>' + id);
                form.submit();
            }
        });
    });
</script>
