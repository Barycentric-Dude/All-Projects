param(
    [string]$SiteName = "AppointmentBooking",
    [int]$Port = 6788,
    [string]$Path = "C:\MIDCSCAPE"
)

Write-Host "Setting up IIS Site for Appointment Booking System..." -ForegroundColor Cyan

Add-Type -AssemblyName System.Web

try {
    $sm = [Microsoft.Web.Administration.ServerManager]::OpenRemote("localhost")
    
    # Check if site exists
    $existingSite = $sm.Sites | Where-Object { $_.Name -eq $SiteName }
    if ($existingSite) {
        Write-Host "Removing existing site: $SiteName" -ForegroundColor Yellow
        $sm.Sites.Remove($existingSite)
    }
    
    # Create application pool
    $appPoolName = $SiteName + "Pool"
    $appPool = $sm.ApplicationPools | Where-Object { $_.Name -eq $appPoolName }
    if (-not $appPool) {
        $appPool = $sm.ApplicationPools.Add($appPoolName)
        Write-Host "Created Application Pool: $appPoolName" -ForegroundColor Green
    }
    
    $appPool.ManagedRuntimeVersion = "v8.0"
    $appPool.ManagedPipelineMode = "Integrated"
    $appPool.AutoStart = $true
    $appPool.StartMode = "AlwaysRunning"
    
    # Create the site
    $bindingInfo = "*:$Port`:"
    $site = $sm.Sites.Add($SiteName, "http", $bindingInfo, $Path)
    $site.ApplicationDefaults.ApplicationPoolName = $appPoolName
    
    # Commit changes
    $sm.CommitChanges()
    
    Write-Host ""
    Write-Host "SUCCESS! Site created: $SiteName" -ForegroundColor Green
    Write-Host "URL: http://localhost:$Port" -ForegroundColor Cyan
    Write-Host "Physical Path: $Path" -ForegroundColor Gray
    
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
    Write-Host ""
    Write-Host "Alternative method - using netsh to check port availability..." -ForegroundColor Yellow
    
    # Check if port is available
    $listener = New-Object System.Net.Sockets.TcpListener([System.Net.IPAddress]::Any, $Port)
    try {
        $listener.Start()
        $listener.Stop()
        Write-Host "Port $Port is available" -ForegroundColor Green
    } catch {
        Write-Host "Port $Port may be in use" -ForegroundColor Red
    }
}