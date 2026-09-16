@echo off
title Inotek WordPress - Stop Local Server
echo ========================================================
echo   Menghentikan Inotek WordPress Local Environment
echo ========================================================
echo.

echo Menghentikan Apache...
taskkill /F /IM httpd.exe 2>nul

echo Menghentikan MySQL Server...
"C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqladmin.exe" -u root shutdown 2>nul
if %ERRORLEVEL% NEQ 0 (
    taskkill /F /IM mysqld.exe 2>nul
)

echo.
echo Server lokal telah dihentikan.
echo.
pause
