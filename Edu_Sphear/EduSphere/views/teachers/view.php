<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <img src="<?= getAvatar($teacher->first_name . ' ' . $teacher->last_name, 80) ?>" alt="" class="rounded-circle border" width="80" height="80">
                    </div>
                    <div class="col">
                        <h4 class="mb-1"><?= $teacher->first_name ?> <?= $teacher->last_name ?></h4>
                        <p class="text-muted mb-1">
                            <span class="badge bg-secondary me-2"><?= $teacher->teacher_id ?></span>
                            <?= $teacher->department ?? '-' ?>
                            <?php if ($teacher->designation): ?>
                                <span class="ms-2">| <?= $teacher->designation ?></span>
                            <?php endif; ?>
                        </p>
                        <div><?= getStatusBadge($teacher->status) ?></div>
                    </div>
                    <div class="col-auto">
                        <a href="<?= baseUrl('teachers/edit/' . $teacher->id) ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i> Edit</a>
                        <a href="<?= baseUrl('teachers') ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                <ul class="nav nav-tabs" id="profileTabs" role="tablist">
                    <li class="nav-item"><button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab"><i class="fas fa-info-circle me-2"></i>Overview</button></li>
                    <li class="nav-item"><button class="nav-link" id="subjects-tab" data-bs-toggle="tab" data-bs-target="#subjects" type="button" role="tab"><i class="fas fa-book me-2"></i>Subjects Assigned</button></li>
                    <li class="nav-item"><button class="nav-link" id="timetable-tab" data-bs-toggle="tab" data-bs-target="#timetable" type="button" role="tab"><i class="fas fa-calendar-alt me-2"></i>Timetable</button></li>
                    <li class="nav-item"><button class="nav-link" id="attendance-tab" data-bs-toggle="tab" data-bs-target="#attendance" type="button" role="tab"><i class="fas fa-calendar-check me-2"></i>Attendance</button></li>
                    <li class="nav-item"><button class="nav-link" id="leave-tab" data-bs-toggle="tab" data-bs-target="#leave" type="button" role="tab"><i class="fas fa-clock me-2"></i>Leave</button></li>
                </ul>

                <div class="tab-content mt-4">
                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="card border-0 bg-light">
                                    <div class="card-body">
                                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-user me-2"></i>Personal Information</h6>
                                        <table class="table table-sm table-borderless">
                                            <tr><td class="text-muted" style="width:140px">Employee ID</td><td class="fw-semibold"><?= $teacher->teacher_id ?></td></tr>
                                            <tr><td class="text-muted">Full Name</td><td><?= $teacher->first_name ?> <?= $teacher->last_name ?></td></tr>
                                            <tr><td class="text-muted">Date of Birth</td><td><?= formatDate($teacher->date_of_birth) ?></td></tr>
                                            <tr><td class="text-muted">Gender</td><td class="text-capitalize"><?= $teacher->gender ?></td></tr>
                                            <tr><td class="text-muted">Phone</td><td><?= $teacher->phone ?? '-' ?></td></tr>
                                            <tr><td class="text-muted">Email</td><td><?= $teacher->email ?? '-' ?></td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-0 bg-light">
                                    <div class="card-body">
                                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-briefcase me-2"></i>Employment Details</h6>
                                        <table class="table table-sm table-borderless">
                                            <tr><td class="text-muted" style="width:140px">Department</td><td><?= $teacher->department ?? '-' ?></td></tr>
                                            <tr><td class="text-muted">Designation</td><td><?= $teacher->designation ?? '-' ?></td></tr>
                                            <tr><td class="text-muted">Employment Type</td><td class="text-capitalize"><?= $teacher->employment_type ?? '-' ?></td></tr>
                                            <tr><td class="text-muted">Joining Date</td><td><?= formatDate($teacher->joining_date) ?></td></tr>
                                            <tr><td class="text-muted">Experience</td><td><?= $teacher->experience_years ? $teacher->experience_years . ' years' : '-' ?></td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-0 bg-light">
                                    <div class="card-body">
                                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-graduation-cap me-2"></i>Qualification</h6>
                                        <table class="table table-sm table-borderless">
                                            <tr><td class="text-muted" style="width:140px">Qualification</td><td><?= $teacher->qualification ?? '-' ?></td></tr>
                                            <tr><td class="text-muted">Specialization</td><td><?= $teacher->specialization ?? '-' ?></td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-0 bg-light">
                                    <div class="card-body">
                                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-university me-2"></i>Bank Details</h6>
                                        <table class="table table-sm table-borderless">
                                            <tr><td class="text-muted" style="width:140px">Bank Name</td><td><?= $teacher->bank_name ?? '-' ?></td></tr>
                                            <tr><td class="text-muted">Account Number</td><td><?= $teacher->bank_account ? 'XXXX' . substr($teacher->bank_account, -4) : '-' ?></td></tr>
                                            <tr><td class="text-muted">IFSC Code</td><td><?= $teacher->bank_ifsc ?? '-' ?></td></tr>
                                            <tr><td class="text-muted">PAN Number</td><td><?= $teacher->pan_number ?? '-' ?></td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <?php if ($teacher->address): ?>
                            <div class="col-12">
                                <div class="card border-0 bg-light">
                                    <div class="card-body">
                                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-map-marker-alt me-2"></i>Address</h6>
                                        <p class="mb-0"><?= nl2br($teacher->address) ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="subjects" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0 text-primary"><i class="fas fa-book me-2"></i>Assigned Subjects</h6>
                            <a href="<?= baseUrl('teachers/allocate') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Allocate Subject</a>
                        </div>
                        <?php if (count($subjects) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead><tr><th>Subject</th><th>Code</th><th>Class</th><th>Division</th><th>Class Teacher</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($subjects as $subj): ?>
                                        <tr>
                                            <td><?= $subj->subject_name ?></td>
                                            <td><?= $subj->subject_code ?></td>
                                            <td><?= $subj->class_name ?? '-' ?></td>
                                            <td><?= $subj->division_name ?? '-' ?></td>
                                            <td><?= $subj->is_class_teacher ? '<span class="badge bg-success"><i class="fas fa-check"></i> Yes</span>' : '<span class="badge bg-secondary">No</span>' ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-book fa-3x mb-3"></i>
                                <p>No subjects assigned yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="tab-pane fade" id="timetable" role="tabpanel">
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-calendar-alt fa-3x mb-3"></i>
                            <p>Timetable management will be available in a future update.</p>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="attendance" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-md-3">
                                <div class="card border-0 bg-light text-center">
                                    <div class="card-body">
                                        <h3 class="text-primary mb-0"><?= $attendanceSummary->total_days ?? 0 ?></h3>
                                        <small class="text-muted">Total Days (This Month)</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0 bg-light text-center">
                                    <div class="card-body">
                                        <h3 class="text-success mb-0"><?= $attendanceSummary->present_days ?? 0 ?></h3>
                                        <small class="text-muted">Present</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0 bg-light text-center">
                                    <div class="card-body">
                                        <h3 class="text-danger mb-0"><?= $attendanceSummary->absent_days ?? 0 ?></h3>
                                        <small class="text-muted">Absent</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0 bg-light text-center">
                                    <div class="card-body">
                                        <h3 class="text-info mb-0"><?= $attendanceSummary->leave_days ?? 0 ?></h3>
                                        <small class="text-muted">Leave</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="leave" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-md-3">
                                <div class="card border-0 bg-light text-center">
                                    <div class="card-body">
                                        <h3 class="text-primary mb-0"><?= $leaveSummary->total_leaves ?? 0 ?></h3>
                                        <small class="text-muted">Total Leaves (This Year)</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0 bg-light text-center">
                                    <div class="card-body">
                                        <h3 class="text-success mb-0"><?= $leaveSummary->approved ?? 0 ?></h3>
                                        <small class="text-muted">Approved</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0 bg-light text-center">
                                    <div class="card-body">
                                        <h3 class="text-warning mb-0"><?= $leaveSummary->pending ?? 0 ?></h3>
                                        <small class="text-muted">Pending</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
