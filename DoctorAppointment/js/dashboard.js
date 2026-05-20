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
    loadTreatmentCategorySelect();
    
    loadBlogPosts();
    populateBlogCategorySelect();
    loadCategories();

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
    } else if(sectionId === 'blog') {
        loadBlogPosts();
        populateBlogCategorySelect();
    } else if(sectionId === 'categories') {
        loadCategories();
    } else if(sectionId === 'treatment-setup') {
        loadTreatmentCategories();
    } else if(sectionId === 'treatments') {
        loadAllTreatments();
    } else if(sectionId === 'finance') {
        loadFinanceStats();
    } else if(sectionId === 'patient-register') {
        loadRegisterTreatmentCategories();
    } else if(sectionId === 'patient-accounts') {
        loadPatientAccounts();
    } else if(sectionId === 'settings') {
        loadClinicSettings();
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

async function loadUsers(userType) {
    try {
        const url = userType && userType !== 'all' ? API_URL + 'users.php?action=getAllUsers&user_type=' + userType : API_URL + 'users.php?action=getAllUsers';
        const response = await fetch(url);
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
    loadUsers(type);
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
        showAlert(__('error_fill_fields'), 'error');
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
        // Load assigned treatment category if set
        if (apt.treatment_category_id) {
            document.getElementById('treatment-category-assign').value = apt.treatment_category_id;
            document.getElementById('tc-assign-help').textContent = 'Treatment plan assigned. Update steps below.';
        } else {
            document.getElementById('treatment-category-assign').value = '';
            document.getElementById('tc-assign-help').textContent = 'Selecting a category will auto-assign a treatment plan for this patient.';
        }
        // Load treatment steps if a plan exists for this appointment
        loadNotesTreatmentSteps(id);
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
    document.getElementById('treatment-category-assign').value = '';
    document.getElementById('notes-treatment-steps').classList.add('hidden');
    document.getElementById('notes-steps-container').innerHTML = '';
    document.getElementById('tc-assign-help').textContent = 'Selecting a category will auto-assign a treatment plan for this patient.';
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
    const treatmentCategoryId = document.getElementById('treatment-category-assign').value;
    
    try {
        const body = {
            id: currentAppointmentId,
            notes: notes,
            psychological_analysis: psychological,
            prescription: prescription,
            next_appointment_date: autoBook ? nextDate : null,
            next_time_slot: autoBook ? nextTime : null
        };
        if (treatmentCategoryId) {
            body.treatment_category_id = parseInt(treatmentCategoryId);
        }
        const response = await fetch(API_URL + 'appointments.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        });
        
        const data = await response.json();
        
        if(response.ok) {
            showAlert(data.message || 'Notes saved successfully', 'success');
            loadAllAppointments();
            // Reload treatment steps in case auto-assignment happened
            if (currentAppointmentId) loadNotesTreatmentSteps(currentAppointmentId);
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

function openModal(modalId) {
    const el = document.getElementById(modalId);
    if (el) el.classList.add('active');
}

function closeModal(modalId) {
    const el = document.getElementById(modalId);
    if (el) el.classList.remove('active');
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

/* ════════════════ BLOG FUNCTIONS ════════════════ */

async function loadBlogPosts() {
    const container = document.getElementById('blog-list');
    if (!container) return;
    try {
        const res = await fetch(API_URL + 'blog.php?action=getAdminPosts');
        const posts = await res.json();
        if (!posts.length) {
            container.innerHTML = '<div class="text-center" style="padding:40px;color:var(--text-light);"><i class="fas fa-newspaper" style="font-size:2rem;display:block;margin-bottom:12px;"></i>No blog posts yet. Click "New Blog" to get started!</div>';
            return;
        }
        container.innerHTML = posts.map(p => `
            <div class="blog-list-item">
                <div class="blog-list-left">
                    ${p.image1 ? `<img src="${p.image1}" class="blog-thumb">` : '<div class="blog-thumb blog-thumb-placeholder"><i class="fas fa-newspaper"></i></div>'}
                    <div class="blog-list-info">
                        <div class="blog-list-title">${p.title}</div>
                        <div class="blog-list-meta">
                            <span class="badge badge-outline">${p.category_name || 'Uncategorized'}</span>
                            <span class="text-muted">${new Date(p.created_at).toLocaleDateString()}</span>
                            ${!p.is_published ? '<span class="badge badge-warning">Draft</span>' : '<span class="badge badge-success">Published</span>'}
                        </div>
                    </div>
                </div>
                <div class="blog-list-actions">
                    <button class="btn btn-sm btn-outline" onclick="deleteBlogPost(${p.id})" title="Delete"><i class="fas fa-trash"></i></button>
                </div>
            </div>
        `).join('');
    } catch(_) {
        container.innerHTML = '<div class="text-center" style="padding:40px;color:var(--danger);">Error loading blog posts</div>';
    }
}

async function populateBlogCategorySelect() {
    const sel = document.getElementById('blog-category');
    if (!sel) return;
    try {
        const res = await fetch(API_URL + 'categories.php');
        const cats = await res.json();
        sel.innerHTML = '<option value="">Select category...</option>' + cats.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
    } catch(_) {}
}

function openBlogEditor() {
    document.getElementById('blog-editor-title').textContent = 'New Blog Post';
    document.getElementById('blog-title').value = '';
    document.getElementById('blog-editor').innerHTML = '';
    document.getElementById('blog-category').value = '';
    document.getElementById('blog-publish').value = '1';
    document.getElementById('blog-img1').value = '';
    document.getElementById('blog-img2').value = '';
    document.getElementById('blog-img3').value = '';
    document.getElementById('blog-video').value = '';
    document.getElementById('preview-img1').innerHTML = 'No file';
    document.getElementById('preview-img2').innerHTML = 'No file';
    document.getElementById('preview-img3').innerHTML = 'No file';
    document.getElementById('blog-editor-modal').classList.add('active');
}

function previewBlogImg(input, previewId) {
    const el = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { el.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;">`; };
        reader.readAsDataURL(input.files[0]);
    } else {
        el.innerHTML = 'No file';
    }
}

async function saveBlogPost() {
    const title = document.getElementById('blog-title').value.trim();
    const content = document.getElementById('blog-editor').innerHTML;
    const category_id = document.getElementById('blog-category').value;
    const is_published = document.getElementById('blog-publish').value;

    if (!title) { showAlert('Please enter a blog title', 'error'); return; }
    if (!content || content === '<br>') { showAlert('Please write some content', 'error'); return; }

    const fd = new FormData();
    fd.append('title', title);
    fd.append('content', content);
    fd.append('category_id', category_id);
    fd.append('is_published', is_published);

    const imgInputs = ['blog-img1', 'blog-img2', 'blog-img3'];
    imgInputs.forEach((id, i) => {
        const file = document.getElementById(id).files[0];
        if (file) fd.append(`image${i+1}`, file);
    });

    const videoFile = document.getElementById('blog-video').files[0];
    if (videoFile) fd.append('video', videoFile);

    try {
        const res = await fetch(API_URL + 'blog.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (res.ok && data.success) {
            showAlert('Blog post published!', 'success');
            closeModal('blog-editor-modal');
            loadBlogPosts();
        } else {
            showAlert(data.message || 'Failed to save', 'error');
        }
    } catch(_) {
        showAlert('Network error', 'error');
    }
}

async function deleteBlogPost(id) {
    if (!confirm('Delete this blog post?')) return;
    try {
        const res = await fetch(API_URL + 'blog.php', { method: 'DELETE', headers: {'Content-Type':'application/json'}, body: JSON.stringify({id}) });
        const data = await res.json();
        if (data.success) {
            showAlert('Blog deleted', 'success');
            loadBlogPosts();
        } else {
            showAlert('Failed to delete', 'error');
        }
    } catch(_) {
        showAlert('Network error', 'error');
    }
}

/* ════════════════ CATEGORY & SERVICE FUNCTIONS ════════════════ */

async function loadCategories() {
    const container = document.getElementById('category-list');
    if (!container) return;
    try {
        const [catsRes, svcsRes] = await Promise.all([
            fetch(API_URL + 'categories.php'),
            fetch(API_URL + 'services.php')
        ]);
        const cats = await catsRes.json();
        const svcs = await svcsRes.json();
        if (!cats.length) {
            container.innerHTML = '<div class="card"><div class="card-body"><div class="text-center" style="padding:40px;color:var(--text-light);">No categories created yet. Click "Add Category" to create your first one.</div></div></div>';
            return;
        }
        // Group services by category_id
        const svcGroups = {};
        svcs.forEach(s => {
            const cid = s.category_id;
            if (!svcGroups[cid]) svcGroups[cid] = [];
            svcGroups[cid].push(s);
        });
        let html = '<div class="cat-grid">';
        cats.forEach(c => {
            const items = svcGroups[c.id] || [];
            const imgHtml = c.image ? `<img src="${c.image}" class="cat-thumb">` : '';
            const frontBadge = c.show_on_front == 1 ? '' : '<span class="badge badge-secondary" style="font-size:0.7rem;margin-left:6px;">Hidden</span>';
            html += `<div class="cat-card">
                <div class="cat-card-header">
                    ${imgHtml}
                    <div class="cat-card-info">
                        <div class="cat-card-name">${escapeHtml(c.name)} ${frontBadge}</div>
                        <div class="cat-card-desc">${escapeHtml((c.description || '').substring(0, 100))}</div>
                        <div class="cat-card-meta"><span class="svc-count">${items.length} services</span></div>
                    </div>
                    <div class="cat-card-actions">
                        <button class="btn btn-sm btn-outline" onclick="editCategory(${c.id})" title="Edit"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-outline-success" onclick="openServiceItemModal(null, ${c.id})" title="Add Service"><i class="fas fa-plus"></i></button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteCategory(${c.id})" title="Delete"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
                <div class="cat-card-services">`;
            if (items.length) {
                html += `<div class="svc-grid">`;
                items.forEach(s => {
                    const sImg = s.image ? `<img src="${s.image}" class="svc-thumb">` : '';
                    const layoutLabel = s.layout || 'vertical';
                    const layoutIcons = {vertical:'fa-align-left', 'two-column':'fa-columns', alternating:'fa-exchange-alt', grid:'fa-th', zigzag:'fa-layer-group', card:'fa-id-card', masonry:'fa-th-large', hero:'fa-image', flex:'fa-arrows-alt-h', editorial:'fa-newspaper'};
                    html += `<div class="svc-card" data-id="${s.id}">
                        ${sImg}
                        <div class="svc-card-body">
                            <div class="svc-card-title">${escapeHtml(s.title)}</div>
                            <div class="svc-card-layout"><i class="fas ${layoutIcons[layoutLabel] || 'fa-align-left'}"></i> ${layoutLabel}</div>
                            <div class="svc-card-desc">${escapeHtml((s.content||'').substring(0, 100))}</div>
                        </div>
                        <div class="svc-card-actions">
                            <button class="btn btn-sm btn-outline" onclick="editServiceItem(${s.id})"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteServiceItem(${s.id})"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>`;
                });
                html += `</div>`;
            } else {
                html += `<div class="svc-empty">No services yet. <a href="#" onclick="openServiceItemModal(null,${c.id});return false;">Add one</a></div>`;
            }
            html += `</div></div>`;
        });
        html += '</div>';
        container.innerHTML = html;
    } catch(_) {
        container.innerHTML = '<div class="card"><div class="card-body"><div class="text-center" style="padding:40px;color:var(--danger);">Error loading categories</div></div></div>';
    }
}

function openCategoryModal(cat) {
    document.getElementById('cat-id').value = cat ? cat.id : '';
    document.getElementById('category-name').value = cat ? cat.name : '';
    document.getElementById('category-desc').value = cat ? (cat.description || '') : '';
    document.getElementById('cat-sort').value = cat ? (cat.sort_order || 0) : 0;
    document.getElementById('cat-show-front').checked = cat ? (cat.show_on_front != 0) : true;
    document.getElementById('cat-image').value = '';
    const preview = document.getElementById('cat-image-preview');
    if (cat && cat.image) {
        preview.style.display = 'block';
        document.getElementById('cat-image-preview-img').src = cat.image;
    } else {
        preview.style.display = 'none';
    }
    document.getElementById('cat-modal-title').textContent = cat ? 'Edit Category' : 'Add Category';
    openModal('category-modal');
}

function editCategory(id) {
    fetch(API_URL + 'categories.php')
        .then(r => r.json())
        .then(cats => {
            const cat = cats.find(c => c.id == id);
            if (cat) openCategoryModal(cat);
            else showAlert('Category not found', 'error');
        })
        .catch(() => showAlert('Failed to load category', 'error'));
}

async function saveCategory() {
    const id = document.getElementById('cat-id').value;
    const name = document.getElementById('category-name').value.trim();
    const description = document.getElementById('category-desc').value.trim();
    const sort_order = document.getElementById('cat-sort').value;
    const show_on_front = document.getElementById('cat-show-front').checked ? 1 : 0;
    const imageInput = document.getElementById('cat-image');

    if (!name) { showAlert('Please enter a category name', 'error'); return; }

    try {
        if (id) {
            // Update via PUT
            const res = await fetch(API_URL + 'categories.php', {
                method: 'PUT',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({id: parseInt(id), name, description, sort_order: parseInt(sort_order), show_on_front})
            });
            const data = await res.json();
            if (!data.success) throw new Error(data.message || 'Update failed');
        } else {
            const formData = new FormData();
            formData.append('name', name);
            formData.append('description', description);
            formData.append('sort_order', sort_order);
            formData.append('show_on_front', show_on_front);
            if (imageInput.files.length > 0) formData.append('image', imageInput.files[0]);
            const res = await fetch(API_URL + 'categories.php', { method: 'POST', body: formData });
            const data = await res.json();
            if (!data.success) throw new Error(data.message || 'Create failed');
        }
        showAlert('Category saved', 'success');
        closeModal('category-modal');
        loadCategories();
        populateBlogCategorySelect();
    } catch(e) {
        showAlert(e.message || 'Network error', 'error');
    }
}

async function deleteCategory(id) {
    if (!confirm('Delete this category? Its services will also be removed.')) return;
    try {
        const res = await fetch(API_URL + 'categories.php', { method: 'DELETE', headers: {'Content-Type':'application/json'}, body: JSON.stringify({id}) });
        const data = await res.json();
        if (data.success) {
            showAlert('Category deleted', 'success');
            loadCategories();
            populateBlogCategorySelect();
        }
    } catch(_) {
        showAlert('Network error', 'error');
    }
}

/* ════════════════ TREATMENT CATEGORIES ════════════════ */

async function loadTreatmentCategorySelect() {
    try {
        const res = await fetch(API_URL + 'treatment_categories.php');
        const cats = await res.json();
        const sel = document.getElementById('treatment-category-assign');
        if (sel) sel.innerHTML = '<option value="">-- None (no treatment plan) --</option>' +
            cats.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
        const sel2 = document.getElementById('reg-treatment-category');
        if (sel2) sel2.innerHTML = '<option value="">Select category...</option>' +
            cats.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
    } catch(_) {}
}

async function loadRegisterTreatmentCategories() {
    await loadTreatmentCategorySelect();
    // Toggle treatment select visibility
    const cb = document.getElementById('reg-assign-treatment');
    const grp = document.getElementById('reg-treatment-select-group');
    if (cb) cb.onchange = function() { grp.classList.toggle('hidden', !this.checked); };
}

let selectedTreatmentCategoryId = null;

async function loadTreatmentCategories() {
    try {
        const res = await fetch(API_URL + 'treatment_categories.php');
        const cats = await res.json();
        const container = document.getElementById('treatment-category-list');
        if (!cats.length) {
            container.innerHTML = '<div class="empty-state"><i class="fas fa-clinic-medical"></i><h3>No categories</h3><p>Add a treatment category to get started.</p></div>';
            return;
        }
        container.innerHTML = cats.map(c => `
            <div class="treatment-category-item ${selectedTreatmentCategoryId == c.id ? 'active' : ''}" data-category-id="${c.id}" onclick="selectTreatmentCategory(${c.id}, '${c.name.replace(/'/g,"\\'")}')">
                <div class="tc-left">
                    <div class="tc-icon"><i class="fas ${c.icon || 'fa-stethoscope'}"></i></div>
                    <div>
                        <div class="tc-name">${c.name}</div>
                        <div class="tc-meta">${c.description || ''} ${c.step_count > 0 ? '&middot; ' + c.step_count + ' step(s)' : ''}</div>
                    </div>
                </div>
                <div class="tc-actions">
                    <button class="btn btn-sm btn-outline" onclick="event.stopPropagation();editTreatmentCategory(${c.id},'${c.name.replace(/'/g,"\\'")}','${(c.description||'').replace(/'/g,"\\'")}','${c.icon || 'fa-stethoscope'}')" title="Edit"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-outline" onclick="event.stopPropagation();deleteTreatmentCategory(${c.id})" title="Delete"><i class="fas fa-trash"></i></button>
                </div>
            </div>
        `).join('');
    } catch(_) {
        document.getElementById('treatment-category-list').innerHTML = '<div class="text-center" style="padding:40px;color:var(--danger);">Error loading categories</div>';
    }
}

function selectTreatmentCategory(id, name) {
    selectedTreatmentCategoryId = id;
    document.getElementById('selected-category-label').textContent = '(' + name + ')';
    document.getElementById('add-step-btn').style.display = '';
    document.getElementById('ps-category-id').value = id;
    document.querySelectorAll('#treatment-category-list .treatment-category-item').forEach(el => el.classList.remove('active'));
    const activeEl = document.querySelector(`#treatment-category-list .treatment-category-item[data-category-id="${id}"]`);
    if (activeEl) activeEl.classList.add('active');
    loadProtocolSteps(id);
}

function openTreatmentCategoryModal() {
    document.getElementById('treatment-category-modal-title').textContent = 'Add Treatment Category';
    document.getElementById('tc-name').value = '';
    document.getElementById('tc-description').value = '';
    document.getElementById('tc-icon').value = 'fa-stethoscope';
    document.getElementById('treatment-category-modal').dataset.editId = '';
    document.getElementById('treatment-category-modal').classList.add('active');
}

function editTreatmentCategory(id, name, desc, icon) {
    document.getElementById('treatment-category-modal-title').textContent = 'Edit Treatment Category';
    document.getElementById('tc-name').value = name;
    document.getElementById('tc-description').value = desc;
    document.getElementById('tc-icon').value = icon;
    document.getElementById('treatment-category-modal').dataset.editId = id;
    document.getElementById('treatment-category-modal').classList.add('active');
}

async function saveTreatmentCategory() {
    const name = document.getElementById('tc-name').value.trim();
    const description = document.getElementById('tc-description').value.trim();
    const icon = document.getElementById('tc-icon').value.trim() || 'fa-stethoscope';
    const editId = document.getElementById('treatment-category-modal').dataset.editId;
    if (!name) { showAlert('Please enter a category name', 'error'); return; }
    try {
        const method = editId ? 'PUT' : 'POST';
        const body = editId ? { id: parseInt(editId), name, description, icon } : { name, description, icon };
        const res = await fetch(API_URL + 'treatment_categories.php', {
            method, headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body)
        });
        const data = await res.json();
        if (data.success) {
            showAlert(editId ? 'Category updated' : 'Category created', 'success');
            closeModal('treatment-category-modal');
            loadTreatmentCategories();
        } else {
            showAlert(data.message || 'Failed to save', 'error');
        }
    } catch(_) { showAlert('Network error', 'error'); }
}

async function deleteTreatmentCategory(id) {
    if (!confirm('Delete this treatment category? Associated protocol steps will also be deleted.')) return;
    try {
        const res = await fetch(API_URL + 'treatment_categories.php', {
            method: 'DELETE', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id })
        });
        const data = await res.json();
        if (data.success) {
            showAlert('Category deleted', 'success');
            if (selectedTreatmentCategoryId == id) {
                selectedTreatmentCategoryId = null;
                document.getElementById('selected-category-label').textContent = '(select a category above)';
                document.getElementById('add-step-btn').style.display = 'none';
                document.getElementById('protocol-steps-list').innerHTML = '<div class="empty-state"><i class="fas fa-arrow-up"></i><h3>Select a category</h3><p>Click a category above to manage its protocol steps.</p></div>';
            }
            loadTreatmentCategories();
        }
    } catch(_) { showAlert('Network error', 'error'); }
}

/* ════════════════ NOTES TREATMENT STEPS ════════════════ */

async function loadNotesTreatmentSteps(appointmentId) {
    const container = document.getElementById('notes-treatment-steps');
    const stepsContainer = document.getElementById('notes-steps-container');
    if (!appointmentId) { container.classList.add('hidden'); return; }
    try {
        const res = await fetch(API_URL + 'patient_treatments.php?action=getByAppointment&appointment_id=' + appointmentId);
        const treatment = await res.json();
        if (!treatment || !treatment.steps || !treatment.steps.length) {
            container.classList.add('hidden');
            return;
        }
        container.classList.remove('hidden');
        const completed = treatment.steps.filter(s => s.status === 'completed').length;
        const total = treatment.steps.length;
        stepsContainer.innerHTML = `
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                <span style="font-size:0.85rem;color:var(--text-light);">${completed}/${total} steps completed</span>
                <span style="font-size:0.85rem;font-weight:600;">₹${parseFloat(treatment.received_amount).toFixed(2)} / ₹${parseFloat(treatment.total_amount).toFixed(2)} paid</span>
            </div>
            <div style="height:6px;background:var(--border);border-radius:3px;overflow:hidden;margin-bottom:12px;">
                <div style="height:100%;width:${total > 0 ? (completed/total*100) : 0}%;background:var(--success);border-radius:3px;transition:width 0.4s;"></div>
            </div>
            ${treatment.steps.map(s => `
                <div class="notes-step-item ${s.status}">
                    <div class="ns-left">
                        <div class="ns-number ${s.status}">${s.step_number}</div>
                        <div>
                            <div class="ns-name">${s.step_name}</div>
                            <div class="ns-desc">${s.description || ''}</div>
                            <div class="ns-amounts">Amount: ₹${parseFloat(s.amount).toFixed(2)} | Paid: <span id="ns-paid-${s.id}">₹${parseFloat(s.paid_amount).toFixed(2)}</span></div>
                        </div>
                    </div>
                    <div class="ns-right">
                        <span class="ns-status ${s.status}">${s.status}</span>
                        ${s.status === 'pending' ? `
                            <button class="btn btn-sm btn-success" onclick="updateNotesStep(${s.id},'completed',${s.amount})" title="Mark Complete"><i class="fas fa-check"></i></button>
                        ` : ''}
                        ${s.status === 'pending' ? `
                            <button class="btn btn-sm btn-outline" onclick="updateNotesStep(${s.id},'skipped',0)" title="Skip" style="color:var(--danger);border-color:var(--danger);"><i class="fas fa-ban"></i></button>
                        ` : ''}
                        <button class="btn btn-sm btn-outline" onclick="openNotesStepPaidModal(${s.id},${s.paid_amount || 0})" title="Update Payment"><i class="fas fa-rupee-sign"></i></button>
                    </div>
                </div>
            `).join('')}
        `;
    } catch(_) {
        container.classList.add('hidden');
    }
}

function onTreatmentCategoryChange() {
    // When category changes, reload steps to reflect new assignment on save
    const sel = document.getElementById('treatment-category-assign').value;
    if (sel) {
        document.getElementById('tc-assign-help').textContent = 'A new treatment plan will be created on save (if none exists).';
    } else {
        document.getElementById('tc-assign-help').textContent = 'Selecting a category will auto-assign a treatment plan for this patient.';
    }
}

function openNotesStepPaidModal(stepId, currentPaid) {
    document.getElementById('ns-paid-step-id').value = stepId;
    document.getElementById('ns-paid-amount').value = currentPaid;
    document.getElementById('ns-paid-modal').classList.add('active');
}

async function saveNotesStepPaid() {
    const stepId = document.getElementById('ns-paid-step-id').value;
    const paidAmount = parseFloat(document.getElementById('ns-paid-amount').value) || 0;
    if (!stepId) return;
    try {
        const res = await fetch(API_URL + 'patient_treatments.php?action=updateStep', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ step_id: parseInt(stepId), paid_amount: paidAmount, status: 'completed' })
        });
        const data = await res.json();
        if (data.success) {
            showAlert('Payment updated', 'success');
            closeModal('ns-paid-modal');
            if (currentAppointmentId) loadNotesTreatmentSteps(currentAppointmentId);
        } else {
            showAlert(data.message || 'Failed', 'error');
        }
    } catch(_) { showAlert('Network error', 'error'); }
}

async function updateNotesStep(stepId, status, paidAmount) {
    try {
        const res = await fetch(API_URL + 'patient_treatments.php?action=updateStep', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ step_id: stepId, status, paid_amount: paidAmount })
        });
        const data = await res.json();
        if (data.success) {
            showAlert('Step ' + status, 'success');
            if (currentAppointmentId) loadNotesTreatmentSteps(currentAppointmentId);
        } else {
            showAlert(data.message || 'Failed', 'error');
        }
    } catch(_) { showAlert('Network error', 'error'); }
}

