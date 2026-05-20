<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold"><?= isset($teacher) ? 'Edit' : 'Add' ?> Teacher</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= isset($teacher) ? baseUrl('teachers/update/' . $teacher->id) : baseUrl('teachers/store') ?>" enctype="multipart/form-data">
                    <?= $csrf_field ?>

                    <ul class="nav nav-tabs mb-4" id="teacherTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab"><i class="fas fa-user me-2"></i>Personal Info</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="qualification-tab" data-bs-toggle="tab" data-bs-target="#qualification" type="button" role="tab"><i class="fas fa-graduation-cap me-2"></i>Qualification & Experience</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab"><i class="fas fa-address-book me-2"></i>Contact Details</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="bank-tab" data-bs-toggle="tab" data-bs-target="#bank" type="button" role="tab"><i class="fas fa-university me-2"></i>Bank Details</button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="personal" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="first_name" class="form-control" value="<?= old('first_name', isset($teacher) ? $teacher->first_name : '') ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" name="last_name" class="form-control" value="<?= old('last_name', isset($teacher) ? $teacher->last_name : '') ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                    <input type="text" name="date_of_birth" class="form-control datepicker" value="<?= old('date_of_birth', isset($teacher) ? $teacher->date_of_birth : '') ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Gender <span class="text-danger">*</span></label>
                                    <select name="gender" class="form-select" required>
                                        <option value="">Select</option>
                                        <option value="male" <?= selected('male', old('gender', isset($teacher) ? $teacher->gender : '')) ?>>Male</option>
                                        <option value="female" <?= selected('female', old('gender', isset($teacher) ? $teacher->gender : '')) ?>>Female</option>
                                        <option value="other" <?= selected('other', old('gender', isset($teacher) ? $teacher->gender : '')) ?>>Other</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Joining Date <span class="text-danger">*</span></label>
                                    <input type="text" name="joining_date" class="form-control datepicker" value="<?= old('joining_date', isset($teacher) ? $teacher->joining_date : date('Y-m-d')) ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Employment Type <span class="text-danger">*</span></label>
                                    <select name="employment_type" class="form-select" required>
                                        <option value="">Select</option>
                                        <option value="permanent" <?= selected('permanent', old('employment_type', isset($teacher) ? $teacher->employment_type : '')) ?>>Permanent</option>
                                        <option value="contract" <?= selected('contract', old('employment_type', isset($teacher) ? $teacher->employment_type : '')) ?>>Contract</option>
                                        <option value="probation" <?= selected('probation', old('employment_type', isset($teacher) ? $teacher->employment_type : '')) ?>>Probation</option>
                                        <option value="part_time" <?= selected('part_time', old('employment_type', isset($teacher) ? $teacher->employment_type : '')) ?>>Part Time</option>
                                        <option value="visiting" <?= selected('visiting', old('employment_type', isset($teacher) ? $teacher->employment_type : '')) ?>>Visiting</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Department <span class="text-danger">*</span></label>
                                    <select name="department" class="form-select" required>
                                        <option value="">Select Department</option>
                                        <option value="Science" <?= selected('Science', old('department', isset($teacher) ? $teacher->department : '')) ?>>Science</option>
                                        <option value="Mathematics" <?= selected('Mathematics', old('department', isset($teacher) ? $teacher->department : '')) ?>>Mathematics</option>
                                        <option value="Languages" <?= selected('Languages', old('department', isset($teacher) ? $teacher->department : '')) ?>>Languages</option>
                                        <option value="Social Studies" <?= selected('Social Studies', old('department', isset($teacher) ? $teacher->department : '')) ?>>Social Studies</option>
                                        <option value="Arts" <?= selected('Arts', old('department', isset($teacher) ? $teacher->department : '')) ?>>Arts</option>
                                        <option value="Physical Education" <?= selected('Physical Education', old('department', isset($teacher) ? $teacher->department : '')) ?>>Physical Education</option>
                                        <option value="Computer Science" <?= selected('Computer Science', old('department', isset($teacher) ? $teacher->department : '')) ?>>Computer Science</option>
                                        <option value="Commerce" <?= selected('Commerce', old('department', isset($teacher) ? $teacher->department : '')) ?>>Commerce</option>
                                        <option value="Other" <?= selected('Other', old('department', isset($teacher) ? $teacher->department : '')) ?>>Other</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Designation <span class="text-danger">*</span></label>
                                    <select name="designation" class="form-select" required>
                                        <option value="">Select Designation</option>
                                        <option value="Senior Teacher" <?= selected('Senior Teacher', old('designation', isset($teacher) ? $teacher->designation : '')) ?>>Senior Teacher</option>
                                        <option value="Teacher" <?= selected('Teacher', old('designation', isset($teacher) ? $teacher->designation : '')) ?>>Teacher</option>
                                        <option value="Associate Teacher" <?= selected('Associate Teacher', old('designation', isset($teacher) ? $teacher->designation : '')) ?>>Associate Teacher</option>
                                        <option value="Assistant Teacher" <?= selected('Assistant Teacher', old('designation', isset($teacher) ? $teacher->designation : '')) ?>>Assistant Teacher</option>
                                        <option value="Head of Department" <?= selected('Head of Department', old('designation', isset($teacher) ? $teacher->designation : '')) ?>>Head of Department</option>
                                        <option value="Coordinator" <?= selected('Coordinator', old('designation', isset($teacher) ? $teacher->designation : '')) ?>>Coordinator</option>
                                    </select>
                                </div>
                                <?php if (isset($teacher) && $teacher->status): ?>
                                <div class="col-md-4">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="active" <?= selected('active', $teacher->status) ?>>Active</option>
                                        <option value="inactive" <?= selected('inactive', $teacher->status) ?>>Inactive</option>
                                    </select>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="qualification" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Qualification</label>
                                    <input type="text" name="qualification" class="form-control" placeholder="e.g. M.Sc., B.Ed." value="<?= old('qualification', isset($teacher) ? $teacher->qualification : '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Specialization</label>
                                    <input type="text" name="specialization" class="form-control" placeholder="e.g. Physics, Mathematics" value="<?= old('specialization', isset($teacher) ? $teacher->specialization : '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Years of Experience</label>
                                    <input type="number" name="experience_years" class="form-control" min="0" step="0.5" value="<?= old('experience_years', isset($teacher) ? $teacher->experience_years : '') ?>">
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="contact" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?= old('email', isset($teacher) ? $teacher->email : '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone <span class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="form-control" value="<?= old('phone', isset($teacher) ? $teacher->phone : '') ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address</label>
                                    <textarea name="address" class="form-control" rows="3"><?= old('address', isset($teacher) ? $teacher->address : '') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="bank" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Bank Name</label>
                                    <input type="text" name="bank_name" class="form-control" value="<?= old('bank_name', isset($teacher) ? $teacher->bank_name : '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Bank Account Number</label>
                                    <input type="text" name="bank_account" class="form-control" value="<?= old('bank_account', isset($teacher) ? $teacher->bank_account : '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">IFSC Code</label>
                                    <input type="text" name="bank_ifsc" class="form-control" value="<?= old('bank_ifsc', isset($teacher) ? $teacher->bank_ifsc : '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">PAN Number</label>
                                    <input type="text" name="pan_number" class="form-control" value="<?= old('pan_number', isset($teacher) ? $teacher->pan_number : '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="<?= baseUrl('teachers') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Back</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> <?= isset($teacher) ? 'Update' : 'Save' ?> Teacher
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
