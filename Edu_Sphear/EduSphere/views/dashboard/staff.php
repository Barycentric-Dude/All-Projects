<div class="row g-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 fw-bold">Staff Dashboard</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="<?= baseUrl('attendance') ?>" class="text-decoration-none">
                            <div class="card border-left-primary h-100">
                                <div class="card-body text-center py-4">
                                    <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                                    <h5 class="fw-bold">Mark Attendance</h5>
                                    <p class="text-muted small mb-0">Record daily attendance</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="<?= baseUrl('students') ?>" class="text-decoration-none">
                            <div class="card border-left-success h-100">
                                <div class="card-body text-center py-4">
                                    <i class="fas fa-user-graduate fa-3x text-success mb-3"></i>
                                    <h5 class="fw-bold">Student Records</h5>
                                    <p class="text-muted small mb-0">View student information</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="<?= baseUrl('communications') ?>" class="text-decoration-none">
                            <div class="card border-left-info h-100">
                                <div class="card-body text-center py-4">
                                    <i class="fas fa-envelope fa-3x text-info mb-3"></i>
                                    <h5 class="fw-bold">Communication</h5>
                                    <p class="text-muted small mb-0">Send messages & notices</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
