@echo off
title ACAD-CSIRT Google Sheet Auto-Sync
cd /d "%~dp0"
echo ===================================================
echo  ACAD-CSIRT Google Sheet Auto-Synchronizer
echo ===================================================
echo Fetching latest dataset from Google Sheet...
python sync_google_sheet.py
echo.
pause

