<div class="container">
    <h1 class="mb-4">My Appointments</h1>
    
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Book New Appointment</h5>
                </div>
                <div class="card-body">
                    <form id="booking-form">
                        <div class="mb-3">
                            <label class="form-label">Select Date</label>
                            <input type="text" class="form-control" id="booking-date" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select Time Slot</label>
                            <select class="form-select" id="booking-time" required>
                                <option value="">Select a date first</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Book Appointment</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">My Booked Appointments</h5>
                </div>
                <div class="card-body">
                    <div id="my-appointments-list">
                        <p class="text-muted">Loading...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>