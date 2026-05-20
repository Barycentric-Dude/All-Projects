@echo off
title EduSphere ERP Server
echo ============================================
echo    EduSphere ERP - Starting Server
echo ============================================
echo.

start http://localhost:5679/

php -S localhost:5679 -t "%~dp0" "%~dp0router.php"

echo.
echo ============================================
echo   Server started at http://localhost:5679
echo   Press Ctrl+C to stop the server
echo ============================================
pause
