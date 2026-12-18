@echo off
title WedPlan - Wedding Organizer Management System
cd /d "%~dp0"

echo ==================================================
echo   Menjalankan WedPlan (MySQL + Web Server)...
echo ==================================================

if not exist "C:\xampp\mysql\bin\mysqld.exe" (
    echo [ERROR] MySQL XAMPP tidak ditemukan di C:\xampp\mysql\bin\mysqld.exe
    pause
    exit /b 1
)

if not exist "C:\Users\USER\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe" (
    echo [ERROR] PHP 8.3 tidak ditemukan.
    pause
    exit /b 1
)

powershell -NoProfile -Command "if (-not (Test-NetConnection -ComputerName 127.0.0.1 -Port 3306 -InformationLevel Quiet)) { Write-Host 'Menyalakan MySQL...'; Start-Process -FilePath 'C:\xampp\mysql\bin\mysqld.exe' -ArgumentList '--defaults-file=C:\xampp\mysql\bin\my.ini','--standalone' -WindowStyle Minimized; Start-Sleep -Seconds 3 } else { Write-Host 'MySQL sudah aktif pada port 3306.' }"

powershell -NoProfile -Command "if (Test-NetConnection -ComputerName 127.0.0.1 -Port 8000 -InformationLevel Quiet) { Write-Host 'Server WedPlan sudah aktif di http://127.0.0.1:8000'; Start-Process 'http://127.0.0.1:8000'; exit 99 }"
if errorlevel 99 (
    echo Server sudah berjalan. Membuka browser...
    timeout /t 3 /nobreak >nul
    exit /b 0
)

start "" "http://127.0.0.1:8000"
"C:\Users\USER\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe" artisan serve --host=127.0.0.1 --port=8000
