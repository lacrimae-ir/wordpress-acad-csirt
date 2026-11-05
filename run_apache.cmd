@echo off
set PHP_INI_SCAN_DIR=
set PATH=C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64;C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin;%PATH%

tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if "%ERRORLEVEL%"=="1" (
    echo [MySQL] Menjalankan MySQL 8.4 Server...
    start "" /B "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqld.exe" --defaults-file="C:\laragon\bin\mysql\mysql-8.4.3-winx64\my.ini" --standalone
    timeout /t 2 /nobreak >nul
)

C:\laragon\bin\apache\httpd-2.4.66-260223-Win64-VS18\bin\httpd.exe
