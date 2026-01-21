@echo off
title HiTech PMS - Network Server
color 0A
echo.
echo ========================================
echo   HiTech PMS - Network Access Server
echo ========================================
echo.
echo Starting servers with network access...
echo.
echo Access your application from:
echo   - This computer: http://localhost:812
echo   - Other devices:  http://192.168.2.19:812
echo.
echo Vite Dev Server: http://192.168.2.19:8210
echo.
echo ========================================
echo.

cd /d "%~dp0"

echo [1/2] Starting Laravel Server (Port 812)...
start "Laravel Server" cmd /k "php artisan serve --host=0.0.0.0 --port=812"

timeout /t 2 /nobreak >nul

echo [2/2] Starting Vite Dev Server (Port 8210)...
start "Vite Dev Server" cmd /k "npm run dev -- --host"

echo.
echo ========================================
echo   Both servers started successfully!
echo ========================================
echo.
echo Access URLs:
echo   http://192.168.2.19:812
echo   http://localhost:812
echo.
echo Press any key to close this window...
echo (The servers will keep running in separate windows)
echo ========================================
pause >nul
