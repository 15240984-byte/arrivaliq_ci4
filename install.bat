@echo off
setlocal
title ArrivalIQ - Instalasi Otomatis
cd /d "%~dp0"

REM ============================================================
REM  ArrivalIQ - Instalasi Otomatis (satu klik / satu perintah)
REM
REM  Jalankan:  install.bat            (klik 2x, jeda di akhir)
REM            install.bat --ci       (agent / non-interaktif)
REM            install.bat --ci --no-open   (tanpa membuka browser)
REM            install.bat --ci --force     (import ulang DB, history dihapus)
REM
REM  Isi: cek prasyarat -> composer install -> .env -> nyalakan XAMPP
REM        -> import database -> verifikasi API -> buka aplikasi
REM ============================================================

set "CI_MODE="
set "FORCE_IMPORT="
set "NO_OPEN="
set "XAMPP_DIR=C:\xampp"
set "SQL_FILE=%CD%\db_arrivaliq.sql"

:parse_args
if "%~1"=="" goto :args_done
if /i "%~1"=="--ci" ( set "CI_MODE=1" & shift & goto :parse_args )
if /i "%~1"=="--force" ( set "FORCE_IMPORT=1" & shift & goto :parse_args )
if /i "%~1"=="--no-open" ( set "NO_OPEN=1" & shift & goto :parse_args )
if /i "%~1"=="--help" goto :help
echo Argumen tidak dikenal: %~1
goto :gagal_arg

:args_done
echo ============================================
echo   ArrivalIQ - Instalasi Otomatis
echo ============================================
echo.

REM ------------------------------------------------------------
REM  [1/5] Prasyarat
REM ------------------------------------------------------------
echo [1/5] Memeriksa prasyarat...

set "PHP_BIN="
for /f "delims=" %%i in ('where php.exe 2^>nul') do if not defined PHP_BIN set "PHP_BIN=%%i"
if not defined PHP_BIN if exist "%XAMPP_DIR%\php\php.exe" set "PHP_BIN=%XAMPP_DIR%\php\php.exe"
if not defined PHP_BIN goto :gagal_php
set "PHP_VER="
for /f "usebackq tokens=2 delims= " %%v in (`"%PHP_BIN%" -v 2^>nul`) do if not defined PHP_VER set "PHP_VER=%%v"
echo     [OK] PHP      : %PHP_BIN%  (v%PHP_VER%)

set "COMPOSER_BIN="
for /f "delims=" %%i in ('where composer.bat 2^>nul') do if not defined COMPOSER_BIN set "COMPOSER_BIN=%%i"
if not defined COMPOSER_BIN if exist "%XAMPP_DIR%\composer.bat" set "COMPOSER_BIN=%XAMPP_DIR%\composer.bat"
if not defined COMPOSER_BIN goto :gagal_composer
for /f "usebackq delims=" %%v in (`call "%COMPOSER_BIN%" --version 2^>nul`) do if not defined COMPOSER_VER set "COMPOSER_VER=%%v"
echo     [OK] Composer : %COMPOSER_BIN%
if defined COMPOSER_VER echo             %COMPOSER_VER%

set "MYSQL_BIN="
if exist "%XAMPP_DIR%\mysql\bin\mysql.exe" set "MYSQL_BIN=%XAMPP_DIR%\mysql\bin\mysql.exe"
if not defined MYSQL_BIN for /f "delims=" %%i in ('where mysql.exe 2^>nul') do if not defined MYSQL_BIN set "MYSQL_BIN=%%i"
if not defined MYSQL_BIN goto :gagal_mysql
echo     [OK] MySQL CLI: %MYSQL_BIN%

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

if not exist "%SQL_FILE%" goto :gagal_sql

REM ------------------------------------------------------------
REM  [2/5] Dependency PHP
REM ------------------------------------------------------------
echo.
echo [2/5] Memasang dependency PHP (composer install)...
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
REM  [3/5] File .env
REM ------------------------------------------------------------
echo.
echo [3/5] Menyiapkan file .env...
if exist ".env" goto :env_ada
copy /y "env" ".env" >nul
if not exist ".env" goto :gagal_env
echo     [OK] .env dibuat dari template env.
goto :cek_env
:env_ada
echo     [i] .env sudah ada - tidak ditimpa.
:cek_env

