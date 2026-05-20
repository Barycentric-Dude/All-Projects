@echo off
echo Starting Dr. Appointment System on http://localhost:5959
cd /d C:\DoctorAppointment
start /B php -S localhost:5959 -t .
echo Server started! Open http://localhost:5959 in your browser
pause