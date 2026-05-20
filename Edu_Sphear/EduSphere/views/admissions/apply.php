<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Apply for Admission' ?> - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .admission-card { border: none; border-radius: 15px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.15); }
        .admission-header { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); color: #fff; padding: 2rem; text-align: center; }
        .admission-header h2 { font-weight: 700; margin-bottom: 0.5rem; }
        .admission-header p { opacity: 0.9; margin-bottom: 0; font-size: 0.95rem; }
        .admission-body { padding: 2.5rem; background: #fff; }
        .form-label { font-weight: 500; font-size: 0.875rem; color: #444; }
        .required::after { content: ' *'; color: #dc3545; }
        .success-card { text-align: center; padding: 3rem 2rem; background: #fff; border-radius: 15px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); }
        .success-card .icon { font-size: 4rem; color: #1cc88a; margin-bottom: 1.5rem; }
        .success-card h3 { font-weight: 700; margin-bottom: 1rem; }
        .app-no { font-size: 1.25rem; font-weight: 600; color: #4e73df; padding: 0.75rem 1.5rem; background: #f8f9fc; border-radius: 8px; display: inline-block; margin: 1rem 0; }
        .btn-submit { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); border: none; padding: 0.75rem 2rem; font-weight: 600; border-radius: 8px; color: #fff; cursor: pointer; transition: all 0.3s; }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(78,115,223,0.4); }
        .section-title { font-size: 1.1rem; font-weight: 600; color: #4e73df; margin-bottom: 1.5rem; padding-bottom: 0.5rem; border-bottom: 2px solid #e3e6f0; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <?php if (isset($submitted) && $submitted): ?>
                    <div class="success-card">
                        <div class="icon"><i class="fas fa-check-circle"></i></div>
                        <h3>Application Submitted Successfully!</h3>
                        <p class="text-muted mb-3">Thank you for your interest in <?= SITE_NAME ?>. Your application has been received.</p>
                        <div class="app-no"><i class="fas fa-ticket-alt me-2"></i><?= $applicationNo ?></div>
                        <p class="text-muted mt-3 mb-4">Please save your application number for future reference. We will contact you regarding the admission process.</p>
                        <a href="<?= baseUrl('admissions/apply') ?>" class="btn btn-outline-primary"><i class="fas fa-plus me-2"></i>Submit Another Application</a>
                        <a href="<?= baseUrl() ?>" class="btn btn-submit ms-2"><i class="fas fa-home me-2"></i>Back to Home</a>
                    </div>
                <?php else: ?>
                    <div class="admission-card">
                        <div class="admission-header">
                            <h2><i class="fas fa-graduation-cap me-2"></i>Apply for Admission</h2>
                            <p><?= SITE_TAGLINE ?></p>
                        </div>
                        <div class="admission-body">
                            <?php if (isset($errors) && count($errors) > 0): ?>
                                <div class="alert alert-danger alert-dismissible fade show">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <ul class="mb-0">
                                        <?php foreach ($errors as $error): ?>
                                            <li><?= $error ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="<?= baseUrl('admissions/apply') ?>">
                                <?= $csrf_field ?>

                                <h5 class="section-title"><i class="fas fa-user me-2"></i>Student Information</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-4">
                                        <label class="form-label required">First Name</label>
                                        <input type="text" name="first_name" class="form-control" value="<?= isset($data['first_name']) ? $data['first_name'] : '' ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label required">Last Name</label>
                                        <input type="text" name="last_name" class="form-control" value="<?= isset($data['last_name']) ? $data['last_name'] : '' ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label required">Date of Birth</label>
                                        <input type="date" name="date_of_birth" class="form-control" value="<?= isset($data['date_of_birth']) ? $data['date_of_birth'] : '' ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label required">Gender</label>
                                        <select name="gender" class="form-select" required>
                                            <option value="">Select</option>
                                            <option value="male" <?= (isset($data['gender']) && $data['gender'] === 'male') ? 'selected' : '' ?>>Male</option>
                                            <option value="female" <?= (isset($data['gender']) && $data['gender'] === 'female') ? 'selected' : '' ?>>Female</option>
                                            <option value="other" <?= (isset($data['gender']) && $data['gender'] === 'other') ? 'selected' : '' ?>>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label required">Class Applying For</label>
                                        <select name="class_applying_for" class="form-select" required>
                                            <option value="">Select Class</option>
                                            <?php foreach ($classes as $class): ?>
                                                <option value="<?= $class->id ?>" <?= (isset($data['class_applying_for']) && $data['class_applying_for'] == $class->id) ? 'selected' : '' ?>><?= $class->name ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <h5 class="section-title"><i class="fas fa-phone me-2"></i>Contact Information</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-4">
                                        <label class="form-label required">Phone Number</label>
                                        <input type="text" name="phone" class="form-control" value="<?= isset($data['phone']) ? $data['phone'] : '' ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Email Address</label>
                                        <input type="email" name="email" class="form-control" value="<?= isset($data['email']) ? $data['email'] : '' ?>">
                                    </div>
                                </div>

                                <h5 class="section-title"><i class="fas fa-users me-2"></i>Parent / Guardian Details</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-4">
                                        <label class="form-label required">Father's Name</label>
                                        <input type="text" name="father_name" class="form-control" value="<?= isset($data['father_name']) ? $data['father_name'] : '' ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label required">Father's Phone</label>
                                        <input type="text" name="father_phone" class="form-control" value="<?= isset($data['father_phone']) ? $data['father_phone'] : '' ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Father's Email</label>
                                        <input type="email" name="father_email" class="form-control" value="<?= isset($data['father_email']) ? $data['father_email'] : '' ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Mother's Name</label>
                                        <input type="text" name="mother_name" class="form-control" value="<?= isset($data['mother_name']) ? $data['mother_name'] : '' ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Mother's Phone</label>
                                        <input type="text" name="mother_phone" class="form-control" value="<?= isset($data['mother_phone']) ? $data['mother_phone'] : '' ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Mother's Email</label>
                                        <input type="email" name="mother_email" class="form-control" value="<?= isset($data['mother_email']) ? $data['mother_email'] : '' ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Guardian Name</label>
                                        <input type="text" name="guardian_name" class="form-control" value="<?= isset($data['guardian_name']) ? $data['guardian_name'] : '' ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Guardian Phone</label>
                                        <input type="text" name="guardian_phone" class="form-control" value="<?= isset($data['guardian_phone']) ? $data['guardian_phone'] : '' ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Guardian Email</label>
                                        <input type="email" name="guardian_email" class="form-control" value="<?= isset($data['guardian_email']) ? $data['guardian_email'] : '' ?>">
                                    </div>
                                </div>

                                <h5 class="section-title"><i class="fas fa-map-marker-alt me-2"></i>Address</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-12">
                                        <label class="form-label required">Address Line 1</label>
                                        <input type="text" name="address_line1" class="form-control" value="<?= isset($data['address_line1']) ? $data['address_line1'] : '' ?>" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Address Line 2</label>
                                        <input type="text" name="address_line2" class="form-control" value="<?= isset($data['address_line2']) ? $data['address_line2'] : '' ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label required">City</label>
                                        <input type="text" name="city" class="form-control" value="<?= isset($data['city']) ? $data['city'] : '' ?>" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label required">State</label>
                                        <input type="text" name="state" class="form-control" value="<?= isset($data['state']) ? $data['state'] : '' ?>" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label required">Country</label>
                                        <input type="text" name="country" class="form-control" value="<?= isset($data['country']) ? $data['country'] : '' ?>" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label required">Zip Code</label>
                                        <input type="text" name="zipcode" class="form-control" value="<?= isset($data['zipcode']) ? $data['zipcode'] : '' ?>" required>
                                    </div>
                                </div>

                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-submit btn-lg px-5">
                                        <i class="fas fa-paper-plane me-2"></i>Submit Application
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
