const API_URL = 'api/';
let userData = null;
let selectedPatientId = null;
let selectedSlot = null;
let currentAppointmentId = null;

const timeSlots = [
    '09:00:00', '09:30:00', '10:00:00', '10:30:00', '11:00:00', '11:30:00',
    '12:00:00', '12:30:00', '14:00:00', '14:30:00', '15:00:00', '15:30:00',
    '16:00:00', '16:30:00', '17:00:00', '17:30:00', '18:00:00', '18:30:00'
];

document.addEventListener('DOMContentLoaded', function() {
    const user = localStorage.getItem('user');
    if(!user) {
        window.location.href = 'index.html';
        return;
    }
    
    userData = JSON.parse(user);
    document.getElementById('admin-name').textContent = userData.full_name;
    document.getElementById('admin-type').textContent = userData.user_type === 'admin' ? 'Administrator' : 'Staff';
    
    document.getElementById('booking-date').min = new Date().toISOString().split('T')[0];
    document.getElementById('booking-date').value = new Date().toISOString().split('T')[0];
    
    loadDashboardStats();
    loadTodayAppointments();
    loadAllAppointments();
    loadUsers();
    loadTimeSlotsDropdown();
    loadLogo();
    
    document.getElementById('logo-input').addEventListener('change', function() {
        uploadLogo(this);
    });
});

function showSection(sectionId) {
    document.querySelectorAll('.section-content').forEach(s => s.classList.add('hidden'));
    document.getElementById(sectionId + '-section').classList.remove('hidden');
    
    document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
    document.querySelector(`.nav-item[data-section="${sectionId}"]`).classList.add('active');
    
    if(sectionId === 'dashboard') {
        loadDashboardStats();
        loadTodayAppointments();
    } else if(sectionId === 'appointments') {
        loadAllAppointments();
    } else if(sectionId === 'users') {
        loadUsers();
    } else if(sectionId === 'booking') {
        loadAdminSlots();
    } else if(sectionId === 'notes') {
        loadAppointmentsForNotes();
    }
}

async function loadDashboardStats() {
    try {
        const response = await fetch(API_URL + 'users.php?action=getDashboardStats');
        const stats = await response.json();
        
        animateNumber('stat-visitors', stats.total_visitors);
        animateNumber('stat-today', stats.today_appointments);
        animateNumber('stat-pending', stats.pending_sessions);
        animateNumber('stat-completed', stats.completed_sessions);
    } catch(error) {
        showAlert('Error loading stats', 'error');
    }
}

function animateNumber(elementId, target) {
    const el = document.getElementById(elementId);
    let current = 0;
    const increment = target / 20;
    const interval = setInterval(() => {
        current += increment;
        if(current >= target) {
            el.textContent = target;
            clearInterval(interval);
        } else {
            el.textContent = Math.floor(current);
        }
    }, 30);
}

