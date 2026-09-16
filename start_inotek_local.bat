@echo off
title Inotek WordPress - Start Local Server
echo ========================================================
echo   Memulai Inotek WordPress Local Environment (Laragon)
echo ========================================================
echo.

REM Hindari konflik environment variable dari Scoop/eksternal
set PHP_INI_SCAN_DIR=
set PATH=C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64;C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin;%PATH%

REM Cek apakah MySQL sudah berjalan
netstat -ano | findstr :3306 >nul
if %ERRORLEVEL% NEQ 0 (
    echo [1/3] Menjalankan MySQL 8.4 Server...
    start "" /B "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqld.exe" --defaults-file="C:\laragon\bin\mysql\mysql-8.4.3-winx64\my.ini" --standalone
    timeout /t 2 /nobreak >nul
) else (
    echo [1/3] MySQL sudah aktif di port 3306.
)

REM Cek apakah Apache sudah berjalan
netstat -ano | findstr :80 >nul
if %ERRORLEVEL% NEQ 0 (
    echo [2/3] Menjalankan Apache Web Server...
    start "" /B "C:\laragon\bin\apache\httpd-2.4.66-260223-Win64-VS18\bin\httpd.exe"
    timeout /t 2 /nobreak >nul
) else (
    echo [2/3] Apache sudah aktif di port 80.
)

echo [3/3] Membuka situs Inotek di browser...
start http://localhost/inotek/
start http://localhost/inotek/wp-admin/

echo.
echo ========================================================
echo   Inotek WordPress Berhasil Dimulai!
echo   - Frontend: http://localhost/inotek/
echo   - Admin URL: http://localhost/inotek/wp-admin/
echo   - Username: admin
echo   - Password: InotekAdmin2026!
echo ========================================================
echo.
pause
