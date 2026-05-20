<div class="container">
    <div class="row align-items-center min-vh-75">
        <div class="col-lg-6">
            <h1 class="display-4 fw-bold mb-4">Welcome to Appointment Booking System</h1>
            <p class="lead mb-4">Book your counseling sessions easily and conveniently. Our professional doctors are here to help you.</p>
            <div class="d-flex gap-3">
                <?php if (!isLoggedIn()): ?>
                    <a href="?page=register" class="btn btn-primary btn-lg">Get Started</a>
                    <a href="?page=login" class="btn btn-outline-primary btn-lg">Sign In</a>
                <?php else: ?>
                    <a href="?page=dashboard" class="btn btn-primary btn-lg">Book Appointment</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-6 mt-4 mt-lg-0">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h3 class="card-title mb-4">Quick Info</h3>
                    <ul class="list-unstyled">
                        <li class="mb-3"><strong>Session Duration:</strong> 30 minutes</li>
                        <li class="mb-3"><strong>Working Hours:</strong> 9:00 AM - 5:00 PM</li>
                        <li class="mb-3"><strong>Days Available:</strong> Monday - Saturday</li>
                        <li class="mb-0"><strong>Easy Booking:</strong> Select date & time slot online</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="feature-icon mb-3">📅</div>
                    <h5>Easy Scheduling</h5>
                    <p class="text-muted">Book appointments online anytime, anywhere.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="feature-icon mb-3">⏰</div>
                    <h5>30-Min Sessions</h5>
                    <p class="text-muted">Professional counseling sessions of 30 minutes.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="feature-icon mb-3">✅</div>
                    <h5>Instant Confirmation</h5>
                    <p class="text-muted">Get immediate confirmation of your booking.</p>
                </div>
            </div>
        </div>
    </div>
</div>