/* ════════════════ PROTOCOL STEPS ════════════════ */

async function loadProtocolSteps(categoryId) {
    const container = document.getElementById('protocol-steps-list');
    container.innerHTML = '<div class="loading"><div class="spinner"></div></div>';
    try {
        const res = await fetch(API_URL + 'treatment_protocols.php?category_id=' + categoryId);
        const steps = await res.json();
        if (!steps.length) {
            container.innerHTML = '<div class="empty-state"><i class="fas fa-list-ol"></i><h3>No steps defined</h3><p>Add protocol steps for this treatment category.</p></div>';
            return;
        }
        let totalAmount = 0;
        steps.forEach(s => totalAmount += parseFloat(s.amount) || 0);
        container.innerHTML = steps.map(s => `
            <div class="protocol-step-item">
                <div class="ps-left">
                    <div class="ps-number">${s.step_number}</div>
                    <div>
                        <div class="ps-name">${s.step_name}</div>
                        <div class="ps-desc">${s.description || ''}</div>
                    </div>
                </div>
                <div class="ps-right">
                    <div class="ps-amount">₹${parseFloat(s.amount).toFixed(2)}</div>
                    <button class="btn btn-sm btn-outline" onclick="editProtocolStep(${s.id},${s.step_number},'${s.step_name.replace(/'/g,"\\'")}','${(s.description||'').replace(/'/g,"\\'")}',${s.amount})" title="Edit"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-outline" onclick="deleteProtocolStep(${s.id})" title="Delete"><i class="fas fa-trash"></i></button>
                </div>
            </div>
        `).join('');
        container.innerHTML += `<div class="protocol-total">Total Package: <strong>₹${totalAmount.toFixed(2)}</strong></div>`;
    } catch(_) {
        container.innerHTML = '<div class="text-center" style="padding:40px;color:var(--danger);">Error loading steps</div>';
    }
}

