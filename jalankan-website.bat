@echo off
setlocal
title Website SMK Al-Madani Garut
cd /d "%~dp0"

set "PORT=8000"
set "URL=http://127.0.0.1:%PORT%"

echo ============================================
echo   Website SMK Al-Madani Garut
echo ============================================
echo.

REM ---- 1. Cek apakah website sudah berjalan ----
powershell -NoProfile -Command "try { $r = Invoke-WebRequest -Uri '%URL%' -UseBasicParsing -TimeoutSec 2; if ($r.StatusCode -ge 200) { exit 0 } } catch {}; exit 1"
if not errorlevel 1 (
    echo Website sudah berjalan. Membuka browser...
    start "" "%URL%"
    timeout /t 2 >nul
    exit /b 0
)

REM ---- 2. Pastikan PHP tersedia ----
where php >nul 2>&1
if errorlevel 1 (
    echo.
    echo PHP tidak ditemukan di PATH.
    echo Pastikan PHP sudah terpasang, lalu coba lagi.
    echo.
    pause
    exit /b 1
)

REM ---- 3. Pastikan MySQL/MariaDB berjalan ----
sc query mysql | findstr /I "RUNNING" >nul
if errorlevel 1 (
    echo MySQL/MariaDB belum berjalan. Mencoba menyalakan...
    net start mysql >nul 2>&1
    if errorlevel 1 (
        echo.
        echo GAGAL menyalakan MySQL/MariaDB.
        echo Buka XAMPP Control Panel lalu klik Start pada MySQL,
        echo atau klik kanan file ini lalu pilih Run as administrator.
        echo.
        pause
        exit /b 1
    )
)

REM ---- 4. Buka browser setelah server siap ----
start "" powershell -NoProfile -WindowStyle Hidden -Command "Start-Sleep -Seconds 2; Start-Process '%URL%'"

echo Alamat website : %URL%
echo Halaman login  : %URL%/login
echo.
echo Jangan tutup jendela ini selama website dipakai.
echo Tekan Ctrl+C atau tutup jendela untuk mematikan website.
echo.

cd /d "%~dp0public"
php -S 127.0.0.1:%PORT% "..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php"

echo.
echo Website sudah dihentikan.
pause
