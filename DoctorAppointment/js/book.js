const API_URL = 'api/';
let selectedSlot = null;
let userData = null;
let allMyAppointments = [];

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
    document.getElementById('user-name').textContent = userData.full_name;
    
    const today = new Date();
    const minDate = today.toISOString().split('T')[0];
    document.getElementById('booking-date').min = minDate;
    document.getElementById('booking-date').value = minDate;
    
    loadSlots();
    loadMyAppointments();
    loadPatientTreatments();
});

async function loadSlots() {
    const date = document.getElementById('booking-date').value;
    const container = document.getElementById('slots-container');
    container.innerHTML = '<div class="loading"><div class="spinner"></div></div>';
    
    try {
        const response = await fetch(API_URL + 'appointments.php?action=getSlots&date=' + date);
        const bookedSlots = await response.json();
        
        container.innerHTML = '';
        
        timeSlots.forEach(time => {
            const slot = bookedSlots.find(s => s.time === time);
            const slotEl = document.createElement('div');
            slotEl.className = 'time-slot';
            slotEl.dataset.time = time;
            
            if(slot) {
                if(slot.booking_type === 'visitor') {
                    slotEl.classList.add('booked-visitor');
                    slotEl.textContent = formatTime(time) + ' (Booked)';
                } else if(slot.booking_type === 'auto') {
                    slotEl.classList.add('auto-booked');
                    slotEl.textContent = formatTime(time) + ' (Next Session)';
                } else {
                    slotEl.classList.add('unavailable');
                    slotEl.textContent = formatTime(time);
                }
            } else {
                slotEl.classList.add('available');
                slotEl.textContent = formatTime(time);
                slotEl.onclick = () => selectSlot(time, slotEl);
            }
            
            container.appendChild(slotEl);
        });
    } catch(error) {
        container.innerHTML = '<p class="text-center">Error loading slots. Please try again.</p>';
    }
}

function selectSlot(time, element) {
    if(selectedSlot) {
        const prev = document.querySelector('.time-slot.selected');
        if (prev) prev.classList.remove('selected');
    }
    element.classList.add('selected');
    selectedSlot = time;
    
    document.getElementById('book-now-btn').disabled = false;
    document.getElementById('selected-slot-info').textContent =
        'Selected: ' + formatDate(document.getElementById('booking-date').value) + ' at ' + formatTime(time);
}

function formatTime(time) {
    const [hours, minutes] = time.split(':');
    const hour = parseInt(hours);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const displayHour = hour % 12 || 12;
    return `${displayHour}:${minutes} ${ampm}`;
}

async function confirmBooking() {
    if(!selectedSlot) {
        showError('Please select a time slot');
        return;
    }
    
    const date = document.getElementById('booking-date').value;
    const errorEl = document.getElementById('booking-error');
    const successEl = document.getElementById('booking-success');
    
    try {
        const response = await fetch(API_URL + 'appointments.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                date: date,
                time_slot: selectedSlot,
                booking_type: 'visitor'
            })
        });
        
        const data = await response.json();
        
        if(response.ok && data.success) {
            closeModal('confirm-modal');
            successEl.textContent = __('success_booking');
            successEl.classList.remove('hidden');
            errorEl.classList.add('hidden');
            
            setTimeout(() => successEl.classList.add('hidden'), 5000);
            
            loadSlots();
            loadMyAppointments();
            selectedSlot = null;
        } else {
            showError(data.message || 'Failed to book appointment');
        }
    } catch(error) {
        showError(__('error_network'));
    }
}

async function loadMyAppointments() {
    try {
        const response = await fetch(API_URL + 'appointments.php?action=getPatientAppointments');
        const appointments = await response.json();
        
        allMyAppointments = appointments;
        renderMyAppointments('all');
    } catch(error) {
        console.error('Error loading appointments:', error);
    }
}

