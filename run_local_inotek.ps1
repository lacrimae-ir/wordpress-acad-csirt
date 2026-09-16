
# Script to cleanly launch Laragon MySQL and Apache in background
$env:PHP_INI_SCAN_DIR = ""
$laragonPhp = "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64"
$laragonMysql = "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin"
$env:PATH = "$laragonPhp;$laragonMysql;" + [System.Environment]::GetEnvironmentVariable("PATH", "Machine")

# 1. Check/Start MySQL
$mysqlRunning = Get-Process mysqld -ErrorAction SilentlyContinue
if (-not $mysqlRunning) {
    Write-Host "Starting MySQL..."
    Start-Process -FilePath "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqld.exe" -ArgumentList '--defaults-file="C:\laragon\bin\mysql\mysql-8.4.3-winx64\my.ini" --standalone' -WindowStyle Hidden
    Start-Sleep -Seconds 2
} else {
    Write-Host "MySQL already running."
}

# 2. Check/Start Apache
$apacheRunning = Get-Process httpd -ErrorAction SilentlyContinue
if (-not $apacheRunning) {
    Write-Host "Starting Apache..."
    Start-Process -FilePath "C:\laragon\bin\apache\httpd-2.4.66-260223-Win64-VS18\bin\httpd.exe" -WindowStyle Hidden
    Start-Sleep -Seconds 2
} else {
    Write-Host "Apache already running."
}

# 3. Verify
Get-Process httpd, mysqld -ErrorAction SilentlyContinue | Select-Object Id, ProcessName
