@echo off
echo Starting VMS Driver App...
echo.

echo Checking Flutter installation...
flutter doctor --version
if %errorlevel% neq 0 (
    echo Error: Flutter is not installed or not in PATH
    echo Please install Flutter from https://flutter.dev
    pause
    exit /b 1
)

echo.
echo Getting dependencies...
flutter pub get

echo.
echo Building and running the app...
flutter run

pause