function openProtocolStepModal() {
    if (!selectedTreatmentCategoryId) { showAlert('Please select a category first', 'error'); return; }
    document.getElementById('protocol-step-modal-title').textContent = 'Add Protocol Step';
    document.getElementById('ps-name').value = '';
    document.getElementById('ps-description').value = '';
    document.getElementById('ps-number').value = '';
    document.getElementById('ps-amount').value = '0';
    document.getElementById('ps-edit-id').value = '';
    document.getElementById('protocol-step-modal').classList.add('active');
    // auto-suggest next step number
    const steps = document.querySelectorAll('#protocol-steps-list .protocol-step-item');
    if (steps.length > 0) {
        const lastNum = parseInt(steps[steps.length - 1].querySelector('.ps-number').textContent) || 0;
        document.getElementById('ps-number').value = lastNum + 1;
    } else {
        document.getElementById('ps-number').value = 1;
    }
}

function editProtocolStep(id, stepNumber, name, desc, amount) {
    document.getElementById('protocol-step-modal-title').textContent = 'Edit Protocol Step';
    document.getElementById('ps-name').value = name;
    document.getElementById('ps-description').value = desc;
    document.getElementById('ps-number').value = stepNumber;
    document.getElementById('ps-amount').value = amount;
    document.getElementById('ps-edit-id').value = id;
    document.getElementById('protocol-step-modal').classList.add('active');
}

