@echo off
title ArrivalIQ - Matikan Server
echo Mematikan Apache dan MySQL...
"C:\xampp\xampp_stop.exe"
echo.
echo Server XAMPP sudah dimatikan.
timeout /t 2 /nobreak >nul
exit
