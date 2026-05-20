@echo off
echo Starting Doctor Appointment Server on http://localhost:5963
echo Press Ctrl+C to stop.
php -S 0.0.0.0:5963 -t C:\DoctorAppointment
pause
