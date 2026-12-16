@echo off
setlocal
chcp 65001 >nul
title CarRental - Jalankan
cd /d "%~dp0"

REM =====================================================
REM  1. Cari PHP (PATH dulu, kalau tidak ada pakai FlyEnv)
REM =====================================================
set "PHP=php"
where php >nul 2>nul
if errorlevel 1 set "PHP=C:\Users\Pongo\AppData\Local\Programs\FlyEnv-Data\app\php-8.5.12\php.exe"

if not "%PHP%"=="php" if not exist "%PHP%" (
    echo [X] PHP tidak ditemukan.
    echo     Install PHP atau sesuaikan path di dalam file BAT ini.
    pause
    exit /b 1
)

REM =====================================================
REM  2. Siapkan .env bila belum ada
REM =====================================================
if not exist ".env" (
    echo [i] .env belum ada - menyalin dari .env.example
    copy /Y ".env.example" ".env" >nul
    "%PHP%" artisan key:generate
)

REM Port default 8001 agar bisa jalan bersamaan dengan proyek lain.
REM Bisa diganti: JALANKAN_CARRENTAL.bat 8000
set "PORT=%~1"
if "%PORT%"=="" set "PORT=8001"

echo =====================================================
echo    CarRental - SERVER DEMO
echo =====================================================
echo    Alamat : http://127.0.0.1:%PORT%
echo    Login  : /backend/login  (akun sesuai database)
echo.
echo    Database: MySQL sesuai .env
netstat -an | findstr ":3306" >nul
if errorlevel 1 echo    [!] MySQL (port 3306) tidak terdeteksi - nyalakan dulu lewat FlyEnv/XAMPP.
echo    Pembayaran: Midtrans (butuh MIDTRANS_* di .env)
echo    -------------------------------------------------
echo    Tekan Ctrl+C untuk menghentikan server.
echo =====================================================
echo.

if not defined CARRENTAL_NO_BROWSER (
    start "" powershell -NoProfile -WindowStyle Hidden -Command "Start-Sleep -Seconds 3; Start-Process 'http://127.0.0.1:%PORT%'"
)

if /i "%PHP%"=="php" (
    php -d error_reporting=24575 artisan serve --port=%PORT%
) else (
    "%PHP%" -d error_reporting=24575 artisan serve --port=%PORT%
)

echo.
echo Server berhenti.
pause