async function saveProtocolStep() {
    const name = document.getElementById('ps-name').value.trim();
    const description = document.getElementById('ps-description').value.trim();
    const stepNumber = parseInt(document.getElementById('ps-number').value) || 1;
    const amount = parseFloat(document.getElementById('ps-amount').value) || 0;
    const categoryId = document.getElementById('ps-category-id').value;
    const editId = document.getElementById('ps-edit-id').value;
    if (!name) { showAlert('Please enter a step name', 'error'); return; }
    if (!categoryId) { showAlert('No category selected', 'error'); return; }
    try {
        const method = editId ? 'PUT' : 'POST';
        const body = editId
            ? { id: parseInt(editId), step_name: name, description, step_number: stepNumber, amount }
            : { category_id: parseInt(categoryId), step_name: name, description, step_number: stepNumber, amount };
        const res = await fetch(API_URL + 'treatment_protocols.php', {
            method, headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body)
        });
        const data = await res.json();
        if (data.success) {
            showAlert(editId ? 'Step updated' : 'Step added', 'success');
            closeModal('protocol-step-modal');
            if (selectedTreatmentCategoryId) loadProtocolSteps(selectedTreatmentCategoryId);
            loadTreatmentCategories(); // refresh step counts
        } else {
            showAlert(data.message || 'Failed to save', 'error');
        }
    } catch(_) { showAlert('Network error', 'error'); }
}

async function deleteProtocolStep(id) {
    if (!confirm('Delete this protocol step?')) return;
    try {
        const res = await fetch(API_URL + 'treatment_protocols.php', {
            method: 'DELETE', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id })
        });
        const data = await res.json();
        if (data.success) {
            showAlert('Step deleted', 'success');
            if (selectedTreatmentCategoryId) loadProtocolSteps(selectedTreatmentCategoryId);
            loadTreatmentCategories();
        }
    } catch(_) { showAlert('Network error', 'error'); }
}

/* ════════════════ TREATMENT PLANS (Admin view) ════════════════ */

