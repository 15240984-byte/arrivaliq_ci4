@echo off
setlocal
title ArrivalIQ - Instalasi Otomatis
cd /d "%~dp0"

REM ============================================================
REM  ArrivalIQ - Instalasi Otomatis
REM  Dijalankan manual (klik 2x) atau oleh AI agent:
REM      install.bat --ci
REM  --ci : tanpa jeda di akhir (aman untuk agent non-interaktif)
REM ============================================================

echo ============================================
echo   ArrivalIQ - Instalasi Otomatis
echo ============================================
echo.

REM ------------------------------------------------------------
REM  [1/4] Periksa prasyarat
REM ------------------------------------------------------------
echo [1/4] Memeriksa prasyarat...

REM --- PHP ---
set "PHP_BIN="
for /f "delims=" %%i in ('where php.exe 2^>nul') do if not defined PHP_BIN set "PHP_BIN=%%i"
if not defined PHP_BIN if exist "C:\xampp\php\php.exe" set "PHP_BIN=C:\xampp\php\php.exe"
if not defined PHP_BIN goto :gagal_php
set "PHP_VER="
for /f "usebackq tokens=2 delims= " %%v in (`"%PHP_BIN%" -v 2^>nul`) do if not defined PHP_VER set "PHP_VER=%%v"
echo     [OK] PHP      : %PHP_BIN%  (v%PHP_VER%)

REM --- Composer (path .bat eksplisit, bukan nama polos) ---
set "COMPOSER_BIN="
for /f "delims=" %%i in ('where composer.bat 2^>nul') do if not defined COMPOSER_BIN set "COMPOSER_BIN=%%i"
if not defined COMPOSER_BIN if exist "C:\ProgramData\ComposerSetup\bin\composer.bat" set "COMPOSER_BIN=C:\ProgramData\ComposerSetup\bin\composer.bat"
if not defined COMPOSER_BIN goto :gagal_composer
for /f "usebackq delims=" %%v in (`call "%COMPOSER_BIN%" --version 2^>nul`) do if not defined COMPOSER_VER set "COMPOSER_VER=%%v"
echo     [OK] Composer : %COMPOSER_BIN%
if defined COMPOSER_VER echo             %COMPOSER_VER%

REM --- Python (opsional, ada fallback PHP) ---
set "PYTHON_BIN="
for /f "delims=" %%i in ('where python.exe 2^>nul') do if not defined PYTHON_BIN set "PYTHON_BIN=%%i"
if not defined PYTHON_BIN if exist "%LOCALAPPDATA%\Programs\Python\Python312\python.exe" set "PYTHON_BIN=%LOCALAPPDATA%\Programs\Python\Python312\python.exe"
if not defined PYTHON_BIN goto :tanpa_python
set "PY_VER="
for /f "usebackq tokens=2 delims= " %%v in (`"%PYTHON_BIN%" --version 2^>nul`) do if not defined PY_VER set "PY_VER=%%v"
echo     [OK] Python  : %PYTHON_BIN%  (v%PY_VER%)
goto :cek_python
:tanpa_python
echo     [!] Python tidak ditemukan di PATH.
echo         Aplikasi tetap jalan memakai fallback PHP, tapi inferensi model
echo         jadi kurang akurat. Tambahkan Python 3.12 ke PATH lalu jalankan ulang.
:cek_python

REM ------------------------------------------------------------
REM  [2/4] Dependency PHP
REM ------------------------------------------------------------
echo.
echo [2/4] Memasang dependency PHP (composer install)...
if exist "vendor\autoload.php" goto :vendor_ada
call "%COMPOSER_BIN%" install
if errorlevel 1 goto :gagal_composer_install
if not exist "vendor\autoload.php" goto :gagal_autoload
echo     [OK] Dependency terpasang di vendor\.
goto :cek_vendor
:vendor_ada
echo     [i] vendor\ sudah ada - dilewati.
:cek_vendor

REM ------------------------------------------------------------
REM  [3/4] File .env
REM ------------------------------------------------------------
echo.
echo [3/4] Menyiapkan file .env...
if exist ".env" goto :env_ada
copy /y "env" ".env" >nul
if not exist ".env" goto :gagal_env
echo     [OK] .env dibuat dari template env.
goto :cek_env
:env_ada
echo     [i] .env sudah ada - tidak ditimpa.
:cek_env

REM ------------------------------------------------------------
REM  [4/4] Ringkasan
REM ------------------------------------------------------------
echo.
echo [4/4] Instalasi selesai. Langkah yang masih perlu dilakukan manual:
echo.
echo     1. Buat database "db_arrivaliq" di phpMyAdmin
echo        http://localhost/phpmyadmin
echo     2. Import file db_arrivaliq.sql ke database tersebut
echo        (file: "%CD%\db_arrivaliq.sql")
echo     3. Jalankan "Buka ArrivalIQ.bat" untuk menyalakan Apache + MySQL
echo     4. Buka   http://localhost/arrivaliq_ci4/public/
echo     5. Cek   http://localhost/arrivaliq_ci4/public/api/v1/status
echo.
if not "%~1"=="--ci" timeout /t 10 /nobreak >nul
exit /b 0

REM ------------------------------------------------------------
REM  Pesan error
REM ------------------------------------------------------------
:gagal_php
echo     [X] PHP tidak ditemukan.
echo         Tambahkan folder PHP ke PATH, atau pastikan C:\xampp\php\php.exe ada.
goto :gagal

:gagal_composer
echo     [X] Composer tidak ditemukan.
echo         Unduh dari https://getcomposer.org/Composer-Setup.exe lalu jalankan ulang.
goto :gagal

:gagal_composer_install
echo     [X] composer install gagal.
goto :gagal

:gagal_autoload
echo     [X] vendor\autoload.php tidak terbentuk setelah composer install.
goto :gagal

:gagal_env
echo     [X] Gagal membuat .env dari template env.
goto :gagal

:gagal
echo.
echo Instalasi GAGAL. Perbaiki pesan di atas, lalu jalankan ulang.
if not "%~1"=="--ci" timeout /t 10 /nobreak >nul
exit /b 1
