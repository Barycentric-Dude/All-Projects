Import-Module WebAdministration

$siteName = "PayCorpPayroll"
$port = 8081

# Remove existing bindings
Remove-WebBinding -Name $siteName -Port 8080 -Protocol http -ErrorAction SilentlyContinue

# Add new binding
New-WebBinding -Name $siteName -Port $port -Protocol http -Force

Write-Host "Updated site $siteName to port $port"
Write-Host "Site URL: http://localhost:$port"