REM ------------------------------------------------------------
REM  [4/5] Nyalakan XAMPP (Apache + MySQL)
REM ------------------------------------------------------------
echo.
echo [4/5] Menyalakan Apache + MySQL (XAMPP)...
call :port_ready 80
if errorlevel 1 goto :start_xampp
echo     [i] Apache sudah berjalan di port 80.
goto :tunggu_mysql
:start_xampp
if exist "%XAMPP_DIR%\xampp_start.exe" start "" /min "%XAMPP_DIR%\xampp_start.exe"
if not exist "%XAMPP_DIR%\xampp_start.exe" goto :gagal_xampp
echo     [i] Menjalankan %XAMPP_DIR%\xampp_start.exe ...
call :wait_port 80 60
if errorlevel 1 goto :gagal_apache
echo     [OK] Apache aktif di port 80.
:tunggu_mysql
call :wait_port 3306 60
if errorlevel 1 goto :gagal_mysql_port
echo     [OK] MySQL aktif di port 3306.

REM ------------------------------------------------------------
REM  [5/5] Import database
REM ------------------------------------------------------------
echo.
echo [5/5] Import database...
call :db_name
if not defined DB_NAME goto :gagal_dbname
echo     Database : %DB_NAME%

call :primer_rows
if not "%PRIMER_ROWS%"=="" goto :cek_primer_ada
echo     [i] Database belum terisi - import dijalankan.
goto :jalankan_import
:cek_primer_ada
if "%PRIMER_ROWS%"=="0" goto :jalankan_import
if defined FORCE_IMPORT goto :jalankan_import
echo     [i] Database sudah terisi (%PRIMER_ROWS% baris primer).
echo         Import DILEWATI agar riwayat prediksi tidak terhapus.
echo         Gunakan "install.bat --force" bila memang ingin mengimpor ulang.
goto :setelah_import
:jalankan_import
call :run_import
if errorlevel 1 goto :gagal_import
echo     [OK] Import selesai.
:setelah_import

REM ------------------------------------------------------------
REM  Verifikasi API
REM ------------------------------------------------------------
echo.
echo     Verifikasi API http://localhost/arrivaliq_ci4/public/api/v1/status
powershell -NoProfile -Command "try { $r = Invoke-WebRequest -Uri 'http://localhost/arrivaliq_ci4/public/api/v1/status' -UseBasicParsing -TimeoutSec 25; Write-Output ('     HTTP ' + $r.StatusCode); Write-Output $r.Content } catch { Write-Output ('     GAGAL: ' + $_.Exception.Message); exit 1 }"
if errorlevel 1 goto :gagal_api

REM ------------------------------------------------------------
REM  Buka aplikasi
REM ------------------------------------------------------------
if defined NO_OPEN goto :tanpa_buka
echo.
echo     Membuka aplikasi di browser...
start "" "%CD%\Buka ArrivalIQ.bat"
goto :selesai
:tanpa_buka
echo.
echo     Aplikasi siap dibuka di http://localhost/arrivaliq_ci4/public/
:selesai

echo.
echo ============================================
echo   Instalasi SELESAI
echo ============================================
echo     Aplikasi : http://localhost/arrivaliq_ci4/public/
echo     API      : http://localhost/arrivaliq_ci4/public/api/v1/status
echo     Stop     : Matikan ArrivalIQ.bat
echo.
if not defined CI_MODE timeout /t 10 /nobreak >nul
exit /b 0

REM ============================================================
REM  Sub-routine
REM ============================================================

REM  :port_ready <port> - true jika port sudah terbuka
:port_ready
powershell -NoProfile -Command "$c=New-Object Net.Sockets.TcpClient; try { $c.Connect('127.0.0.1',%1); exit 0 } catch { exit 1 }"
exit /b %errorlevel%

REM  :wait_port <port> <max_detik> - tunggu port terbuka
:wait_port
set /a "WAIT_TRY=0"
:wait_port_loop
set /a "WAIT_TRY+=1"
powershell -NoProfile -Command "$c=New-Object Net.Sockets.TcpClient; try { $c.Connect('127.0.0.1',%1); exit 0 } catch { exit 1 }"
if not errorlevel 1 exit /b 0
set /a "WAIT_MAX=%2"
if %WAIT_TRY% geq %WAIT_MAX% exit /b 1
ping -n 3 127.0.0.1 >nul
goto :wait_port_loop

