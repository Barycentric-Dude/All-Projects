const API_BASE = 'api/';

function showAlert(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
    const container = document.querySelector('.container');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);
        setTimeout(() => alertDiv.remove(), 5000);
    }
}

async function apiCall(endpoint, method = 'GET', data = null) {
    const options = { method, headers: { 'Content-Type': 'application/json' } };
    if (data) options.body = JSON.stringify(data);
    const response = await fetch(API_BASE + endpoint, options);
    return response.json();
}

document.addEventListener('DOMContentLoaded', function() {
    const page = new URLSearchParams(window.location.search).get('page') || 'home';

    if (page === 'login') {
        initLogin();
    } else if (page === 'register') {
        initRegister();
    } else if (page === 'dashboard') {
        initDashboard();
    } else if (page === 'admin') {
        initAdmin();
    }
});

function initLogin() {
    const form = document.getElementById('login-form');
    if (!form) return;

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const email = document.getElementById('login-email').value;
        const password = document.getElementById('login-password').value;

        const result = await apiCall('auth.php?action=login', 'POST', { email, password });

        if (result.success) {
            window.location.href = result.data.is_admin ? '?page=admin' : '?page=dashboard';
        } else {
            showAlert(result.message, 'danger');
        }
    });
}

let pendingEmail = '';

function initRegister() {
    const step1 = document.getElementById('register-step-1');
    const step2 = document.getElementById('register-step-2');
    const registerForm = document.getElementById('register-form');
    const otpForm = document.getElementById('otp-form');
    const resendBtn = document.getElementById('resend-otp');

    if (!registerForm) return;

    registerForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const name = document.getElementById('reg-name').value;
        const email = document.getElementById('reg-email').value;
        const phone = document.getElementById('reg-phone').value;
        const password = document.getElementById('reg-password').value;

        const result = await apiCall('auth.php?action=register', 'POST', { name, email, phone, password });

        if (result.success) {
            pendingEmail = email;
            document.getElementById('otp-email-display').textContent = email;
            step1.style.display = 'none';
            step2.style.display = 'block';
        } else {
            showAlert(result.message, 'danger');
        }
    });

    otpForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const otp = document.getElementById('reg-otp').value;

        const result = await apiCall('auth.php?action=verify', 'POST', { email: pendingEmail, otp });

        if (result.success) {
            showAlert('Registration successful! Please sign in.', 'success');
            setTimeout(() => window.location.href = '?page=login', 2000);
        } else {
            showAlert(result.message, 'danger');
        }
    });

    resendBtn.addEventListener('click', async function() {
        const result = await apiCall('auth.php?action=resend', 'POST', { email: pendingEmail });
        if (result.success) {
            showAlert('OTP resent successfully', 'success');
        } else {
            showAlert(result.message, 'danger');
        }
    });
}

function initDashboard() {
    const dateInput = document.getElementById('booking-date');
    const timeSelect = document.getElementById('booking-time');
    const bookingForm = document.getElementById('booking-form');

    if (!dateInput) return;

    flatpickr(dateInput, {
        minDate: '2026-04-01',
        maxDate: '2030-01-01',
        disable: [
            function(date) {
                return date.getDay() === 0;
            }
        ],
        dateFormat: 'Y-m-d',
        onChange: function(selectedDates, dateStr) {
            loadTimeSlots(dateStr);
        }
    });

    async function loadTimeSlots(date) {
        if (!date) return;
        timeSelect.innerHTML = '<option value="">Loading...</option>';
        
        const result = await apiCall(`appointments.php?action=slots&date=${date}`);
        
        if (result.success) {
            if (result.data.slots.length === 0) {
                timeSelect.innerHTML = '<option value="">No slots available</option>';
                return;
            }
            
            timeSelect.innerHTML = '<option value="">Select time</option>';
            result.data.slots.forEach(slot => {
                const option = document.createElement('option');
                option.value = slot;
                option.textContent = formatTime(slot);
                timeSelect.appendChild(option);
            });
        } else {
            timeSelect.innerHTML = '<option value="">Error loading slots</option>';
            showAlert(result.message, 'danger');
        }
    }

    function formatTime(time24) {
        const [hours, minutes] = time24.split(':');
        const h = parseInt(hours);
        const ampm = h >= 12 ? 'PM' : 'AM';
        const h12 = h % 12 || 12;
        return `${h12}:${minutes} ${ampm}`;
    }

    if (bookingForm) {
        bookingForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const date = dateInput.value;
            const time = timeSelect.value;

            const result = await apiCall('appointments.php?action=book', 'POST', { date, time });

            if (result.success) {
                showAlert('Appointment booked successfully!', 'success');
                bookingForm.reset();
                loadMyAppointments();
            } else {
                showAlert(result.message, 'danger');
            }
        });
    }

    loadMyAppointments();
}