async function loadTodayAppointments() {
    try {
        const response = await fetch(API_URL + 'appointments.php?action=getTodayAppointments');
        const appointments = await response.json();
        
        const tbody = document.getElementById('today-appointments');
        
        if(appointments.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center">No appointments today</td></tr>';
            return;
        }
        
        tbody.innerHTML = appointments.map(apt => `
            <tr>
                <td>${apt.full_name}</td>
                <td>${formatTime(apt.time_slot)}</td>
                <td>${apt.booking_type === 'vip' ? 'VIP' : 'Visitor'}</td>
                <td><span class="status-badge ${apt.status}">${apt.status}</span></td>
                <td>
                    <button class="btn btn-sm btn-outline" onclick="viewAppointment(${apt.id})" title="View/Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    } catch(error) {
        console.error('Error:', error);
    }
}

async function loadAllAppointments() {
    try {
        const response = await fetch(API_URL + 'appointments.php?action=getAllAppointments');
        const appointments = await response.json();
        
        const tbody = document.getElementById('all-appointments');
        
        if(appointments.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center">No appointments</td></tr>';
            return;
        }
        
        tbody.innerHTML = appointments.map(apt => `
            <tr>
                <td>${apt.full_name}</td>
                <td>${formatDate(apt.appointment_date)}</td>
                <td>${formatTime(apt.time_slot)}</td>
                <td>${apt.booking_type}</td>
                <td><span class="status-badge ${apt.status}">${apt.status}</span></td>
                <td>${apt.next_appointment_date ? formatDate(apt.next_appointment_date) + ' ' + formatTime(apt.next_time_slot) : '-'}</td>
                <td>
                    <button class="btn btn-sm btn-outline" onclick="viewAppointment(${apt.id})" title="View">
                        <i class="fas fa-eye"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    } catch(error) {
        console.error('Error:', error);
    }
}

function filterAppointments(status, btn) {
    document.querySelectorAll('#appointments-section .filter-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    loadAllAppointments();
}

async function loadUsers() {
    try {
        const response = await fetch(API_URL + 'users.php?action=getAllUsers');
        const users = await response.json();
        
        const tbody = document.getElementById('users-table');
        
        if(users.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">No users</td></tr>';
            return;
        }
        
        tbody.innerHTML = users.map(u => `
            <tr>
                <td>${u.full_name}</td>
                <td>${u.email}</td>
                <td>${u.phone}</td>
                <td><span class="user-type-badge">${u.user_type}</span></td>
                <td>
                    <label class="toggle-switch">
                        <input type="checkbox" ${u.is_active ? 'checked' : ''} onchange="toggleUserStatus(${u.id}, this.checked)">
                        <span class="toggle-slider"></span>
                    </label>
                </td>
                <td>
                    <button class="btn btn-sm btn-outline" onclick="loadUserForPasswordEdit(${u.id}, '${u.full_name}')" title="Change Password">
                        <i class="fas fa-key"></i>
                    </button>
                </td>
            </tr>
        `).join('');
        
        updateUserSelects(users);
    } catch(error) {
        showAlert('Error loading users', 'error');
    }
}

function updateUserSelects(users) {
    const notesSelect = document.getElementById('notes-appointment');
    const passwordSelect = document.getElementById('user-password-select');
    
    notesSelect.innerHTML = '<option value="">Select an appointment...</option>';
    passwordSelect.innerHTML = '<option value="">Select user...</option>';
    
    users.forEach(u => {
        notesSelect.innerHTML += `<option value="${u.id}">${u.full_name}</option>`;
        passwordSelect.innerHTML += `<option value="${u.id}">${u.full_name}</option>`;
    });
}

function filterUsers(type, btn) {
    document.querySelectorAll('#users-section .filter-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    loadUsers();
}

async function toggleUserStatus(userId, isActive) {
    try {
        const response = await fetch(API_URL + 'users.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: userId, is_active: isActive ? 1 : 0 })
        });
        
        const data = await response.json();
        
        if(response.ok && data.success) {
            showAlert('User status updated', 'success');
        } else {
            showAlert(data.message || 'Failed to update status', 'error');
            loadUsers();
        }
    } catch(error) {
        showAlert('Error updating user', 'error');
        loadUsers();
    }
}

function openCreateUserModal() {
    document.getElementById('create-user-modal').classList.add('active');
}

async function createUser() {
    const userType = document.getElementById('new-user-type').value;
    const name = document.getElementById('new-user-name').value;
    const email = document.getElementById('new-user-email').value;
    const phone = document.getElementById('new-user-phone').value;
    const autoPassword = document.getElementById('auto-generate-password').checked;
    
    if(!name || !email || !phone) {
        showAlert('Please fill all fields', 'error');
        return;
    }
    
    try {
        const response = await fetch(API_URL + 'users.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                user_type: userType,
                full_name: name,
                email: email,
                phone: phone,
                auto_password: autoPassword,
                send_credentials: document.getElementById('auto-generate-password').checked
            })
        });
        
        const data = await response.json();
        
        if(response.ok && data.success) {
            showAlert('User created successfully' + (data.password ? '. Password: ' + data.password : ''), 'success');
            closeModal('create-user-modal');
            loadUsers();
            
            document.getElementById('new-user-name').value = '';
            document.getElementById('new-user-email').value = '';
            document.getElementById('new-user-phone').value = '';
        } else {
            showAlert(data.message || 'Failed to create user', 'error');
        }
    } catch(error) {
        showAlert('Error creating user', 'error');
    }
}

