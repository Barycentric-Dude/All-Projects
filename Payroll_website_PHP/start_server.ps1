$ErrorActionPreference = "Stop"

$projectDir = Split-Path -Parent $MyInvocation.MyCommand.Path
$phpExe = "c:\php\php.exe"
$phpIni = "c:\php\php.ini"

Write-Host "Starting PayCorp Payroll Management System (PHP)..." -ForegroundColor Cyan

# Check PHP
if (-not (Test-Path $phpExe)) {
    Write-Host "PHP not found at $phpExe" -ForegroundColor Red
    exit 1
}

Write-Host "PHP Version: $(& $phpExe -v | Select-Object -First 1)" -ForegroundColor Green

# Start PHP built-in development server on port 8080
$port = 8080
$docRoot = Join-Path $projectDir "backend\php-api"

Write-Host "Starting PHP development server on port $port..." -ForegroundColor Yellow

$process = Start-Process -FilePath $phpExe -ArgumentList "-S 0.0.0.0:$port -t `"$docRoot`"" -NoNewWindow -PassThru

Start-Sleep -Seconds 2

Write-Host "Server is running!" -ForegroundColor Green
Write-Host "Access at: http://localhost:$port" -ForegroundColor Yellow
Write-Host "API at: http://localhost:$port/api" -ForegroundColor Yellow
Write-Host ""
Write-Host "Press any key to stop the server..."
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")

$process | Stop-Process -Force
Write-Host "Server stopped." -ForegroundColor Red