async function loadAllTreatments() {
    const container = document.getElementById('all-treatments-list');
    container.innerHTML = '<div class="loading"><div class="spinner"></div></div>';
    try {
        const res = await fetch(API_URL + 'patient_treatments.php?action=getAllTreatments');
        const treatments = await res.json();
        if (!treatments.length) {
            container.innerHTML = '<div class="empty-state"><i class="fas fa-procedures"></i><h3>No treatment plans</h3><p>Treatment plans are created automatically when a diagnosis is set during an appointment.</p></div>';
            return;
        }
        container.innerHTML = treatments.map(t => `
            <div class="treatment-plan-card">
                <div class="tp-header">
                    <div class="tp-patient-info">
                        <div class="tp-patient-name">${t.patient_name}</div>
                        <div class="tp-meta">${t.patient_email} &middot; ${t.patient_phone || ''}</div>
                    </div>
                    <div class="tp-category-badge"><i class="fas ${t.icon || 'fa-stethoscope'}"></i> ${t.category_name}</div>
                    <div class="tp-status-badge ${t.status}">${t.status}</div>
                </div>
                <div class="tp-progress">
                    <div class="tp-progress-bar">
                        <div class="tp-progress-fill" style="width:${t.total_steps > 0 ? (t.completed_steps / t.total_steps * 100) : 0}%"></div>
                    </div>
                    <span class="tp-progress-text">${t.completed_steps}/${t.total_steps} steps</span>
                </div>
                <div class="tp-finance-row">
                    <span>Receivable: <strong>₹${parseFloat(t.total_amount).toFixed(2)}</strong></span>
                    <span>Received: <strong>₹${parseFloat(t.received_amount).toFixed(2)}</strong></span>
                    <span class="${(t.total_amount - t.received_amount) > 0 ? 'text-warning' : 'text-success'}">Balance: <strong>₹${(t.total_amount - t.received_amount).toFixed(2)}</strong></span>
                </div>
                <div class="tp-actions">
                    <button class="btn btn-sm btn-outline" onclick="toggleTreatmentSteps(${t.id}, this)"><i class="fas fa-list"></i> View Steps</button>
                    ${t.status === 'active' ? `<button class="btn btn-sm btn-outline" onclick="cancelTreatment(${t.id})" style="color:var(--danger);border-color:var(--danger);"><i class="fas fa-ban"></i> Cancel</button>` : ''}
                </div>
                <div class="tp-steps-container" id="tp-steps-${t.id}" style="display:none;">
                    <div class="loading"><div class="spinner"></div></div>
                </div>
            </div>
        `).join('');
    } catch(_) {
        container.innerHTML = '<div class="text-center" style="padding:40px;color:var(--danger);">Error loading treatments</div>';
    }
}

async function toggleTreatmentSteps(treatmentId, btn) {
    const container = document.getElementById('tp-steps-' + treatmentId);
    if (container.style.display === 'block') {
        container.style.display = 'none';
        btn.innerHTML = '<i class="fas fa-list"></i> View Steps';
        return;
    }
    container.style.display = 'block';
    btn.innerHTML = '<i class="fas fa-list"></i> Loading...';
    try {
        const res = await fetch(API_URL + 'patient_treatments.php?action=getSteps&treatment_id=' + treatmentId);
        const steps = await res.json();
        if (!steps.length) {
            container.innerHTML = '<div class="text-center" style="padding:16px;color:var(--text-light);">No steps found</div>';
        } else {
            container.innerHTML = steps.map(s => `
                <div class="tp-step-item ${s.status}">
                    <div class="tps-left">
                        <div class="tps-number">${s.step_number}</div>
                        <div>
                            <div class="tps-name">${s.step_name}</div>
                            <div class="tps-desc">${s.description || ''}</div>
                            <div class="tps-meta">Amount: ₹${parseFloat(s.amount).toFixed(2)} | Paid: ₹${parseFloat(s.paid_amount).toFixed(2)} ${s.status === 'completed' ? '| Completed: ' + (s.completed_at ? new Date(s.completed_at).toLocaleDateString() : '') : ''}</div>
                        </div>
                    </div>
                    <div class="tps-right">
                        <span class="tp-step-badge ${s.status}">${s.status}</span>
                        <button class="btn btn-sm btn-outline" onclick="openUpdateStepModal(${s.id},'${s.status}',${s.paid_amount || 0})" title="Update"><i class="fas fa-edit"></i></button>
                    </div>
                </div>
            `).join('');
        }
        btn.innerHTML = '<i class="fas fa-list"></i> View Steps';
    } catch(_) {
        container.innerHTML = '<div style="color:var(--danger);padding:16px;">Error loading steps</div>';
        btn.innerHTML = '<i class="fas fa-list"></i> View Steps';
    }
}

function openUpdateStepModal(stepId, status, paidAmount) {
    document.getElementById('us-step-id').value = stepId;
    document.getElementById('us-status').value = status || 'pending';
    document.getElementById('us-paid').value = paidAmount || 0;
    document.getElementById('us-notes').value = '';
    document.getElementById('update-step-modal').classList.add('active');
}

async function saveUpdateStep() {
    const stepId = document.getElementById('us-step-id').value;
    const status = document.getElementById('us-status').value;
    const paidAmount = parseFloat(document.getElementById('us-paid').value) || 0;
    const notes = document.getElementById('us-notes').value.trim();
    if (!stepId) { showAlert('No step selected', 'error'); return; }
    try {
        const res = await fetch(API_URL + 'patient_treatments.php?action=updateStep', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ step_id: parseInt(stepId), status, paid_amount: paidAmount, notes })
        });
        const data = await res.json();
        if (data.success) {
            showAlert('Step updated', 'success');
            closeModal('update-step-modal');
            loadAllTreatments();
        } else {
            showAlert(data.message || 'Failed to update', 'error');
        }
    } catch(_) { showAlert('Network error', 'error'); }
}

async function cancelTreatment(id) {
    if (!confirm('Cancel this treatment plan?')) return;
    try {
        const res = await fetch(API_URL + 'patient_treatments.php?action=cancelTreatment', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ treatment_id: id })
        });
        const data = await res.json();
        if (data.success) {
            showAlert('Treatment cancelled', 'success');
            loadAllTreatments();
        } else {
            showAlert(data.message || 'Failed to cancel', 'error');
        }
    } catch(_) { showAlert('Network error', 'error'); }
}

/* ════════════════ FINANCE ════════════════ */

async function loadFinanceStats() {
    try {
        const [statsRes, catRes] = await Promise.all([
            fetch(API_URL + 'patient_treatments.php?action=getFinanceStats'),
            fetch(API_URL + 'patient_treatments.php?action=getFinanceByCategory')
        ]);
        const stats = await statsRes.json();
        const categories = await catRes.json();
        animateAmount('fin-receivable', stats.total_receivable);
        animateAmount('fin-received', stats.total_received);
        animateAmount('fin-balance', stats.balance);
        document.getElementById('fin-active').textContent = stats.active_treatments;

        const breakdown = document.getElementById('finance-breakdown');
        document.getElementById('finance-breakdown-title').textContent = 'Category-wise Breakdown';

        if (!categories.length) {
            breakdown.innerHTML = '<div class="text-center" style="padding:20px;color:var(--text-light);">No categories found.</div>';
            return;
        }

        let grandRecv = 0, grandPaid = 0;
        const rows = categories.map(c => {
            const recv = parseFloat(c.total_receivable) || 0;
            const paid = parseFloat(c.total_received) || 0;
            grandRecv += recv; grandPaid += paid;
            const balance = recv - paid;
            return `<tr class="fin-cat-row" onclick="openFinanceDrill(${c.id}, '${escapeHtml(c.name)}')">
                <td><strong>${escapeHtml(c.name)}</strong></td>
                <td>${c.patient_count} patients</td>
                <td>${c.treatment_count} treatments</td>
                <td>₹${recv.toFixed(2)}</td>
                <td>₹${paid.toFixed(2)}</td>
                <td class="${balance > 0 ? 'text-warning' : 'text-success'}">₹${balance.toFixed(2)}</td>
            </tr>`;
        }).join('');

        breakdown.innerHTML = `
            <table class="data-table fin-cat-table">
                <thead><tr><th>Category</th><th>Patients</th><th>Treatments</th><th>Receivable</th><th>Received</th><th>Balance</th></tr></thead>
                <tbody>${rows}</tbody>
                <tfoot><tr>
                    <td><strong>Total</strong></td>
                    <td></td><td></td>
                    <td><strong>₹${grandRecv.toFixed(2)}</strong></td>
                    <td><strong>₹${grandPaid.toFixed(2)}</strong></td>
                    <td class="${(grandRecv - grandPaid) > 0 ? 'text-warning' : 'text-success'}"><strong>₹${(grandRecv - grandPaid).toFixed(2)}</strong></td>
                </tr></tfoot>
            </table>
            <p style="color:var(--text-light);font-size:0.78rem;margin-top:8px;text-align:center;">Click a category row to see patient-level details.</p>
        `;
    } catch(_) {
        showAlert('Error loading finance stats', 'error');
    }
}

