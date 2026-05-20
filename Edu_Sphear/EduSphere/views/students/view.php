<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <img src="<?= getAvatar($student->first_name . ' ' . $student->last_name, 80) ?>" alt="" class="rounded-circle border" width="80" height="80">
                    </div>
                    <div class="col">
                        <h4 class="mb-1"><?= $student->first_name ?> <?= $student->last_name ?></h4>
                        <p class="text-muted mb-1">
                            <span class="badge bg-secondary me-2"><?= $student->student_id ?></span>
                            <?= $student->class_name ?? '-' ?><?= $student->division_name ? ' - ' . $student->division_name : '' ?>
                            <span class="ms-2">Roll: <?= $student->roll_number ?? '-' ?></span>
                        </p>
                        <div><?= getStatusBadge($student->status) ?></div>
                    </div>
                    <div class="col-auto">
                        <a href="<?= baseUrl('students/edit/' . $student->id) ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i> Edit</a>
                        <a href="<?= baseUrl('students') ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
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
                    <li class="nav-item"><button class="nav-link" id="academic-tab" data-bs-toggle="tab" data-bs-target="#academic" type="button" role="tab"><i class="fas fa-book me-2"></i>Academic</button></li>
                    <li class="nav-item"><button class="nav-link" id="fees-tab" data-bs-toggle="tab" data-bs-target="#fees" type="button" role="tab"><i class="fas fa-money-bill-wave me-2"></i>Fees</button></li>
                    <li class="nav-item"><button class="nav-link" id="attendance-tab" data-bs-toggle="tab" data-bs-target="#attendance" type="button" role="tab"><i class="fas fa-calendar-check me-2"></i>Attendance</button></li>
                    <li class="nav-item"><button class="nav-link" id="documents-tab" data-bs-toggle="tab" data-bs-target="#documents" type="button" role="tab"><i class="fas fa-file me-2"></i>Documents</button></li>
                    <li class="nav-item"><button class="nav-link" id="medical-tab" data-bs-toggle="tab" data-bs-target="#medical" type="button" role="tab"><i class="fas fa-heartbeat me-2"></i>Medical</button></li>
                </ul>

                <div class="tab-content mt-4">
                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="card border-0 bg-light">
                                    <div class="card-body">
                                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-user me-2"></i>Personal Information</h6>
                                        <table class="table table-sm table-borderless">
                                            <tr><td class="text-muted" style="width:140px">Student ID</td><td class="fw-semibold"><?= $student->student_id ?></td></tr>
                                            <tr><td class="text-muted">Full Name</td><td><?= $student->first_name ?> <?= $student->last_name ?></td></tr>
                                            <tr><td class="text-muted">Date of Birth</td><td><?= formatDate($student->date_of_birth) ?></td></tr>
                                            <tr><td class="text-muted">Gender</td><td class="text-capitalize"><?= $student->gender ?></td></tr>
                                            <tr><td class="text-muted">Blood Group</td><td><?= $student->blood_group ?? '-' ?></td></tr>
                                            <tr><td class="text-muted">Phone</td><td><?= $student->phone ?? '-' ?></td></tr>
                                            <tr><td class="text-muted">Email</td><td><?= $student->email ?? '-' ?></td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-0 bg-light">
                                    <div class="card-body">
                                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-graduation-cap me-2"></i>Academic Information</h6>
                                        <table class="table table-sm table-borderless">
                                            <tr><td class="text-muted" style="width:140px">Class</td><td><?= $student->class_name ?? '-' ?></td></tr>
                                            <tr><td class="text-muted">Division</td><td><?= $student->division_name ?? '-' ?></td></tr>
                                            <tr><td class="text-muted">Roll Number</td><td><?= $student->roll_number ?? '-' ?></td></tr>
                                            <tr><td class="text-muted">Admission Date</td><td><?= formatDate($student->admission_date) ?></td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-0 bg-light">
                                    <div class="card-body">
                                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-map-marker-alt me-2"></i>Address</h6>
                                        <p class="mb-1"><?= $student->address_line1 ?></p>
                                        <?php if ($student->address_line2): ?><p class="mb-1"><?= $student->address_line2 ?></p><?php endif; ?>
                                        <p class="mb-0"><?= $student->city ?>, <?= $student->state ?> <?= $student->zipcode ?></p>
                                        <p><?= $student->country ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-0 bg-light">
                                    <div class="card-body">
                                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-users me-2"></i>Parent / Guardian</h6>
                                        <?php if (count($parents) > 0): ?>
                                            <?php foreach ($parents as $parent): ?>
                                                <div class="mb-2">
                                                    <strong><?= $parent->father_name ?></strong>
                                                    <span class="badge bg-info ms-1"><?= ucfirst($parent->relationship) ?></span>
                                                    <br><small class="text-muted"><?= $parent->father_phone ?></small>
                                                </div>
                                                <?php if ($parent->mother_name): ?>
                                                    <div class="mb-2">
                                                        <strong><?= $parent->mother_name ?></strong>
                                                        <span class="badge bg-info ms-1">Mother</span>
                                                        <br><small class="text-muted"><?= $parent->mother_phone ?></small>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($parent->guardian_name): ?>
                                                    <div>
                                                        <strong><?= $parent->guardian_name ?></strong>
                                                        <span class="badge bg-info ms-1">Guardian</span>
                                                        <br><small class="text-muted"><?= $parent->guardian_phone ?></small>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <p class="text-muted">No parent information available</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="academic" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="card border-0 bg-light">
                                    <div class="card-body">
                                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-book me-2"></i>Current Class & Subjects</h6>
                                        <table class="table table-sm">
                                            <tr><td style="width:140px"><strong>Class</strong></td><td><?= $student->class_name ?? '-' ?></td></tr>
                                            <tr><td><strong>Division</strong></td><td><?= $student->division_name ?? '-' ?></td></tr>
                                            <tr><td><strong>Roll Number</strong></td><td><?= $student->roll_number ?? '-' ?></td></tr>
                                            <tr><td><strong>Admission Date</strong></td><td><?= formatDate($student->admission_date) ?></td></tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="fees" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-md-3">
                                <div class="card border-0 bg-light text-center">
                                    <div class="card-body">
                                        <h3 class="text-primary mb-0"><?= $feeSummary->total_invoices ?? 0 ?></h3>
                                        <small class="text-muted">Total Invoices</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0 bg-light text-center">
                                    <div class="card-body">
                                        <h3 class="text-success mb-0"><?= $feeSummary->paid_invoices ?? 0 ?></h3>
                                        <small class="text-muted">Paid</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0 bg-light text-center">
                                    <div class="card-body">
                                        <h3 class="text-danger mb-0"><?= $feeSummary->unpaid_invoices ?? 0 ?></h3>
                                        <small class="text-muted">Unpaid</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-0 bg-light text-center">
                                    <div class="card-body">
                                        <h3 class="text-warning mb-0"><?= formatMoney($feeSummary->due_amount ?? 0) ?></h3>
                                        <small class="text-muted">Total Due</small>
                                    </div>
                                </div>
                            </div>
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

                    <div class="tab-pane fade" id="documents" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0 text-primary"><i class="fas fa-file me-2"></i>Uploaded Documents</h6>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#uploadModal"><i class="fas fa-upload"></i> Upload</button>
                        </div>
                        <?php if (count($documents) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead><tr><th>Name</th><th>Type</th><th>Size</th><th>Uploaded</th><th>Action</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($documents as $doc): ?>
                                        <tr>
                                            <td><?= $doc->document_name ?></td>
                                            <td><span class="badge bg-secondary"><?= ucfirst($doc->document_type) ?></span></td>
                                            <td><?= round($doc->file_size / 1024, 1) ?> KB</td>
                                            <td><?= formatDateTime($doc->created_at) ?></td>
                                            <td>
                                                <a href="<?= uploadUrl('students/' . $student->id . '/' . $doc->file_name) ?>" class="btn btn-sm btn-outline-primary" target="_blank" title="Download"><i class="fas fa-download"></i></a>
                                                <button class="btn btn-sm btn-outline-danger" onclick="deleteDoc(<?= $doc->id ?>, '<?= $doc->document_name ?>')" title="Delete"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No documents uploaded yet.</p>
                        <?php endif; ?>
                    </div>

                    <div class="tab-pane fade" id="medical" role="tabpanel">
                        <?php if ($medical): ?>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body">
                                            <h6 class="fw-bold text-primary mb-3"><i class="fas fa-heartbeat me-2"></i>Medical Information</h6>
                                            <table class="table table-sm table-borderless">
                                                <tr><td class="text-muted" style="width:160px">Blood Group</td><td><?= $student->blood_group ?? '-' ?></td></tr>
                                                <tr><td class="text-muted">Allergies</td><td><?= $medical->allergies ?? 'None' ?></td></tr>
                                                <tr><td class="text-muted">Medical Conditions</td><td><?= $medical->medical_conditions ?? 'None' ?></td></tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body">
                                            <h6 class="fw-bold text-primary mb-3"><i class="fas fa-phone-alt me-2"></i>Emergency Contact</h6>
                                            <table class="table table-sm table-borderless">
                                                <tr><td class="text-muted" style="width:160px">Contact Name</td><td><?= $medical->emergency_contact ?? '-' ?></td></tr>
                                                <tr><td class="text-muted">Phone</td><td><?= $medical->emergency_phone ?? '-' ?></td></tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No medical information available.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="uploadForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <?= $csrf_field ?>
                    <div class="mb-3">
                        <label class="form-label">Document Name</label>
                        <input type="text" name="document_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Document Type</label>
                        <select name="document_type" class="form-select">
                            <option value="other">General</option>
                            <option value="photo">Photo</option>
                            <option value="birth_certificate">Birth Certificate</option>
                            <option value="id_proof">ID Proof</option>
                            <option value="marksheet">Marksheet</option>
                            <option value="transfer">Transfer Certificate</option>
                            <option value="medical">Medical Report</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File</label>
                        <input type="file" name="document" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="deleteDocForm" method="POST" style="display:none">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<script>
$(document).ready(function () {
    $('#uploadForm').on('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        $.ajax({
            url: '<?= baseUrl("students/uploadDocument/" . $student->id) ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message);
                }
            },
            error: function () {
                alert('Upload failed');
            }
        });
    });
});

function deleteDoc(id, name) {
    if (confirm(`Delete document "${name}"?`)) {
        const form = document.getElementById('deleteDocForm');
        form.action = '<?= baseUrl('students/deleteDocument/') ?>' + id;
        form.submit();
    }
}
</script>
