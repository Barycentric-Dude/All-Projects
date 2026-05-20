@echo off
echo ============================================
echo IIS Site Setup for Appointment Booking System
echo ============================================
echo.

REM Check if running as Administrator
net session >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: This script must be run as Administrator
    echo Right-click on this file and select "Run as administrator"
    pause
    exit /b 1
)

set SITE_NAME=AppointmentBooking
set PORT=6788
set PATH=C:\MIDCSCAPE

echo Creating IIS site: %SITE_NAME% on port %PORT%
echo.

REM Use appcmd to create the site
echo Step 1: Removing existing site if any...
%SystemRoot%\System32\inetsrv\appcmd delete site %SITE_NAME% 2>nul

echo Step 2: Creating application pool...
%SystemRoot%\System32\inetsrv\appcmd add apppool /name:%SITE_NAME%Pool /managedRuntimeVersion:v8.0 /managedPipelineMode:Integrated 2>nul

echo Step 3: Creating website...
%SystemRoot%\System32\inetsrv\appcmd add site /name:%SITE_NAME% /id:10 /physicalPath:%PATH% /bindings:http/*:%PORT%: 2>nul

echo Step 4: Setting application pool...
%SystemRoot%\System32\inetsrv\appcmd set app "%SITE_NAME%/" /applicationPool:%SITE_NAME%Pool 2>nul

echo.
echo ============================================
echo Site created successfully!
echo Access: http://localhost:%PORT%
echo ============================================
pause