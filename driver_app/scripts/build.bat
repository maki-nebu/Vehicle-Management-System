@echo off
echo Building VMS Driver App for Release...
echo.

echo Cleaning previous build...
flutter clean

echo Getting dependencies...
flutter pub get

echo Building APK...
flutter build apk --release

echo.
echo Build completed! APK location:
echo build\app\outputs\flutter-apk\app-release.apk

pause