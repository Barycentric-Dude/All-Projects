Import-Module WebAdministration

$siteName = "PayCorpPayroll"
$sitePath = "C:\Payroll_website"
$port = 8080

# Check if site already exists
$existing = Get-Item "IIS:\Sites\$siteName" -ErrorAction SilentlyContinue
if ($existing) {
    Remove-Website -Name $siteName
    Write-Host "Removed existing site"
}

# Create the site
New-Website -Name $siteName -PhysicalPath $sitePath -Port $port -Force
Write-Host "Created site: $siteName on port $port"

# Set application pool
Set-ItemProperty "IIS:\Sites\$siteName" -Name "applicationPool" -Value "DefaultAppPool"

# Enable directory browsing (not needed, just for debugging)
# Set-WebConfigurationProperty -Filter "system.webServer/directoryBrowse" -PSPath "IIS:\Sites\$siteName" -Name "enabled" -Value "false"

Write-Host "Site URL: http://localhost:$port"
Write-Host "Setup complete!"
