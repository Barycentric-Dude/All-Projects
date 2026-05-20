@echo off
title PayCorp Payroll Server (PHP)

echo Starting PayCorp Payroll Management System (PHP)...
echo.

REM Set PHP path
set PHP_EXE=c:\php\php.exe

REM Start PHP development server
echo Starting PHP development server on port 8080...
echo Access at: http://localhost:8080
echo.

cd /d "%~dp0backend\php-api"
"%PHP_EXE%" -S 0.0.0.0:8080

pause
