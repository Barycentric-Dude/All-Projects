# Run as Administrator to create IIS site on port 6788
$siteName = "AppointmentBooking"
$port = 6788
$physicalPath = "C:\MIDCSCAPE"

# Check if site already exists, remove if so
$existing = Get-Website -Name $siteName -ErrorAction SilentlyContinue
if ($existing) {
    Write-Host "Removing existing site..."
    Remove-Website -Name $siteName
}

# Create new site
Write-Host "Creating IIS site '$siteName' on port $port..."
New-Website -Name $siteName -Port $port -PhysicalPath $physicalPath -ApplicationPool "DefaultAppPool"

# Configure router script
$webConfig = @"
<?xml version="1.0" encoding="UTF-8"?>
<configuration>
    <system.webServer>
        <rewrite>
            <rules>
                <rule name="All Requests" stopProcessing="true">
                    <match url="^(?!api/).*$" />
                    <conditions>
                        <add input="{REQUEST_FILENAME}" matchType="IsFile" negate="true" />
                        <add input="{REQUEST_FILENAME}" matchType="IsDirectory" negate="true" />
                    </conditions>
                    <action type="Rewrite" url="router.php" />
                </rule>
            </rules>
        </rewrite>
        <defaultDocument>
            <files>
                <clear />
                <add value="router.php" />
            </files>
        </defaultDocument>
    </system.webServer>
</configuration>
"@

Set-Content -Path "$physicalPath\web.config" -Value $webConfig

Write-Host ""
Write-Host "IIS site created successfully!" -ForegroundColor Green
Write-Host "Access at: http://localhost:$port" -ForegroundColor Cyan