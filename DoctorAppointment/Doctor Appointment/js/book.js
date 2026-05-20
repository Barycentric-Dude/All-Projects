const API_URL = 'api/';
let selectedSlot = null;
let userData = null;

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
            closeModal();
            successEl.textContent = 'Appointment booked successfully!';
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
        showError('Network error. Please try again.');
    }
}

async function loadMyAppointments() {
    try {
        const response = await fetch(API_URL + 'appointments.php?action=getAllAppointments');
        const appointments = await response.json();
        
        const tbody = document.getElementById('my-appointments');
        
        if(appointments.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3" class="text-center">No appointments yet</td></tr>';
            return;
        }
        
        const userAppointments = appointments.filter(a => a.visitor_id === userData.id);
        
        if(userAppointments.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3" class="text-center">No appointments yet</td></tr>';
            return;
        }
        
        tbody.innerHTML = userAppointments.map(apt => `
            <tr>
                <td>${formatDate(apt.appointment_date)}</td>
                <td>${formatTime(apt.time_slot)}</td>
                <td><span class="status-badge ${apt.status}">${apt.status}</span></td>
            </tr>
        `).join('');
    } catch(error) {
        console.error('Error loading appointments:', error);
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

function closeModal() {
    document.getElementById('confirm-modal').classList.remove('active');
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
        closeModal();
    }
});

document.addEventListener('keydown', function(e) {
    if(e.key === 'Enter' && selectedSlot && document.getElementById('confirm-modal').classList.contains('active')) {
        confirmBooking();
    }
});

function logout() {
    localStorage.removeItem('user');
    window.location.href = 'index.html';
}

document.getElementById('booking-date').addEventListener('change', function() {
    const date = new Date(this.value);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    if(date < today) {
        showError('Cannot book appointments for past dates');
        this.value = today.toISOString().split('T')[0];
    }
    
    selectedSlot = null;
    document.getElementById('book-now-btn').disabled = true;
    document.getElementById('selected-slot-info').textContent = 'Select a time slot above to book';
    loadSlots();
});