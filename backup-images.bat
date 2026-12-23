@echo off
REM Image Backup Script for Vehicle Management System (Windows)
REM Run this before transferring the project to backup all uploaded images

echo ========================================
echo VMS Image Backup Tool (Windows)
echo ========================================
echo.

REM Create backup directory with timestamp
set TIMESTAMP=%date:~-4%%date:~3,2%%date:~0,2%-%time:~0,2%%time:~3,2%%time:~6,2%
set TIMESTAMP=%TIMESTAMP: =0%
set BACKUP_DIR=vms-images-backup-%TIMESTAMP%

mkdir "%BACKUP_DIR%"
echo Creating backup folder: %BACKUP_DIR%
echo.

REM Backup public/uploads
if exist "public\uploads" (
    echo Backing up public\uploads...
    xcopy "public\uploads" "%BACKUP_DIR%\uploads\" /E /I /Y > nul
    echo   [OK] public\uploads backed up
) else (
    echo   [WARNING] public\uploads not found
)

REM Backup storage/app/public
if exist "storage\app\public" (
    echo Backing up storage\app\public...
    xcopy "storage\app\public" "%BACKUP_DIR%\storage-public\" /E /I /Y > nul
    echo   [OK] storage\app\public backed up
) else (
    echo   [WARNING] storage\app\public not found
)

echo.
echo Creating zip archive...
powershell -command "Compress-Archive -Path '%BACKUP_DIR%' -DestinationPath '%BACKUP_DIR%.zip' -Force"

if exist "%BACKUP_DIR%.zip" (
    echo   [OK] Archive created: %BACKUP_DIR%.zip
    
    REM Remove temporary folder
    rmdir /s /q "%BACKUP_DIR%"
    
    echo.
    echo ========================================
    echo BACKUP COMPLETE!
    echo ========================================
    echo.
    echo Transfer this file to the new server:
    echo   %BACKUP_DIR%.zip
    echo.
    echo On the new server:
    echo   1. Extract the zip file
    echo   2. Copy contents to respective folders
    echo.
) else (
    echo   [ERROR] Could not create zip archive
    echo   Folder still available at: %BACKUP_DIR%
)

pause
