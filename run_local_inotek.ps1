
# Script to cleanly launch Laragon MySQL and Apache in background
$env:PHP_INI_SCAN_DIR = ""
$laragonPhp = "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64"
$laragonMysql = "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin"
$env:PATH = "$laragonPhp;$laragonMysql;" + [System.Environment]::GetEnvironmentVariable("PATH", "Machine")

# 1. Check/Start MySQL
$mysqlRunning = Get-Process mysqld -ErrorAction SilentlyContinue
if (-not $mysqlRunning) {
    Write-Host "[1/3] Menjalankan MySQL 8.4 Server..." -ForegroundColor Cyan
    Invoke-CimMethod -ClassName Win32_Process -MethodName Create -Arguments @{ CommandLine = 'cmd.exe /c "c:\Users\bunga\Downloads\themeforest-93W52bdh-inotek-it-solution-wordpress-theme\inotek-it-solution-wordpress-theme\run_mysql.cmd"' } | Out-Null
    Start-Sleep -Seconds 2
} else {
    Write-Host "[1/3] MySQL sudah aktif di port 3306." -ForegroundColor Green
}

# 2. Check/Start Apache
$apacheRunning = Get-Process httpd -ErrorAction SilentlyContinue
if (-not $apacheRunning) {
    Write-Host "[2/3] Menjalankan Apache Web Server..." -ForegroundColor Cyan
    Invoke-CimMethod -ClassName Win32_Process -MethodName Create -Arguments @{ CommandLine = 'cmd.exe /c "c:\Users\bunga\Downloads\themeforest-93W52bdh-inotek-it-solution-wordpress-theme\inotek-it-solution-wordpress-theme\run_apache.cmd"' } | Out-Null
    Start-Sleep -Seconds 2
} else {
    Write-Host "[2/3] Apache sudah aktif di port 80." -ForegroundColor Green
}

# 3. Verify & Status
Write-Host "`n[3/3] Memverifikasi server..." -ForegroundColor Cyan
try {
    $res = Invoke-WebRequest -Uri "http://localhost/inotek/" -UseBasicParsing -TimeoutSec 5
    if ($res.StatusCode -eq 200) {
        Write-Host "Server web Inotek aktif & siap diakses (HTTP 200 OK)!" -ForegroundColor Green
    }
} catch {
    Write-Host "Sedang memuat server, silakan refresh browser beberapa detik lagi." -ForegroundColor Yellow
}

Write-Host "`n========================================================" -ForegroundColor Yellow
Write-Host "  Inotek ACAD-CSIRT WordPress Aktif:" -ForegroundColor Yellow
Write-Host "  - Frontend: http://localhost/inotek/" -ForegroundColor White
Write-Host "  - Admin URL: http://localhost/inotek/wp-admin/" -ForegroundColor White
Write-Host "  - Username:  admin" -ForegroundColor White
Write-Host "  - Password:  InotekAdmin2026!" -ForegroundColor White
Write-Host "========================================================`n" -ForegroundColor Yellow

# 4. Open in default browser
Start-Process "http://localhost/inotek/"