async function openFinanceDrill(categoryId, categoryName) {
    document.getElementById('fin-drill-title').textContent = categoryName + ' — Patient Details';
    document.getElementById('fin-drill-body').innerHTML = '<div class="loading"><div class="spinner"></div></div>';
    openModal('finance-drill-modal');
    try {
        const res = await fetch(API_URL + 'patient_treatments.php?action=getFinanceByCategoryPatients&category_id=' + categoryId);
        const patients = await res.json();
        if (!patients.length) {
            document.getElementById('fin-drill-body').innerHTML = '<div class="text-center" style="padding:20px;color:var(--text-light);">No patients in this category.</div>';
            return;
        }
        let totalRecv = 0, totalPaid = 0;
        const rows = patients.map(p => {
            const recv = parseFloat(p.total_receivable) || 0;
            const paid = parseFloat(p.total_received) || 0;
            totalRecv += recv; totalPaid += paid;
            const balance = recv - paid;
            return `<tr>
                <td><strong>${escapeHtml(p.full_name)}</strong></td>
                <td>${p.email || '-'}</td>
                <td>${p.phone || '-'}</td>
                <td>₹${recv.toFixed(2)}</td>
                <td>₹${paid.toFixed(2)}</td>
                <td class="${balance > 0 ? 'text-warning' : 'text-success'}">₹${balance.toFixed(2)}</td>
                <td><span class="status-badge ${p.treatment_status}">${p.treatment_status}</span></td>
            </tr>`;
        }).join('');
        document.getElementById('fin-drill-body').innerHTML = `
            <table class="data-table">
                <thead><tr><th>Patient</th><th>Email</th><th>Phone</th><th>Receivable</th><th>Received</th><th>Balance</th><th>Status</th></tr></thead>
                <tbody>${rows}</tbody>
                <tfoot><tr>
                    <td><strong>Total</strong></td><td></td><td></td>
                    <td><strong>₹${totalRecv.toFixed(2)}</strong></td>
                    <td><strong>₹${totalPaid.toFixed(2)}</strong></td>
                    <td class="${(totalRecv - totalPaid) > 0 ? 'text-warning' : 'text-success'}"><strong>₹${(totalRecv - totalPaid).toFixed(2)}</strong></td>
                    <td></td>
                </tr></tfoot>
            </table>
        `;
    } catch(_) {
        document.getElementById('fin-drill-body').innerHTML = '<div class="text-center" style="padding:20px;color:var(--danger);">Error loading patient data</div>';
    }
}

function printFinance() {
    const content = document.getElementById('finance-breakdown');
    const title = document.getElementById('finance-breakdown-title').textContent;
    const statsHtml = document.querySelector('.stats-grid')?.outerHTML || '';
    const win = window.open('', '_blank');
    win.document.write(`
        <html><head><title>Finance Report</title>
        <link rel="stylesheet" href="css/style.css">
        <style>
            body { padding: 20px; font-family: system-ui, sans-serif; }
            .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-bottom:24px; }
            .stat-card { padding:16px; border:1px solid #ddd; border-radius:8px; }
            .stat-value { font-size:1.5rem; font-weight:700; }
            .stat-label { font-size:0.8rem; color:#666; }
            .stat-icon { display:none; }
            .data-table { width:100%; border-collapse:collapse; font-size:0.85rem; }
            .data-table th, .data-table td { border:1px solid #ccc; padding:6px 10px; text-align:left; }
            .data-table th { background:#f5f5f5; }
            .fin-cat-row { cursor:default; }
            .status-badge { padding:2px 6px; border-radius:4px; font-size:0.72rem; }
            .status-badge.active { background:#fff3cd; }
            .status-badge.completed { background:#d4edda; }
            .status-badge.cancelled { background:#f8d7da; }
            .text-warning { color:#856404; }
            .text-success { color:#155724; }
            @media print { body { padding:0; } }
        </style></head><body>
        <h2 style="margin-bottom:4px;">Finance Report</h2>
        <p style="color:#666;margin-bottom:20px;">${new Date().toLocaleDateString()}</p>
        ${statsHtml}
        <h3>${title}</h3>
        ${content.innerHTML}
        </body></html>
    `);
    win.document.close();
    setTimeout(() => { win.print(); }, 500);
}

function exportFinanceExcel() {
    // Build CSV from the current breakdown table
    const table = document.querySelector('#finance-breakdown .data-table');
    if (!table) { showAlert('No data to export', 'error'); return; }
    let csv = '\uFEFF'; // BOM for Excel UTF-8
    // Headers
    const ths = table.querySelectorAll('thead th');
    csv += Array.from(ths).map(th => '"' + th.textContent.trim() + '"').join(',') + '\n';
    // Body rows
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        csv += Array.from(cells).map(td => '"' + td.textContent.trim() + '"').join(',') + '\n';
    });
    // Footer
    const foot = table.querySelector('tfoot tr');
    if (foot) {
        const cells = foot.querySelectorAll('td');
        csv += Array.from(cells).map(td => '"' + td.textContent.trim() + '"').join(',') + '\n';
    }
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'Finance_Report_' + new Date().toISOString().slice(0,10) + '.csv';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(link.href);
}

function animateAmount(elementId, target) {
    const el = document.getElementById(elementId);
    let current = 0;
    const increment = target / 20;
    const interval = setInterval(() => {
        current += increment;
        if (current >= target) {
            el.textContent = '₹' + target.toFixed(2);
            clearInterval(interval);
        } else {
            el.textContent = '₹' + current.toFixed(2);
        }
    }, 30);
}

/* ════════════════ PATIENT REGISTER ════════════════ */

async function registerPatient() {
    const name = document.getElementById('reg-name').value.trim();
    const email = document.getElementById('reg-email').value.trim();
    const phone = document.getElementById('reg-phone').value.trim();
    const address = document.getElementById('reg-address').value.trim();
    const dob = document.getElementById('reg-dob').value;
    const gender = document.getElementById('reg-gender').value;
    const emergencyName = document.getElementById('reg-emergency-name').value.trim();
    const emergencyPhone = document.getElementById('reg-emergency-phone').value.trim();
    const medicalHistory = document.getElementById('reg-medical-history').value.trim();
    const sendCredentials = document.getElementById('reg-send-credentials').checked;
    const assignTreatment = document.getElementById('reg-assign-treatment').checked;
    const treatmentCategoryId = document.getElementById('reg-treatment-category').value;
    const resultEl = document.getElementById('reg-result');

    if (!name || !email) { resultEl.innerHTML = '<span style="color:var(--danger);">Name and Email are required</span>'; return; }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { resultEl.innerHTML = '<span style="color:var(--danger);">Invalid email</span>'; return; }

    resultEl.innerHTML = '<span style="color:var(--text-secondary);">Registering...</span>';
    try {
        const res = await fetch(API_URL + 'users.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                user_type: 'visitor',
                full_name: name,
                email: email,
                phone: phone,
                auto_password: sendCredentials,
                send_credentials: sendCredentials
            })
        });
        const data = await res.json();
        if (data.success) {
            let msg = 'Patient registered successfully';
            if (data.password) msg += '. Password: ' + data.password;
            resultEl.innerHTML = '<span style="color:var(--success);font-weight:600;">' + msg + '</span>';

            // Auto-assign treatment if requested
            if (assignTreatment && treatmentCategoryId && data.id) {
                try {
                    await fetch(API_URL + 'patient_treatments.php?action=assignTreatment', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ patient_id: data.id, category_id: parseInt(treatmentCategoryId) })
                    });
                } catch(_) {}
            }

            document.getElementById('reg-name').value = '';
            document.getElementById('reg-email').value = '';
            document.getElementById('reg-phone').value = '';
            document.getElementById('reg-address').value = '';
            document.getElementById('reg-dob').value = '';
            document.getElementById('reg-gender').value = '';
            document.getElementById('reg-emergency-name').value = '';
            document.getElementById('reg-emergency-phone').value = '';
            document.getElementById('reg-medical-history').value = '';
        } else {
            resultEl.innerHTML = '<span style="color:var(--danger);">' + (data.message || 'Registration failed') + '</span>';
        }
    } catch(_) {
        resultEl.innerHTML = '<span style="color:var(--danger);">Network error</span>';
    }
}

