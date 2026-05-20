<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold"><?= isset($student) ? 'Edit' : 'Add' ?> Student</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= isset($student) ? baseUrl('students/update/' . $student->id) : baseUrl('students/store') ?>" enctype="multipart/form-data">
                    <?= $csrf_field ?>

                    <ul class="nav nav-tabs mb-4" id="studentTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="basic-tab" data-bs-toggle="tab" data-bs-target="#basic" type="button" role="tab"><i class="fas fa-user me-2"></i>Basic Info</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="parent-tab" data-bs-toggle="tab" data-bs-target="#parent" type="button" role="tab"><i class="fas fa-users me-2"></i>Parent Details</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="address-tab" data-bs-toggle="tab" data-bs-target="#address" type="button" role="tab"><i class="fas fa-map-marker-alt me-2"></i>Address</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="documents-tab" data-bs-toggle="tab" data-bs-target="#documents" type="button" role="tab"><i class="fas fa-file me-2"></i>Documents</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="medical-tab" data-bs-toggle="tab" data-bs-target="#medical" type="button" role="tab"><i class="fas fa-heartbeat me-2"></i>Medical</button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="basic" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="first_name" class="form-control" value="<?= old('first_name', isset($student) ? $student->first_name : '') ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" name="last_name" class="form-control" value="<?= old('last_name', isset($student) ? $student->last_name : '') ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Roll Number</label>
                                    <input type="text" name="roll_number" class="form-control" value="<?= old('roll_number', isset($student) ? $student->roll_number : '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?= old('email', isset($student) ? $student->email : '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Phone <span class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="form-control" value="<?= old('phone', isset($student) ? $student->phone : '') ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                    <input type="text" name="date_of_birth" class="form-control datepicker" value="<?= old('date_of_birth', isset($student) ? $student->date_of_birth : '') ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Gender <span class="text-danger">*</span></label>
                                    <select name="gender" class="form-select" required>
                                        <option value="">Select</option>
                                        <option value="male" <?= selected('male', old('gender', isset($student) ? $student->gender : '')) ?>>Male</option>
                                        <option value="female" <?= selected('female', old('gender', isset($student) ? $student->gender : '')) ?>>Female</option>
                                        <option value="other" <?= selected('other', old('gender', isset($student) ? $student->gender : '')) ?>>Other</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Blood Group</label>
                                    <select name="blood_group" class="form-select">
                                        <option value="">Select</option>
                                        <?php foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg): ?>
                                            <option value="<?= $bg ?>" <?= selected($bg, old('blood_group', isset($student) ? $student->blood_group : '')) ?>><?= $bg ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Class <span class="text-danger">*</span></label>
                                    <select name="class_id" class="form-select" required>
                                        <option value="">Select Class</option>
                                        <?php foreach ($classes as $class): ?>
                                            <option value="<?= $class->id ?>" <?= selected($class->id, old('class_id', isset($student) ? $student->class_id : '')) ?>><?= $class->name ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Division</label>
                                    <select name="division_id" class="form-select">
                                        <option value="">Select Division</option>
                                        <?php foreach ($divisions as $div): ?>
                                            <option value="<?= $div->id ?>" <?= selected($div->id, old('division_id', isset($student) ? $student->division_id : '')) ?>><?= $div->name ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Admission Date <span class="text-danger">*</span></label>
                                    <input type="text" name="admission_date" class="form-control datepicker" value="<?= old('admission_date', isset($student) ? $student->admission_date : date('Y-m-d')) ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Photo</label>
                                    <input type="file" name="photo" class="form-control" accept="image/*">
                                </div>
                                <?php if (isset($student) && $student->status): ?>
                                <div class="col-md-4">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="active" <?= selected('active', $student->status) ?>>Active</option>
                                        <option value="inactive" <?= selected('inactive', $student->status) ?>>Inactive</option>
                                        <option value="suspended" <?= selected('suspended', $student->status) ?>>Suspended</option>
                                        <option value="graduated" <?= selected('graduated', $student->status) ?>>Graduated</option>
                                        <option value="transferred" <?= selected('transferred', $student->status) ?>>Transferred</option>
                                    </select>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="parent" role="tabpanel">
                            <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-user-tie me-2"></i>Father's Information</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label class="form-label">Father's Name <span class="text-danger">*</span></label>
                                    <input type="text" name="father_name" class="form-control" value="<?= old('father_name', isset($parentLink) ? $parentLink->father_name : '') ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Father's Phone <span class="text-danger">*</span></label>
                                    <input type="text" name="father_phone" class="form-control" value="<?= old('father_phone', isset($parentLink) ? $parentLink->father_phone : '') ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Father's Email</label>
                                    <input type="email" name="father_email" class="form-control" value="<?= old('father_email', isset($parentLink) ? $parentLink->father_email : '') ?>">
                                </div>
                            </div>

                            <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-user-nurse me-2"></i>Mother's Information</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label class="form-label">Mother's Name</label>
                                    <input type="text" name="mother_name" class="form-control" value="<?= old('mother_name', isset($parentLink) ? $parentLink->mother_name : '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Mother's Phone</label>
                                    <input type="text" name="mother_phone" class="form-control" value="<?= old('mother_phone', isset($parentLink) ? $parentLink->mother_phone : '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Mother's Email</label>
                                    <input type="email" name="mother_email" class="form-control" value="<?= old('mother_email', isset($parentLink) ? $parentLink->mother_email : '') ?>">
                                </div>
                            </div>

                            <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-user-shield me-2"></i>Guardian Information</h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Guardian Name</label>
                                    <input type="text" name="guardian_name" class="form-control" value="<?= old('guardian_name', isset($parentLink) ? $parentLink->guardian_name : '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Guardian Phone</label>
                                    <input type="text" name="guardian_phone" class="form-control" value="<?= old('guardian_phone', isset($parentLink) ? $parentLink->guardian_phone : '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Guardian Email</label>
                                    <input type="email" name="guardian_email" class="form-control" value="<?= old('guardian_email', isset($parentLink) ? $parentLink->guardian_email : '') ?>">
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="address" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Address Line 1 <span class="text-danger">*</span></label>
                                    <input type="text" name="address_line1" class="form-control" value="<?= old('address_line1', isset($student) ? $student->address_line1 : '') ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address Line 2</label>
                                    <input type="text" name="address_line2" class="form-control" value="<?= old('address_line2', isset($student) ? $student->address_line2 : '') ?>">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">City <span class="text-danger">*</span></label>
                                    <input type="text" name="city" class="form-control" value="<?= old('city', isset($student) ? $student->city : '') ?>" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">State <span class="text-danger">*</span></label>
                                    <input type="text" name="state" class="form-control" value="<?= old('state', isset($student) ? $student->state : '') ?>" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Country <span class="text-danger">*</span></label>
                                    <input type="text" name="country" class="form-control" value="<?= old('country', isset($student) ? $student->country : '') ?>" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Zip Code <span class="text-danger">*</span></label>
                                    <input type="text" name="zipcode" class="form-control" value="<?= old('zipcode', isset($student) ? $student->zipcode : '') ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="documents" role="tabpanel">
                            <?php if (isset($student)): ?>
                            <div class="mb-4">
                                <label class="form-label">Upload Documents</label>
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <input type="file" name="documents[]" class="form-control" multiple>
                                    </div>
                                    <div class="col-md-3">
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
                                    <div class="col-md-3">
                                        <input type="text" name="document_name" class="form-control" placeholder="Document name">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-primary w-100" onclick="uploadDocument()"><i class="fas fa-upload"></i> Upload</button>
                                    </div>
                                </div>
                            </div>
                            <div id="documentList">
                                <table class="table table-sm">
                                    <thead><tr><th>Name</th><th>Type</th><th>Date</th><th>Action</th></tr></thead>
                                    <tbody id="documentBody"></tbody>
                                </table>
                            </div>
                            <script>
                            function loadDocuments() {
                                const studentId = <?= $student->id ?>;
                                fetch(`<?= baseUrl('students/documents/') ?>${studentId}`)
                                    .then(r => r.text())
                                    .then(html => {
                                        const parser = new DOMParser();
                                        const doc = parser.parseFromString(html, 'text/html');
                                        const table = doc.querySelector('table');
                                        if (table) {
                                            document.getElementById('documentBody').innerHTML = table.querySelector('tbody').innerHTML;
                                        }
                                    });
                            }
                            function uploadDocument() {
                                alert('Use the documents tab in the student profile view for full document management.');
                            }
                            <?php if (isset($student->id)): ?>
                            loadDocuments();
                            <?php endif; ?>
                            </script>
                            <?php else: ?>
                            <p class="text-muted">Save the student first to enable document upload.</p>
                            <?php endif; ?>
                        </div>

                        <div class="tab-pane fade" id="medical" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Blood Group</label>
                                    <select name="blood_group" class="form-select">
                                        <option value="">Select</option>
                                        <?php foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg): ?>
                                            <option value="<?= $bg ?>" <?= selected($bg, old('blood_group', isset($student) ? $student->blood_group : '')) ?>><?= $bg ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Allergies</label>
                                    <textarea name="allergies" class="form-control" rows="2"><?= old('allergies', isset($medical) ? $medical->allergies : '') ?></textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Medical Conditions</label>
                                    <textarea name="medical_conditions" class="form-control" rows="2"><?= old('medical_conditions', isset($medical) ? $medical->medical_conditions : '') ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Emergency Contact Name</label>
                                    <input type="text" name="emergency_contact" class="form-control" value="<?= old('emergency_contact', isset($medical) ? $medical->emergency_contact : '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Emergency Contact Phone</label>
                                    <input type="text" name="emergency_phone" class="form-control" value="<?= old('emergency_phone', isset($medical) ? $medical->emergency_phone : '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="<?= baseUrl('students') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Back</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> <?= isset($student) ? 'Update' : 'Save' ?> Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    $('.datepicker').flatpickr({ dateFormat: 'Y-m-d' });
});
</script>
