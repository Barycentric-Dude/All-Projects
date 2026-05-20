<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold"><?= isset($staff) ? 'Edit' : 'Add' ?> Staff Member</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= isset($staff) ? baseUrl('staff/update/' . $staff->id) : baseUrl('staff/store') ?>">
                    <?= $csrf_field ?>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control" value="<?= old('first_name', isset($staff) ? $staff->first_name : '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" class="form-control" value="<?= old('last_name', isset($staff) ? $staff->last_name : '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= old('email', isset($staff) ? $staff->email : '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Phone <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" value="<?= old('phone', isset($staff) ? $staff->phone : '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Department <span class="text-danger">*</span></label>
                            <select name="department" class="form-select" required>
                                <option value="">Select Department</option>
                                <option value="Administration" <?= selected('Administration', old('department', isset($staff) ? $staff->department : '')) ?>>Administration</option>
                                <option value="Accounts" <?= selected('Accounts', old('department', isset($staff) ? $staff->department : '')) ?>>Accounts</option>
                                <option value="Library" <?= selected('Library', old('department', isset($staff) ? $staff->department : '')) ?>>Library</option>
                                <option value="IT" <?= selected('IT', old('department', isset($staff) ? $staff->department : '')) ?>>IT</option>
                                <option value="Transport" <?= selected('Transport', old('department', isset($staff) ? $staff->department : '')) ?>>Transport</option>
                                <option value="Security" <?= selected('Security', old('department', isset($staff) ? $staff->department : '')) ?>>Security</option>
                                <option value="Housekeeping" <?= selected('Housekeeping', old('department', isset($staff) ? $staff->department : '')) ?>>Housekeeping</option>
                                <option value="Cafeteria" <?= selected('Cafeteria', old('department', isset($staff) ? $staff->department : '')) ?>>Cafeteria</option>
                                <option value="Other" <?= selected('Other', old('department', isset($staff) ? $staff->department : '')) ?>>Other</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Designation <span class="text-danger">*</span></label>
                            <input type="text" name="designation" class="form-control" value="<?= old('designation', isset($staff) ? $staff->designation : '') ?>" required>
                        </div>
                        <?php if (isset($staff) && $staff->status): ?>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" <?= selected('active', $staff->status) ?>>Active</option>
                                <option value="inactive" <?= selected('inactive', $staff->status) ?>>Inactive</option>
                            </select>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="<?= baseUrl('staff') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Back</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> <?= isset($staff) ? 'Update' : 'Save' ?> Staff
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