/* ════════════════ PATIENT ACCOUNTS ════════════════ */

let allPatientAccounts = [];

async function loadPatientAccounts() {
    const container = document.getElementById('patient-accounts-list');
    container.innerHTML = '<div class="loading"><div class="spinner"></div></div>';
    try {
        const res = await fetch(API_URL + 'users.php?action=getAllUsers&user_type=visitors');
        allPatientAccounts = await res.json();
        renderPatientAccounts();
    } catch(_) {
        container.innerHTML = '<div class="text-center" style="padding:40px;color:var(--danger);">Error loading patients</div>';
    }
}

function filterPatientAccounts() {
    renderPatientAccounts();
}

function renderPatientAccounts() {
    const container = document.getElementById('patient-accounts-list');
    const search = (document.getElementById('pa-search').value || '').toLowerCase();
    const statusFilter = document.getElementById('pa-status-filter').value;

    let filtered = allPatientAccounts.filter(p => {
        if (statusFilter === 'active' && !p.is_active) return false;
        if (statusFilter === 'inactive' && p.is_active) return false;
        if (search && !p.full_name.toLowerCase().includes(search) && !p.email.toLowerCase().includes(search) && !(p.phone || '').includes(search)) return false;
        return true;
    });

    if (!filtered.length) {
        container.innerHTML = '<div class="empty-state"><i class="fas fa-users"></i><h3>No patients found</h3><p>' + (search ? 'Try a different search term.' : 'Register a new patient to get started.') + '</p></div>';
        return;
    }

    container.innerHTML = filtered.map(p => `
        <div class="patient-account-card">
            <div class="pac-left">
                <div class="pac-avatar">${p.full_name.charAt(0).toUpperCase()}</div>
                <div>
                    <div class="pac-name">${p.full_name}</div>
                    <div class="pac-email">${p.email}</div>
                    <div class="pac-meta">${p.phone || '—'} &middot; Joined ${new Date(p.created_at).toLocaleDateString()}</div>
                </div>
            </div>
            <div class="pac-right">
                <span class="pac-status ${p.is_active ? 'active' : 'inactive'}">${p.is_active ? 'Active' : 'Inactive'}</span>
                <button class="btn btn-sm btn-outline" onclick="viewPatientAccount(${p.id})" title="View Details"><i class="fas fa-eye"></i></button>
                <button class="btn btn-sm btn-outline" onclick="openEditPatient(${p.id},'${p.full_name.replace(/'/g,"\\'")}','${p.email}','${p.phone || ''}')" title="Edit"><i class="fas fa-edit"></i></button>
            </div>
        </div>
    `).join('');
}

async function viewPatientAccount(id) {
    const modal = document.getElementById('patient-detail-modal');
    const nameEl = document.getElementById('pd-name');
    const body = document.getElementById('pd-body');
    modal.classList.add('active');
    body.innerHTML = '<div class="loading"><div class="spinner"></div></div>';
    nameEl.textContent = 'Loading...';

    try {
        const res = await fetch(API_URL + 'users.php?action=getPatientFullDetails&id=' + id);
        const p = await res.json();
        if (!p || !p.id) { body.innerHTML = '<div class="text-center" style="padding:40px;color:var(--danger);">Patient not found</div>'; return; }

        nameEl.textContent = p.full_name;

        // Profile section
        let html = `
            <div class="pd-section">
                <div class="pd-header">
                    <div class="pd-avatar-lg">${p.full_name.charAt(0).toUpperCase()}</div>
                    <div>
                        <h3 style="margin:0;">${p.full_name}</h3>
                        <p style="color:var(--text-light);margin:4px 0 0;">${p.email} ${p.phone ? '&middot; ' + p.phone : ''}</p>
                        <p style="color:var(--text-light);font-size:0.82rem;margin:2px 0 0;">Registered: ${new Date(p.created_at).toLocaleDateString()} &middot; Status: ${p.is_active ? 'Active' : 'Inactive'}</p>
                    </div>
                </div>
            </div>
            <div class="pd-stats-row">
                <div class="pd-stat"><span class="pd-stat-value">${p.total_appointments}</span>Total Appointments</div>
                <div class="pd-stat"><span class="pd-stat-value">${p.completed_appointments}</span>Completed</div>
                <div class="pd-stat"><span class="pd-stat-value">${p.active_treatments}</span>Active Treatments</div>
                <div class="pd-stat"><span class="pd-stat-value">${p.treatments ? p.treatments.length : 0}</span>Total Plans</div>
            </div>`;

        // Appointments section
        if (p.appointments && p.appointments.length) {
            html += `<div class="pd-section"><h4><i class="fas fa-calendar-alt"></i> Recent Appointments</h4>`;
            p.appointments.slice(0, 10).forEach(a => {
                html += `<div class="pd-appt-item">
                    <span>${new Date(a.appointment_date).toLocaleDateString()} ${a.time_slot ? a.time_slot.substring(0,5) : ''}</span>
                    <span class="pd-badge ${a.status}">${a.status}</span>
                    <span style="font-size:0.82rem;color:var(--text-light);">${a.prescription ? (a.prescription.substring(0,60) + '...') : 'No prescription'}</span>
                </div>`;
            });
            html += `</div>`;
        } else {
            html += `<div class="pd-section"><h4><i class="fas fa-calendar-alt"></i> Appointments</h4><p style="color:var(--text-light);">No appointments yet.</p></div>`;
        }

        // Treatments section
        if (p.treatments && p.treatments.length) {
            html += `<div class="pd-section"><h4><i class="fas fa-procedures"></i> Treatment Plans</h4>`;
            p.treatments.forEach(t => {
                const progress = t.total_steps > 0 ? (t.completed_steps / t.total_steps * 100) : 0;
                html += `<div class="pd-tx-item">
                    <div class="pd-tx-header">
                        <span><i class="fas ${t.icon || 'fa-stethoscope'}"></i> ${t.category_name}</span>
                        <span class="pd-badge ${t.status}">${t.status}</span>
                    </div>
                    <div class="pd-progress"><div class="pd-progress-fill" style="width:${progress}%"></div></div>
                    <div class="pd-tx-meta">${t.completed_steps}/${t.total_steps} steps &middot; ₹${parseFloat(t.received_amount).toFixed(2)}/₹${parseFloat(t.total_amount).toFixed(2)}</div>
                </div>`;
            });
            html += `</div>`;
        } else {
            html += `<div class="pd-section"><h4><i class="fas fa-procedures"></i> Treatment Plans</h4><p style="color:var(--text-light);">No treatment plans.</p></div>`;
        }

        body.innerHTML = html;
    } catch(_) {
        body.innerHTML = '<div class="text-center" style="padding:40px;color:var(--danger);">Error loading details</div>';
    }
}

