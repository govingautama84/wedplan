@echo off
title WedPlan - Wedding Organizer Management System
cd /d "%~dp0"

echo ==================================================
echo   Menjalankan WedPlan (MySQL + Web Server)...
echo ==================================================

powershell -Command "if (-not (Test-NetConnection -ComputerName 127.0.0.1 -Port 3306 -InformationLevel Quiet)) { Start-Process -FilePath 'C:\xampp\mysql\bin\mysqld.exe' -ArgumentList '--defaults-file=C:\xampp\mysql\bin\my.ini','--standalone' -WindowStyle Minimized; Start-Sleep -Seconds 3 }"

start "" "http://127.0.0.1:8000"
"C:\Users\USER\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe" artisan serve --host=127.0.0.1 --port=8000