async function searchPatients() {
    const query = document.getElementById('patient-search').value;
    
    if(query.length < 2) {
        document.getElementById('patient-results').innerHTML = '';
        return;
    }
    
    try {
        const response = await fetch(API_URL + 'users.php?action=getAllUsers&user_type=visitors');
        const users = await response.json();
        
        const filtered = users.filter(u => 
            u.full_name.toLowerCase().includes(query.toLowerCase()) ||
            u.email.toLowerCase().includes(query.toLowerCase())
        );
        
        const results = document.getElementById('patient-results');
        
        if(filtered.length === 0) {
            results.innerHTML = '<div style="padding: 12px; color: var(--text-secondary);">No patients found</div>';
            return;
        }
        
        results.innerHTML = filtered.map(u => `
            <div style="padding: 12px; cursor: pointer; border-bottom: 1px solid var(--border);" onclick="selectPatient(${u.id}, '${u.full_name}')">
                <div style="font-weight: 600;">${u.full_name}</div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">${u.email}</div>
            </div>
        `).join('');
    } catch(error) {
        console.error('Error:', error);
    }
}

function selectPatient(id, name) {
    selectedPatientId = id;
    document.getElementById('patient-search').value = name;
    document.getElementById('patient-results').innerHTML = '';
}

async function loadAdminSlots() {
    const date = document.getElementById('booking-date').value;
    const container = document.getElementById('admin-slots-container');
    container.innerHTML = '<div class="loading"><div class="spinner"></div></div>';
    
    try {
        const response = await fetch(API_URL + 'appointments.php?action=getSlots&date=' + date);
        const bookedSlots = await response.json();
        
        container.innerHTML = '';
        
        timeSlots.forEach(time => {
            const slot = bookedSlots.find(s => s.time === time);
            const slotEl = document.createElement('div');
            slotEl.className = 'time-slot';
            
            if(slot) {
                if(slot.booking_type === 'visitor') {
                    slotEl.classList.add('booked-visitor');
                    slotEl.textContent = formatTime(time);
                } else if(slot.booking_type === 'auto') {
                    slotEl.classList.add('auto-booked');
                    slotEl.textContent = formatTime(time);
                } else {
                    slotEl.classList.add('unavailable');
                    slotEl.textContent = formatTime(time);
                }
            } else {
                slotEl.classList.add('available');
                slotEl.textContent = formatTime(time);
                slotEl.onclick = () => selectAdminSlot(time, slotEl);
            }
            
            container.appendChild(slotEl);
        });
    } catch(error) {
        container.innerHTML = '<p>Error loading slots</p>';
    }
}

function selectAdminSlot(time, element) {
    if(selectedSlot) {
        document.querySelector('#admin-slots-container .time-slot.selected')?.classList.remove('selected');
    }
    element.classList.add('selected');
    selectedSlot = time;
}