REM  :db_name - baca nama database dari file SQL (USE `db_x`)
:db_name
set "DB_NAME="
if not exist "%SQL_FILE%" exit /b 1
for /f "tokens=2 delims= " %%d in ('findstr /C:"USE " "%SQL_FILE%"') do if not defined DB_NAME set "DB_NAME=%%d"
if not defined DB_NAME exit /b 1
set "DB_NAME=%DB_NAME:;=%"
set "DB_NAME=%DB_NAME:`=%"
if not defined DB_NAME exit /b 1
exit /b 0

REM  :primer_rows - jumlah baris tb_dataset_primer (kosong bila DB/tabel belum ada)
:primer_rows
set "PRIMER_ROWS="
set "ROWS_TMP=%TEMP%\arrivaliq_rows.txt"
"%MYSQL_BIN%" -u root -N -B -e "SELECT COUNT(*) FROM %DB_NAME%.tb_dataset_primer" > "%ROWS_TMP%" 2>nul
for /f "usebackq delims=" %%r in ("%ROWS_TMP%") do set "PRIMER_ROWS=%%r"
if not defined PRIMER_ROWS set "PRIMER_ROWS="
exit /b 0

REM  :run_import - jalankan db_arrivaliq.sql
:run_import
cmd /c ""%MYSQL_BIN%" -u root < "%SQL_FILE%""
exit /b %errorlevel%

REM ============================================================
REM  Pesan error
REM ============================================================
:gagal_php
echo     [X] PHP tidak ditemukan.
echo         Tambahkan folder PHP ke PATH, atau pastikan %XAMPP_DIR%\php\php.exe ada.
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

:gagal_mysql
echo     [X] MySQL client tidak ditemukan.
echo         Pastikan %XAMPP_DIR%\mysql\bin\mysql.exe ada.
goto :gagal

:gagal_sql
echo     [X] File db_arrivaliq.sql tidak ditemukan di %CD%.
goto :gagal

:gagal_xampp
echo     [X] %XAMPP_DIR%\xampp_start.exe tidak ditemukan.
echo         Setel XAMPP_DIR ke lokasi instalasi XAMPP Anda, lalu jalankan ulang.
goto :gagal

:gagal_apache
echo     [X] Apache tidak merespons di port 80 dalam 60 detik.
echo         Jalankan XAMPP Control Panel manual, cek konflik port 80.
goto :gagal

:gagal_mysql_port
echo     [X] MySQL tidak merespons di port 3306 dalam 60 detik.
echo         Jalankan XAMPP Control Panel manual, cek log error MySQL.
goto :gagal

:gagal_dbname
echo     [X] Gagal membaca nama database dari db_arrivaliq.sql.
goto :gagal

:gagal_import
echo     [X] Import database gagal.
echo         Cek kredensial MySQL. Password root XAMPP default kosong; bila memakai
echo         password, set MYSQL_PWD=password sebelum menjalankan script ini.
goto :gagal

:gagal_api
echo     [X] Health check API tidak merespons.
echo         Buka http://localhost/arrivaliq_ci4/public/ untuk melihat detail error.
goto :gagal

:gagal_arg
echo.
echo Argumen tidak dikenal. Gunakan: install.bat [--ci] [--force] [--no-open]
exit /b 1

:help
echo.
echo/install.bat [OPSI]
echo.
echo   --ci       tanpa jeda di akhir (untuk AI agent / non-interaktif)
echo   --force    import ulang database (riwayat prediksi tb_predictions dihapus)
echo   --no-open  tidak membuka browser di akhir
echo.
echo   Variabel lingkungan:
echo   MYSQL_PWD  password MySQL bila root XAMPP memakai password
echo   XAMPP_DIR  lokasi XAMPP (default C:\xampp)
exit /b 0

:gagal
echo.
echo Instalasi GAGAL. Perbaiki pesan di atas, lalu jalankan ulang.
if not defined CI_MODE timeout /t 10 /nobreak >nul
exit /b 1