async function loadMyAppointments() {
    const list = document.getElementById('my-appointments-list');
    if (!list) return;

    const result = await apiCall('appointments.php?action=my');

    if (result.success && result.data.appointments.length > 0) {
        let html = '<div class="list-group">';
        result.data.appointments.forEach(apt => {
            const date = new Date(apt.date);
            const formattedDate = date.toLocaleDateString('en-US', { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' });
            const [hours, minutes] = apt.time.split(':');
            const h = parseInt(hours);
            const ampm = h >= 12 ? 'PM' : 'AM';
            const h12 = h % 12 || 12;
            const formattedTime = `${h12}:${minutes} ${ampm}`;
            
            html += `<div class="list-group-item">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>${formattedDate}</strong><br>
                        <small class="text-muted">${formattedTime}</small>
                    </div>
                    <span class="badge bg-success">Booked</span>
                </div>
            </div>`;
        });
        html += '</div>';
        list.innerHTML = html;
    } else {
        list.innerHTML = '<p class="text-muted">No appointments yet. Book your first appointment!</p>';
    }
}

function initAdmin() {
    loadAdminStats();
    loadAdminAppointments();
    loadAdminUsers();
}

async function loadAdminStats() {
    const result = await apiCall('admin.php?action=stats');
    
    if (result.success) {
        document.getElementById('stat-users').textContent = result.data.stats.total_users;
        document.getElementById('stat-appointments').textContent = result.data.stats.total_appointments;
        document.getElementById('stat-today').textContent = result.data.stats.today_appointments;
        document.getElementById('stat-upcoming').textContent = result.data.stats.upcoming_appointments;
    }
}

async function loadAdminAppointments() {
    const result = await apiCall('admin.php?action=appointments');
    const tbody = document.querySelector('#admin-appointments-table tbody');
    
    if (result.success && tbody) {
        if (result.data.appointments.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3">No appointments</td></tr>';
            return;
        }
        
        tbody.innerHTML = result.data.appointments.map(apt => {
            const date = new Date(apt.date);
            const formattedDate = date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
            const [hours, minutes] = apt.time.split(':');
            const h = parseInt(hours);
            const ampm = h >= 12 ? 'PM' : 'AM';
            const h12 = h % 12 || 12;
            const formattedTime = `${h12}:${minutes} ${ampm}`;
            
            return `<tr>
                <td>${apt.user_name}<br><small class="text-muted">${apt.user_email}</small></td>
                <td>${formattedDate}</td>
                <td>${formattedTime}</td>
            </tr>`;
        }).join('');
    }
}

async function loadAdminUsers() {
    const result = await apiCall('admin.php?action=users');
    const tbody = document.querySelector('#admin-users-table tbody');
    
    if (result.success && tbody) {
        if (result.data.users.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3">No users</td></tr>';
            return;
        }
        
        tbody.innerHTML = result.data.users.map(user => `<tr>
            <td>${user.name}</td>
            <td>${user.email}</td>
            <td>${user.phone}</td>
        </tr>`).join('');
    }
}