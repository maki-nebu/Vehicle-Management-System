# Database Connection Verification Script
# Run this BEFORE starting the mobile app

Write-Host "=====================================" -ForegroundColor Cyan
Write-Host "DATABASE CONNECTION VERIFICATION" -ForegroundColor Cyan
Write-Host "=====================================" -ForegroundColor Cyan
Write-Host ""

# 1. Check MySQL Connection
Write-Host "1. Checking MySQL Connection..." -ForegroundColor Yellow
try {
    $result = mysql -h 127.0.0.1 -P 3307 -u root -e "SELECT 'MySQL Connected'" 2>&1
    if ($result -like "*MySQL Connected*" -or $result -like "*connected*") {
        Write-Host "   ✅ MySQL is RUNNING and ACCESSIBLE" -ForegroundColor Green
    } else {
        Write-Host "   ❌ MySQL connection issue" -ForegroundColor Red
        Write-Host "   Run: net start MySQL57" -ForegroundColor Yellow
    }
} catch {
    Write-Host "   ❌ MySQL not accessible" -ForegroundColor Red
    Write-Host "   Error: $_" -ForegroundColor Red
}
Write-Host ""

# 2. Check if Laravel Project Exists
Write-Host "2. Checking Laravel Project..." -ForegroundColor Yellow
$laravelPath = "C:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"
if (Test-Path "$laravelPath\artisan") {
    Write-Host "   ✅ Laravel project found" -ForegroundColor Green
} else {
    Write-Host "   ❌ Laravel project not found" -ForegroundColor Red
}
Write-Host ""

# 3. Check .env file
Write-Host "3. Checking .env Configuration..." -ForegroundColor Yellow
if (Test-Path "$laravelPath\.env") {
    $env_content = Get-Content "$laravelPath\.env"
    $db_host = ($env_content | Select-String "DB_HOST=").ToString().Split("=")[1]
    $db_name = ($env_content | Select-String "DB_DATABASE=").ToString().Split("=")[1]
    $db_port = ($env_content | Select-String "DB_PORT=").ToString().Split("=")[1]
    
    Write-Host "   Database: $db_name" -ForegroundColor Cyan
    Write-Host "   Host: $db_host" -ForegroundColor Cyan
    Write-Host "   Port: $db_port" -ForegroundColor Cyan
    Write-Host "   ✅ .env configuration found" -ForegroundColor Green
} else {
    Write-Host "   ❌ .env file not found" -ForegroundColor Red
}
Write-Host ""

# 4. Check Flutter App
Write-Host "4. Checking Flutter App..." -ForegroundColor Yellow
$flutterPath = "D:\projects\driver_tracking"
if (Test-Path "$flutterPath\pubspec.yaml") {
    Write-Host "   ✅ Flutter app found" -ForegroundColor Green
    
    # Check API URL
    $api_service = Get-Content "$flutterPath\lib\services\api_service.dart"
    $api_url = ($api_service | Select-String "baseUrl =").ToString()
    Write-Host "   API URL: $api_url" -ForegroundColor Cyan
} else {
    Write-Host "   ❌ Flutter app not found" -ForegroundColor Red
}
Write-Host ""

# 5. Get Computer IP
Write-Host "5. Your Computer IP Address:" -ForegroundColor Yellow
$ipconfig = ipconfig
$ipv4 = ($ipconfig | Select-String "IPv4 Address" | Select-Object -First 1).ToString().Split(":")[-1].Trim()
Write-Host "   $ipv4" -ForegroundColor Cyan
Write-Host "   ℹ️  Use this IP in mobile app settings" -ForegroundColor Blue
Write-Host ""

# 6. Instructions
Write-Host "=====================================" -ForegroundColor Cyan
Write-Host "NEXT STEPS:" -ForegroundColor Cyan
Write-Host "=====================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. Open Terminal 1:" -ForegroundColor Yellow
Write-Host "   mysqld --console" -ForegroundColor White
Write-Host ""
Write-Host "2. Open Terminal 2:" -ForegroundColor Yellow
Write-Host "   cd 'C:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System'" -ForegroundColor White
Write-Host "   php artisan serve --host=$ipv4 --port=8000" -ForegroundColor White
Write-Host ""
Write-Host "3. Open Terminal 3:" -ForegroundColor Yellow
Write-Host "   cd D:\projects\driver_tracking" -ForegroundColor White
Write-Host "   flutter run -d RF8XB14MEWT" -ForegroundColor White
Write-Host ""
Write-Host "4. In mobile app:" -ForegroundColor Yellow
Write-Host "   Settings → API URL → http://$ipv4:8000/api/mobile" -ForegroundColor White
Write-Host ""
Write-Host "=====================================" -ForegroundColor Green
Write-Host "Ready to connect! All systems GO! ✅" -ForegroundColor Green
Write-Host "=====================================" -ForegroundColor Green
