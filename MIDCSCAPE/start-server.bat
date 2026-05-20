@echo off
cd /d C:\MIDCSCAPE
start /B php -S 0.0.0.0:6788 router.php > nul 2>&1
timeout /t 2 /nobreak > nul
echo Server started on port 6788
pause