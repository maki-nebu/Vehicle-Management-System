# Test API endpoints to verify data sync

$baseUrl = "http://127.0.0.1:8000/api/mobile"
$headers = @{
    "Content-Type" = "application/json"
    "Accept" = "application/json"
}

Write-Host "=== TESTING API ENDPOINTS ===" -ForegroundColor Green
Write-Host ""

# Test 1: Health Check
Write-Host "1. Health Check"
$response = Invoke-WebRequest -Uri "$baseUrl/health" -Method Get -Headers $headers -ErrorAction Continue
Write-Host "   Status: $($response.StatusCode)"
$body = $response.Content | ConvertFrom-Json
Write-Host "   Message: $($body.message)"
Write-Host ""

# Test 2: Post a location
Write-Host "2. Test Location Endpoint (POST)" -ForegroundColor Yellow
$locationData = @{
    driver_id = 1
    latitude = 24.8607
    longitude = 67.0011
    speed = 45.5
    heading = 180
    accuracy = 10.5
    trip_id = 1
} | ConvertTo-Json

$response = Invoke-WebRequest -Uri "$baseUrl/driver-locations" -Method Post -Headers $headers -Body $locationData -ErrorAction Continue
Write-Host "   Status: $($response.StatusCode)"
$body = $response.Content | ConvertFrom-Json
Write-Host "   Response: $($body.message)"
Write-Host ""

# Test 3: Get driver locations
Write-Host "3. Get Driver Locations (driver_id=1)"
$response = Invoke-WebRequest -Uri "$baseUrl/drivers/1/locations" -Method Get -Headers $headers -ErrorAction Continue
Write-Host "   Status: $($response.StatusCode)"
$body = $response.Content | ConvertFrom-Json
Write-Host "   Records returned: $($body.Count)"
if ($body.Count -gt 0) {
    Write-Host "   Latest location: lat=$($body[0].latitude), lon=$($body[0].longitude), recorded=$($body[0].recorded_at)"
}
Write-Host ""

# Test 4: Post a fuel request
Write-Host "4. Test Fuel Request Endpoint (POST)" -ForegroundColor Yellow
$fuelData = @{
    driver_id = 1
    car_id = 1
    car_name = "Toyota Corolla"
    car_code = "ABC-123"
    current_fuel_level = 50
    current_mileage = 1000
    liters = 30
    price_per_liter = 100
    total_price = 3000
    reason = "Test refuel"
} | ConvertTo-Json

$response = Invoke-WebRequest -Uri "$baseUrl/fuel-requests" -Method Post -Headers $headers -Body $fuelData -ErrorAction Continue
Write-Host "   Status: $($response.StatusCode)"
$body = $response.Content | ConvertFrom-Json
Write-Host "   Response: $($body.message)"
Write-Host ""

# Test 5: Get driver fuel requests
Write-Host "5. Get Driver Fuel Requests (driver_id=1)"
$response = Invoke-WebRequest -Uri "$baseUrl/drivers/1/fuel-requests" -Method Get -Headers $headers -ErrorAction Continue
Write-Host "   Status: $($response.StatusCode)"
$body = $response.Content | ConvertFrom-Json
Write-Host "   Records returned: $($body.Count)"
if ($body.Count -gt 0) {
    Write-Host "   Latest request: liters=$($body[0].liters_requested), status=$($body[0].status), requested=$($body[0].requested_at)"
}
Write-Host ""

Write-Host "=== ALL TESTS COMPLETE ===" -ForegroundColor Green
