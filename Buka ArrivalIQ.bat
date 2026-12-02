@echo off
title ArrivalIQ - Buka Aplikasi
cd /d "%~dp0"

echo ============================================
echo   ArrivalIQ - Menyalakan Apache dan MySQL
echo ============================================
echo.

start "" /min "C:\xampp\xampp_start.exe"

echo Menunggu server siap...
timeout /t 8 /nobreak >nul

start "" "http://localhost/arrivaliq_ci4/public/"

echo.
echo Aplikasi dibuka di browser.
echo Biarkan jendela XAMPP tetap berjalan selama memakai aplikasi.
echo Gunakan "Matikan ArrivalIQ.bat" untuk mematikan server.
echo.
timeout /t 3 /nobreak >nul
exit
