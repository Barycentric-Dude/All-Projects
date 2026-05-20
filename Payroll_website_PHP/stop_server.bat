@echo off
echo Stopping PayCorp Payroll Server...
taskkill /F /IM python.exe /FI "WINDOWTITLE ne*" 2>nul
echo Server stopped.
pause
