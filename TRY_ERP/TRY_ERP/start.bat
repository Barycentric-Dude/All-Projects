@echo off
title TRY ERP Server
echo ============================================
echo  TRY ERP - Accounting System
echo ============================================
echo.
echo Starting IIS Express on http://localhost:9876
echo Press Ctrl+C to stop the server
echo.

"C:\Program Files\IIS Express\iisexpress.exe" /site:TRYERP

if %ERRORLEVEL% NEQ 0 (
    echo.
    echo [ERROR] Failed to start IIS Express.
    echo Make sure:
    echo   - IIS Express is installed at C:\Program Files\IIS Express
    echo   - PHP 8+ is installed at C:\php
    echo   - MySQL 8+ is running
    echo.
    pause
)
