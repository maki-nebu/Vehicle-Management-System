@echo off
echo ========================================
echo Starting Laravel Backend Server
echo ========================================
echo.
echo Your computer IP: 192.168.246.201
echo Server will be available at: http://192.168.246.201:8000
echo.
echo IMPORTANT:
echo 1. Make sure your phone is on the same WiFi
echo 2. In the Flutter app, use: http://192.168.246.201:8000/api
echo 3. Keep this window OPEN while using the app
echo.
echo ========================================
echo.

REM Change this path to your Laravel project location
cd "C:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"

REM Start Laravel server
echo Starting server...
php artisan serve --host=192.168.246.201 --port=8000

pause