function filterMyAppts(filter, btn) {
    document.querySelectorAll('#appt-tabs .filter-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    renderMyAppointments(filter);
}

function renderMyAppointments(filter) {
    const tbody = document.getElementById('my-appointments');
    
    let filtered = allMyAppointments;
    if (filter !== 'all') {
        filtered = allMyAppointments.filter(a => a.status === filter);
    }
    
    if (filtered.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">' + __('booking_no_appts') + '</td></tr>';
        return;
    }
    
    tbody.innerHTML = filtered.map(apt => {
        const hasPrescription = apt.prescription && apt.prescription.trim().length > 0;
        const hasNotes = apt.notes && apt.notes.trim().length > 0;
        const hasDetails = hasPrescription || hasNotes || (apt.psychological_analysis && apt.psychological_analysis.trim().length > 0);
        
        const nextVisit = apt.next_appointment_date
            ? formatDate(apt.next_appointment_date) + ' ' + formatTime(apt.next_time_slot)
            : '—';
        
        return `
            <tr>
                <td>${formatDate(apt.appointment_date)}</td>
                <td>${formatTime(apt.time_slot)}</td>
                <td><span class="status-badge ${apt.status}">${apt.status}</span></td>
                <td>${hasPrescription ? '<span style="color:var(--success);"><i class="fas fa-check-circle"></i> Available</span>' : '<span style="color:var(--text-light);">—</span>'}</td>
                <td style="font-size:0.85rem;">${nextVisit}</td>
                <td>
                    <button class="btn btn-sm btn-outline" onclick="viewAppointmentDetail(${apt.id})" title="View Details">
                        <i class="fas fa-eye"></i>
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}

async function viewAppointmentDetail(id) {
    try {
        const res = await fetch(API_URL + 'appointments.php?action=getAppointmentDetails&id=' + id);
        const apt = await res.json();
        
        if (!apt || !apt.id) {
            showError('Could not load appointment details');
            return;
        }
        
        const body = document.getElementById('appt-detail-body');
        
        const prescription = apt.prescription && apt.prescription.trim()
            ? `<div class="detail-section"><h4><i class="fas fa-prescription"></i> Prescription</h4><div class="detail-content">${apt.prescription.replace(/\n/g, '<br>')}</div></div>`
            : '';
        
        const notes = apt.notes && apt.notes.trim()
            ? `<div class="detail-section"><h4><i class="fas fa-notes-medical"></i> Session Notes</h4><div class="detail-content">${apt.notes.replace(/\n/g, '<br>')}</div></div>`
            : '';
        
        const analysis = apt.psychological_analysis && apt.psychological_analysis.trim()
            ? `<div class="detail-section"><h4><i class="fas fa-brain"></i> Analysis & Insights</h4><div class="detail-content">${apt.psychological_analysis.replace(/\n/g, '<br>')}</div></div>`
            : '';
        
        const nextVisit = apt.next_appointment_date
            ? `<div class="detail-section"><h4><i class="fas fa-calendar"></i> Next Follow-up</h4><div class="detail-content">${formatDate(apt.next_appointment_date)} at ${formatTime(apt.next_time_slot)}</div></div>`
            : '';
        
        const noDetails = !prescription && !notes && !analysis && !nextVisit
            ? '<div class="text-center" style="padding:40px;color:var(--text-light);"><i class="fas fa-info-circle" style="font-size:2rem;display:block;margin-bottom:12px;"></i>No details recorded yet. Check back after your appointment.</div>'
            : '';
        
        body.innerHTML = `
            <div class="detail-header">
                <div><strong>Date:</strong> ${formatDate(apt.appointment_date)}</div>
                <div><strong>Time:</strong> ${formatTime(apt.time_slot)}</div>
                <div><strong>Status:</strong> <span class="status-badge ${apt.status}">${apt.status}</span></div>
            </div>
            ${noDetails}
            ${prescription}
            ${notes}
            ${analysis}
            ${nextVisit}
        `;
        
        document.getElementById('appt-detail-modal').classList.add('active');
    } catch(_) {
        showError('Error loading details');
    }
}

function formatDate(date) {
    const d = new Date(date);
    return d.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' });
}

function showError(message) {
    const errorEl = document.getElementById('booking-error');
    errorEl.textContent = message;
    errorEl.classList.remove('hidden');
    setTimeout(() => errorEl.classList.add('hidden'), 5000);
}

function closeModal(id) {
    if (id) {
        document.getElementById(id).classList.remove('active');
    } else {
        document.getElementById('confirm-modal').classList.remove('active');
    }
}

function openConfirmModal() {
    if(!selectedSlot) {
        showError('Please select a time slot');
        return;
    }
    
    const date = document.getElementById('booking-date').value;
    document.getElementById('confirm-date').textContent = formatDate(date);
    document.getElementById('confirm-time').textContent = formatTime(selectedSlot);
    document.getElementById('confirm-modal').classList.add('active');
}

document.getElementById('confirm-modal').addEventListener('click', function(e) {
    if(e.target === this) {
        closeModal('confirm-modal');
    }
});

document.getElementById('appt-detail-modal').addEventListener('click', function(e) {
    if(e.target === this) {
        closeModal('appt-detail-modal');
    }
});

document.addEventListener('keydown', function(e) {
    if(e.key === 'Enter' && selectedSlot && document.getElementById('confirm-modal').classList.contains('active')) {
        confirmBooking();
    }
});

/* ════════════════ PATIENT TREATMENTS ════════════════ */

async function loadPatientTreatments() {
    const container = document.getElementById('patient-treatments');
    if (!container) return;
    try {
        const res = await fetch(API_URL + 'patient_treatments.php?action=getPatientTreatments');
        const treatments = await res.json();
        if (!treatments.length) {
            container.innerHTML = '<div class="text-center" style="padding:20px;color:var(--text-light);"><i class="fas fa-clinic-medical" style="font-size:2rem;display:block;margin-bottom:8px;"></i>No treatment plan assigned yet. Your doctor will assign one after diagnosis.</div>';
            return;
        }
        container.innerHTML = treatments.map(t => `
            <div class="patient-treatment-card">
                <div class="pt-header">
                    <div class="pt-icon"><i class="fas ${t.icon || 'fa-stethoscope'}"></i></div>
                    <div>
                        <div class="pt-category">${t.category_name}</div>
                        <div class="pt-progress-text">${t.completed_steps}/${t.total_steps} steps completed</div>
                    </div>
                    <div class="pt-status ${t.status}">${t.status}</div>
                </div>
                <div class="pt-progress-bar">
                    <div class="pt-progress-fill" style="width:${t.total_steps > 0 ? (t.completed_steps / t.total_steps * 100) : 0}%"></div>
                </div>
                <div class="pt-steps" id="pt-steps-${t.id}">
                    <button class="btn btn-sm btn-outline" onclick="togglePatientSteps(${t.id}, this)" style="margin-top:8px;"><i class="fas fa-list"></i> View Steps</button>
                </div>
            </div>
        `).join('');
    } catch(_) {
        if (container) container.innerHTML = '<div class="text-center" style="padding:20px;color:var(--danger);">Could not load treatment plan.</div>';
    }
}

async function togglePatientSteps(treatmentId, btn) {
    const container = document.getElementById('pt-steps-' + treatmentId);
    const stepsDiv = container.querySelector('.pt-steps-list');
    if (stepsDiv) {
        stepsDiv.remove();
        btn.innerHTML = '<i class="fas fa-list"></i> View Steps';
        return;
    }
    btn.innerHTML = '<i class="fas fa-list"></i> Loading...';
    try {
        const res = await fetch(API_URL + 'patient_treatments.php?action=getSteps&treatment_id=' + treatmentId);
        const steps = await res.json();
        if (!steps.length) {
            const div = document.createElement('div');
            div.className = 'pt-steps-list';
            div.innerHTML = '<div style="padding:12px;color:var(--text-light);text-align:center;">No steps defined</div>';
            container.appendChild(div);
        } else {
            const div = document.createElement('div');
            div.className = 'pt-steps-list';
            div.innerHTML = steps.map(s => `
                <div class="pt-step-item ${s.status}">
                    <div class="pt-step-number">${s.step_number}</div>
                    <div class="pt-step-info">
                        <div class="pt-step-name">${s.step_name}</div>
                        <div class="pt-step-desc">${s.description || ''}</div>
                    </div>
                    <span class="pt-step-status ${s.status}">${s.status}</span>
                </div>
            `).join('');
            container.appendChild(div);
        }
        btn.innerHTML = '<i class="fas fa-list"></i> View Steps';
    } catch(_) {
        btn.innerHTML = '<i class="fas fa-list"></i> View Steps';
    }
}

function logout() {
    localStorage.removeItem('user');
    window.location.href = 'index.html';
}

document.getElementById('booking-date').addEventListener('change', function() {
    const date = new Date(this.value);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    if(date < today) {
        showError(__('booking_error_past'));
        this.value = today.toISOString().split('T')[0];
    }
    
    selectedSlot = null;
    document.getElementById('book-now-btn').disabled = true;
    document.getElementById('selected-slot-info').textContent = __('booking_select_slot');
    loadSlots();
});