function openEditPatient(id, name, email, phone) {
    document.getElementById('ep-id').value = id;
    document.getElementById('ep-name').value = name;
    document.getElementById('ep-email').value = email;
    document.getElementById('ep-phone').value = phone;
    document.getElementById('ep-password').value = '';
    document.getElementById('ep-password-group').classList.add('hidden');
    document.getElementById('edit-patient-modal').classList.add('active');
}

async function saveEditPatient() {
    const id = parseInt(document.getElementById('ep-id').value);
    const name = document.getElementById('ep-name').value.trim();
    const phone = document.getElementById('ep-phone').value.trim();
    const password = document.getElementById('ep-password').value;
    if (!id || !name) { showAlert('Name is required', 'error'); return; }
    try {
        const res = await fetch(API_URL + 'users.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, full_name: name, phone })
        });
        const data = await res.json();
        if (data.success) {
            if (password) {
                await fetch(API_URL + 'users.php', {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id, new_password: password })
                });
            }
            showAlert('Patient updated', 'success');
            closeModal('edit-patient-modal');
            loadPatientAccounts();
        } else {
            showAlert(data.message || 'Failed', 'error');
        }
    } catch(_) { showAlert('Network error', 'error'); }
}

/* ════════════════ CLINIC SETTINGS ════════════════ */

async function loadClinicSettings() {
    try {
        const res = await fetch(API_URL + 'settings.php');
        const settings = await res.json();
        const fields = ['clinic_name','clinic_email','clinic_phone','clinic_address','facebook','instagram','twitter','youtube','whatsapp_number','default_language'];
        fields.forEach(key => {
            const el = document.getElementById('set-' + key);
            if (el) el.value = settings[key] || '';
        });
        const notifyEl = document.getElementById('set-whatsapp_notify');
        if (notifyEl) notifyEl.checked = settings.whatsapp_notify === '1';
    } catch(_) {
        showAlert('Error loading settings', 'error');
    }
}

async function saveClinicSettings() {
    const fields = ['clinic_name','clinic_email','clinic_phone','clinic_address','facebook','instagram','twitter','youtube','whatsapp_number','default_language'];
    const data = {};
    fields.forEach(key => {
        const el = document.getElementById('set-' + key);
        if (el) data[key] = el.value.trim();
    });
    const notifyEl = document.getElementById('set-whatsapp_notify');
    data.whatsapp_notify = notifyEl && notifyEl.checked ? '1' : '0';
    try {
        const res = await fetch(API_URL + 'settings.php', {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify(data)
        });
        const result = await res.json();
        if (result.success) {
            showAlert('Settings saved successfully!', 'success');
        } else {
            showAlert(result.message || 'Failed to save', 'error');
        }
    } catch(_) {
        showAlert('Network error', 'error');
    }
}

/* ════════════════ SERVICE ITEM FUNCTIONS ════════════════ */

async function populateCategorySelect(selectedId) {
    const sel = document.getElementById('svc-category-id');
    if (!sel) return;
    try {
        const res = await fetch(API_URL + 'categories.php');
        const cats = await res.json();
        sel.innerHTML = cats.map(c =>
            `<option value="${c.id}" ${c.id == selectedId ? 'selected' : ''}>${escapeHtml(c.name)}</option>`
        ).join('');
        if (!cats.length) sel.innerHTML = '<option value="">-- No categories --</option>';
    } catch(_) {
        sel.innerHTML = '<option value="">Error loading</option>';
    }
}

// Layout picker
document.addEventListener('DOMContentLoaded', function() {
    document.addEventListener('click', function(e) {
        const opt = e.target.closest('.layout-option');
        if (opt && document.getElementById('svc-layout-picker')?.contains(opt)) {
            document.querySelectorAll('#svc-layout-picker .layout-option').forEach(o => o.classList.remove('selected'));
            opt.classList.add('selected');
            document.getElementById('svc-layout').value = opt.dataset.layout;
        }
    });
});

function previewServiceImage(inputId, previewId, imgId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    const img = document.getElementById(imgId);
    if (!input || !preview || !img) return;
    input.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(this.files[0]);
        } else {
            preview.style.display = 'none';
        }
    });
}

// Init image previews on modal open
function initServiceItemPreviews() {
    previewServiceImage('svc-image', 'svc-image-preview', 'svc-image-preview-img');
    previewServiceImage('svc-image2', 'svc-image2-preview', 'svc-image2-preview-img');
    previewServiceImage('svc-image3', 'svc-image3-preview', 'svc-image3-preview-img');
}
document.addEventListener('DOMContentLoaded', initServiceItemPreviews);

function openServiceItemModal(item, categoryId) {
    document.getElementById('svc-id').value = item ? item.id : '';
    document.getElementById('svc-title').value = item ? item.title : '';
    document.getElementById('svc-content').value = item ? (item.content || '') : '';
    document.getElementById('svc-sort').value = item ? (item.sort_order || 0) : 0;
    // Layout
    const layout = item ? (item.layout || 'vertical') : 'vertical';
    document.getElementById('svc-layout').value = layout;
    document.querySelectorAll('#svc-layout-picker .layout-option').forEach(o => {
        o.classList.toggle('selected', o.dataset.layout === layout);
    });
    // Images
    ['image','image2','image3'].forEach((f, i) => {
        const input = document.getElementById('svc-' + f);
        if (input) input.value = '';
        const previewId = 'svc-' + f + '-preview';
        const preview = document.getElementById(previewId);
        const imgId = 'svc-' + f + '-preview-img';
        const img = document.getElementById(imgId);
        if (preview && img) {
            if (item && item[f]) {
                img.src = item[f];
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        }
    });
    document.getElementById('svc-modal-title').textContent = item ? 'Edit Service' : 'Add Service';
    populateCategorySelect(item ? item.category_id : (categoryId || null));
    openModal('service-item-modal');
}

function editServiceItem(id) {
    fetch(API_URL + 'services.php')
        .then(r => r.json())
        .then(items => {
            const item = items.find(i => i.id == id);
            if (item) openServiceItemModal(item, null);
        })
        .catch(() => showAlert('Failed to load service details', 'error'));
}

async function saveServiceItem() {
    const id = document.getElementById('svc-id').value;
    const category_id = document.getElementById('svc-category-id').value;
    const title = document.getElementById('svc-title').value.trim();
    const content = document.getElementById('svc-content').value.trim();
    const sort_order = document.getElementById('svc-sort').value;
    const layout = document.getElementById('svc-layout').value;

    if (!category_id || !title) {
        showAlert('Category and title are required', 'error');
        return;
    }

    try {
        const formData = new FormData();
        if (id) formData.append('id', id);
        formData.append('category_id', category_id);
        formData.append('title', title);
        formData.append('content', content);
        formData.append('sort_order', sort_order);
        formData.append('layout', layout);
        ['image','image2','image3'].forEach(f => {
            const input = document.getElementById('svc-' + f);
            if (input && input.files.length > 0) formData.append(f, input.files[0]);
        });
        const res = await fetch(API_URL + 'services.php', { method: 'POST', body: formData });
        const result = await res.json();
        if (!result.success) throw new Error(result.message || 'Save failed');
        closeModal('service-item-modal');
        loadCategories();
        showAlert('Service saved!', 'success');
    } catch (e) {
        showAlert(e.message || 'Error saving service', 'error');
    }
}

async function deleteServiceItem(id) {
    if (!confirm('Delete this service item?')) return;
    try {
        const res = await fetch(API_URL + 'services.php', {
            method: 'DELETE',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ id })
        });
        const result = await res.json();
        if (!result.success) throw new Error(result.message || 'Delete failed');
        loadCategories();
        showAlert('Service deleted', 'success');
    } catch (e) {
        showAlert(e.message || 'Error deleting service', 'error');
    }
}

function escapeHtml(str) {
    if (!str) return '';
    const d = document.createElement('div');
    d.textContent = str;
    return d.innerHTML;
}