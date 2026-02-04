@echo off
title Cafe Ordering System Launcher
color 0A

echo ==================================================
echo       CAFE ORDERING SYSTEM LAUNCHER
echo ==================================================
echo.

:: 0. Fix Path Issue temporarily for this window
set PATH=C:\xampp\php;%PATH%

:: 1. Check and Start MySQL
echo [1/3] Checking MySQL Database...
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo   [OK] MySQL is already running.
) else (
    echo   [..] Starting MySQL Server...
    start /B "" "C:\xampp\mysql\bin\mysqld.exe"
    :: Give it a few seconds to start
    timeout /t 5 >nul
    echo   [OK] MySQL started.
)

:: 2. Migration Check
echo.
echo [2/3] Checking Database Migrations...
php artisan migrate --force

:: 3. Start Laravel Serve
echo.
echo [3/3] Starting Application...
echo.
echo   - App URL: http://127.0.0.1:8000
echo.
echo Opening Browser...
start "" "http://127.0.0.1:8000"

echo Server is running. PLEASE DO NOT CLOSE THIS WINDOW.
echo --------------------------------------------------
php artisan serve
pause
