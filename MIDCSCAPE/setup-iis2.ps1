# Create IIS site using .NET (run as Administrator)
Add-Type -AssemblyName System.Web

$siteName = "AppointmentBooking"
$port = 6788
$physicalPath = "C:\MIDCSCAPE"

$serverManager = New-Object Microsoft.Web.Administration.ServerManager

# Check if site exists
$existingSite = $serverManager.Sites | Where-Object { $_.Name -eq $siteName }
if ($existingSite) {
    Write-Host "Removing existing site..."
    $serverManager.Sites.Remove($existingSite)
}

# Create application pool
$appPoolName = "AppointmentAppPool"
$appPool = $serverManager.ApplicationPools | Where-Object { $_.Name -eq $appPoolName }
if (-not $appPool) {
    $appPool = $serverManager.ApplicationPools.Add($appPoolName)
}
$appPool.ManagedRuntimeVersion = "v8.0"
$appPool.ManagedPipelineMode = "Integrated"

# Create site
$site = $serverManager.Sites.Add($siteName, "http", "*:$port", $physicalPath)
$site.ApplicationDefaults.ApplicationPoolName = $appPoolName

$serverManager.CommitChanges()

Write-Host "IIS site created successfully!" -ForegroundColor Green
Write-Host "Access at: http://localhost:$port" -ForegroundColor Cyan