<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow mt-5">
                <div class="card-body p-4">
                    <h2 class="text-center mb-4">Sign Up</h2>
                    
                    <div id="register-step-1">
                        <form id="register-form">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="reg-name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" id="reg-email" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="reg-phone" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" id="reg-password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Send OTP</button>
                        </form>
                    </div>
                    
                    <div id="register-step-2" style="display: none;">
                        <form id="otp-form">
                            <div class="alert alert-info">
                                <p class="mb-1">We've sent an OTP to your email.</p>
                                <small id="otp-email-display"></small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Enter OTP</label>
                                <input type="text" class="form-control" id="reg-otp" maxlength="6" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Verify & Register</button>
                            <div class="text-center mt-3">
                                <button type="button" class="btn btn-link" id="resend-otp">Resend OTP</button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="text-center mt-3">
                        <p class="text-muted">Already have an account? <a href="?page=login">Sign In</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>