async function bookForPatient() {
    const date = document.getElementById('booking-date').value;
    
    const vipName = document.getElementById('vip-name').value;
    const vipPhone = document.getElementById('vip-phone').value;
    const vipEmail = document.getElementById('vip-email').value;
    const sendCredentials = document.getElementById('send-credentials').checked;
    
    if(!selectedSlot || !date) {
        showAlert('Please select a time slot and date', 'error');
        return;
    }
    
    if(vipName && vipEmail && !selectedPatientId) {
        try {
            const createResponse = await fetch(API_URL + 'users.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    user_type: 'visitor',
                    full_name: vipName,
                    email: vipEmail,
                    phone: vipPhone,
                    auto_password: sendCredentials,
                    send_credentials: sendCredentials
                })
            });
            
            const createData = await createResponse.json();
            
            if(!createResponse.ok || !createData.success) {
                showAlert(createData.message || 'Failed to create VIP patient', 'error');
                return;
            }
            
            showAlert('VIP patient created' + (createData.password ? '. Password: ' + createData.password : ''), 'success');
        } catch(error) {
            showAlert('Error creating patient', 'error');
            return;
        }
    }
    
    if(!selectedPatientId) {
        showAlert('Please select a patient or create a new VIP patient', 'error');
        return;
    }
    
    try {
        const response = await fetch(API_URL + 'appointments.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                visitor_id: selectedPatientId,
                date: date,
                time_slot: selectedSlot,
                booking_type: vipName ? 'vip' : 'visitor'
            })
        });
        
        const data = await response.json();
        
        if(response.ok && data.success) {
            showAlert('Appointment booked successfully', 'success');
            
            selectedSlot = null;
            selectedPatientId = null;
            document.getElementById('patient-search').value = '';
            document.getElementById('vip-name').value = '';
            document.getElementById('vip-phone').value = '';
            document.getElementById('vip-email').value = '';
            
            loadAdminSlots();
            loadTodayAppointments();
            loadAllAppointments();
        } else {
            showAlert(data.message || 'Failed to book appointment', 'error');
        }
    } catch(error) {
        showAlert('Error booking appointment', 'error');
    }
}

async function loadTimeSlotsDropdown() {
    const select = document.getElementById('next-time');
    
    timeSlots.forEach(time => {
        select.innerHTML += `<option value="${time}">${formatTime(time)}</option>`;
    });
}

async function loadAppointmentsForNotes() {
    try {
        const response = await fetch(API_URL + 'appointments.php?action=getAllAppointments');
        const appointments = await response.json();
        
        const select = document.getElementById('notes-appointment');
        select.innerHTML = '<option value="">Select an appointment...</option>';
        
        appointments.forEach(apt => {
            select.innerHTML += `<option value="${apt.id}">${apt.full_name} - ${formatDate(apt.appointment_date)} ${formatTime(apt.time_slot)}</option>`;
        });
    } catch(error) {
        console.error('Error:', error);
    }
}

async function loadAppointmentNotes() {
    const id = document.getElementById('notes-appointment').value;
    
    if(!id) {
        currentAppointmentId = null;
        clearNotesFields();
        return;
    }
    
    try {
        const response = await fetch(API_URL + 'appointments.php?action=getAppointmentDetails&id=' + id);
        const apt = await response.json();
        
        currentAppointmentId = id;
        
        document.getElementById('session-notes').value = apt.notes || '';
        document.getElementById('psychological-analysis').value = apt.psychological_analysis || '';
        document.getElementById('important-info').value = apt.psychological_analysis || '';
        document.getElementById('prescription').value = apt.prescription || '';
        document.getElementById('next-date').value = apt.next_appointment_date || '';
        document.getElementById('next-time').value = apt.next_time_slot || '';
    } catch(error) {
        console.error('Error:', error);
    }
}

function clearNotesFields() {
    document.getElementById('session-notes').value = '';
    document.getElementById('psychological-analysis').value = '';
    document.getElementById('important-info').value = '';
    document.getElementById('prescription').value = '';
    document.getElementById('next-date').value = '';
    document.getElementById('next-time').value = '';
}

async function saveAppointmentNotes() {
    if(!currentAppointmentId) {
        showAlert('Please select an appointment', 'error');
        return;
    }
    
    const notes = document.getElementById('session-notes').value;
    const psychological = document.getElementById('psychological-analysis').value + '\n\n--- Important Info ---\n' + document.getElementById('important-info').value;
    const prescription = document.getElementById('prescription').value;
    const nextDate = document.getElementById('next-date').value;
    const nextTime = document.getElementById('next-time').value;
    const autoBook = document.getElementById('auto-book').checked;
    
    try {
        const response = await fetch(API_URL + 'appointments.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                id: currentAppointmentId,
                notes: notes,
                psychological_analysis: psychological,
                prescription: prescription,
                next_appointment_date: autoBook ? nextDate : null,
                next_time_slot: autoBook ? nextTime : null
            })
        });
        
        const data = await response.json();
        
        if(response.ok) {
            showAlert(data.message || 'Notes saved successfully', 'success');
            loadAllAppointments();
        } else {
            showAlert(data.message || 'Failed to save notes', 'error');
        }
    } catch(error) {
        showAlert('Error saving notes', 'error');
    }
}

