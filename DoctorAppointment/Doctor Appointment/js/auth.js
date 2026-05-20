const API_URL = 'api/';
let isLoginMode = true;
let currentEmail = '';
let otpTimerInterval = null;
let otpSeconds = 600;

document.addEventListener('DOMContentLoaded', function() {
    const user = localStorage.getItem('user');
    if(user) {
        const userData = JSON.parse(user);
        if(userData.user_type === 'admin' || userData.user_type === 'superuser') {
            window.location.href = 'dashboard.html';
        } else {
            window.location.href = 'book.html';
        }
    }
    
    document.querySelectorAll('.auth-tabs button').forEach(btn => {
        btn.addEventListener('click', function() {
            switchTab(this.dataset.tab);
        });
    });
    
    document.querySelectorAll('.otp-input').forEach((input, index) => {
        input.addEventListener('input', function() {
            if(this.value && index < 5) {
                document.querySelectorAll('.otp-input')[index + 1].focus();
            }
        });
        
        input.addEventListener('keydown', function(e) {
            if(e.key === 'Backspace' && !this.value && index > 0) {
                document.querySelectorAll('.otp-input')[index - 1].focus();
            }
        });
    });
});

function switchTab(tab) {
    isLoginMode = tab === 'login';
    document.querySelectorAll('.auth-tabs button').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.tab === tab);
    });
    document.getElementById('login-form').classList.toggle('hidden', !isLoginMode);
    document.getElementById('signup-form').classList.toggle('hidden', isLoginMode);
    
    document.getElementById('login-error').classList.add('hidden');
    document.getElementById('signup-error').classList.add('hidden');
    document.getElementById('signup-success').classList.add('hidden');
}

async function handleLogin() {
    const email = document.getElementById('login-email').value.trim();
    const password = document.getElementById('login-password').value;
    const errorEl = document.getElementById('login-error');
    
    if(!email || !password) {
        showError(errorEl, 'Please enter email and password');
        return;
    }
    
    try {
        const response = await fetch(API_URL + 'login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });
        
        const data = await response.json();
        
        if(response.ok && data.message === 'Login successful') {
            localStorage.setItem('user', JSON.stringify(data));
            
            if(data.user_type === 'admin' || data.user_type === 'superuser') {
                window.location.href = 'dashboard.html';
            } else {
                window.location.href = 'book.html';
            }
        } else {
            showError(errorEl, data.message || 'Login failed');
        }
    } catch(error) {
        showError(errorEl, 'Network error. Please try again.');
    }
}

async function sendOtp() {
    const name = document.getElementById('signup-name').value.trim();
    const phone = document.getElementById('signup-phone').value.trim();
    const email = document.getElementById('signup-email').value.trim();
    const errorEl = document.getElementById('signup-error');
    const successEl = document.getElementById('signup-success');
    
    if(!name || !phone || !email) {
        showError(errorEl, 'Please fill all fields');
        return;
    }
    
    if(!validateEmail(email)) {
        showError(errorEl, 'Please enter a valid email');
        return;
    }
    
    try {
        const response = await fetch(API_URL + 'send-otp.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email })
        });
        
        const data = await response.json();
        
        if(response.ok) {
            currentEmail = email;
            document.getElementById('send-otp-btn').classList.add('hidden');
            document.getElementById('otp-section').classList.remove('hidden');
            successEl.textContent = data.message;
            successEl.classList.remove('hidden');
            errorEl.classList.add('hidden');
            
            startOtpTimer();
        } else {
            showError(errorEl, data.message);
        }
    } catch(error) {
        showError(errorEl, 'Network error. Please try again.');
    }
}

function startOtpTimer() {
    otpSeconds = 600;
    clearInterval(otpTimerInterval);
    
    otpTimerInterval = setInterval(function() {
        otpSeconds--;
        const minutes = Math.floor(otpSeconds / 60);
        const seconds = otpSeconds % 60;
        document.getElementById('otp-timer').textContent = 
            `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
        
        if(otpSeconds <= 0) {
            clearInterval(otpTimerInterval);
            document.getElementById('otp-timer').textContent = 'Expired';
        }
    }, 1000);
}

async function verifyOtpAndSignup() {
    const name = document.getElementById('signup-name').value.trim();
    const phone = document.getElementById('signup-phone').value.trim();
    const password = document.getElementById('signup-password').value;
    const confirmPassword = document.getElementById('signup-confirm-password').value;
    const errorEl = document.getElementById('signup-error');
    
    let otp = '';
    document.querySelectorAll('.otp-input').forEach(input => {
        otp += input.value;
    });
    
    if(otp.length !== 6) {
        showError(errorEl, 'Please enter complete OTP');
        return;
    }
    
    if(password !== confirmPassword) {
        showError(errorEl, 'Passwords do not match');
        return;
    }
    
    if(password.length < 6) {
        showError(errorEl, 'Password must be at least 6 characters');
        return;
    }
    
    try {
        const verifyResponse = await fetch(API_URL + 'verify-otp.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email: currentEmail, otp })
        });
        
        const verifyData = await verifyResponse.json();
        
        if(!verifyResponse.ok || !verifyData.verified) {
            showError(errorEl, verifyData.message || 'Invalid OTP');
            return;
        }
        
        const signupResponse = await fetch(API_URL + 'signup.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                full_name: name,
                email: currentEmail,
                phone: phone,
                password: password
            })
        });
        
        const signupData = await signupResponse.json();
        
        if(signupResponse.ok && signupData.success) {
            document.getElementById('signup-success').textContent = 'Registration successful! Please login.';
            document.getElementById('signup-success').classList.remove('hidden');
            setTimeout(() => switchTab('login'), 2000);
        } else {
            showError(errorEl, signupData.message);
        }
    } catch(error) {
        showError(errorEl, 'Network error. Please try again.');
    }
}

function showError(element, message) {
    element.textContent = message;
    element.classList.remove('hidden');
    setTimeout(() => element.classList.add('hidden'), 5000);
}

function validateEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

document.addEventListener('keydown', function(e) {
    if(e.key === 'Enter') {
        if(!isLoginMode && document.getElementById('otp-section').classList.contains('hidden')) {
            sendOtp();
        } else if(!isLoginMode) {
            verifyOtpAndSignup();
        } else {
            handleLogin();
        }
    }
});