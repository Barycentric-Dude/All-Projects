<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow text-center">
            <div class="card-body">
                <img src="<?= getAvatar($user->full_name, 120) ?>" class="rounded-circle mb-3" width="120" height="120">
                <h5 class="fw-bold"><?= $user->full_name ?></h5>
                <p class="text-muted mb-2"><?= getUserRoleName($user->role_id) ?></p>
                <p class="text-muted small mb-0"><?= $user->email ?></p>
                <hr>
                <a href="<?= baseUrl('change-password') ?>" class="btn btn-outline-primary btn-sm"><i class="fas fa-key me-1"></i>Change Password</a>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 fw-bold">Edit Profile</h6></div>
            <div class="card-body">
                <form method="POST" action="<?= baseUrl('profile') ?>" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="full_name" value="<?= $user->full_name ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?= $user->email ?>" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone" value="<?= $user->phone ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gender</label>
                            <select class="form-select" name="gender">
                                <option value="">Select</option>
                                <option value="male" <?= $user->gender === 'male' ? 'selected' : '' ?>>Male</option>
                                <option value="female" <?= $user->gender === 'female' ? 'selected' : '' ?>>Female</option>
                                <option value="other" <?= $user->gender === 'other' ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" name="date_of_birth" value="<?= $user->date_of_birth ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Avatar</label>
                            <input type="file" class="form-control" name="avatar" accept="image/*">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="2"><?= $user->address ?? '' ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" name="city" value="<?= $user->city ?? '' ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">State</label>
                            <input type="text" class="form-control" name="state" value="<?= $user->state ?? '' ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Zip Code</label>
                            <input type="text" class="form-control" name="zipcode" value="<?= $user->zipcode ?? '' ?>">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Update Profile</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