function loadUserForPasswordEdit(id, name) {
    document.getElementById('user-password-select').value = id;
    document.getElementById('notes-appointment').value = id;
    showSection('notes');
}

function loadUserForPassword() {
    // Already handled by select change
}

async function changeUserPassword() {
    const userId = document.getElementById('user-password-select').value;
    const newPassword = document.getElementById('new-password').value;
    
    if(!userId || !newPassword) {
        showAlert('Please select user and enter new password', 'error');
        return;
    }
    
    try {
        const response = await fetch(API_URL + 'users.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                id: userId,
                new_password: newPassword
            })
        });
        
        const data = await response.json();
        
        if(response.ok && data.success) {
            showAlert('Password changed successfully', 'success');
            document.getElementById('new-password').value = '';
        } else {
            showAlert(data.message || 'Failed to change password', 'error');
        }
    } catch(error) {
        showAlert('Error changing password', 'error');
    }
}

function viewAppointment(id) {
    document.getElementById('notes-appointment').value = id;
    loadAppointmentNotes();
    showSection('notes');
}

function formatTime(time) {
    const [hours, minutes] = time.split(':');
    const hour = parseInt(hours);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const displayHour = hour % 12 || 12;
    return `${displayHour}:${minutes} ${ampm}`;
}

function formatDate(date) {
    const d = new Date(date);
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

function showAlert(message, type) {
    const el = type === 'success' ? document.getElementById('success-alert') : document.getElementById('error-alert');
    el.textContent = message;
    el.style.display = 'block';
    el.style.opacity = '1';
    
    setTimeout(() => {
        el.style.display = 'none';
    }, 5000);
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
}

function logout() {
    localStorage.removeItem('user');
    window.location.href = 'index.html';
}

// Logo functions
async function loadLogo() {
    try {
        const res = await fetch(API_URL + 'logo.php');
        const data = await res.json();
        if (data.logo) {
            showLogo(data.logo);
        }
    } catch(_) {}
}

function showLogo(path) {
    const img = document.getElementById('clinic-logo-img');
    const def = document.getElementById('clinic-logo-default');
    img.src = path;
    img.style.display = '';
    def.style.display = 'none';
}

async function uploadLogo(input) {
    const file = input.files[0];
    if (!file) return;
    
    const status = document.getElementById('logo-upload-status');
    status.innerHTML = '<span style="color:var(--text-secondary)">Uploading...</span>';
    
    const fd = new FormData();
    fd.append('logo', file);
    
    document.getElementById('preview-img').src = URL.createObjectURL(file);
    document.getElementById('preview-img').style.display = '';
    document.getElementById('preview-placeholder').style.display = 'none';
    
    try {
        const res = await fetch(API_URL + 'logo.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (res.ok) {
            showLogo(data.logo);
            status.innerHTML = '<span style="color:var(--success)">Logo uploaded!</span>';
        } else {
            status.innerHTML = '<span style="color:var(--danger)">' + (data.message || 'Failed') + '</span>';
        }
    } catch(_) {
        status.innerHTML = '<span style="color:var(--danger)">Network error</span>';
    }
}

async function removeLogo() {
    try {
        await fetch(API_URL + 'logo.php', { method: 'DELETE' });
        document.getElementById('preview-img').style.display = 'none';
        document.getElementById('preview-placeholder').style.display = '';
        document.getElementById('clinic-logo-img').style.display = 'none';
        document.getElementById('clinic-logo-default').style.display = '';
        document.getElementById('logo-upload-status').innerHTML =
            '<span style="color:var(--text-secondary)">Logo removed</span>';
    } catch(_) {}
}