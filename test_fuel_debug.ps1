# Test fuel request endpoint with detailed error output

$baseUrl = "http://127.0.0.1:8000/api/mobile"
$headers = @{
    "Content-Type" = "application/json"
    "Accept" = "application/json"
}

$fuelData = @{
    driver_id = 1
    car_id = 1
    car_name = "Toyota"
    car_code = "ABC"
    current_fuel_level = 50
    current_mileage = 1000
    liters = 30
    price_per_liter = 100
    total_price = 3000
    reason = "test"
} | ConvertTo-Json

Write-Host "Request URI: $baseUrl/fuel-requests"
Write-Host "Request Body: $fuelData"
Write-Host ""

try {
    $response = Invoke-WebRequest -Uri "$baseUrl/fuel-requests" -Method Post -Headers $headers -Body $fuelData -ErrorAction Continue -UseBasicParsing
    Write-Host "Response Status: $($response.StatusCode)"
    Write-Host "Response Body:"
    Write-Host $response.Content
} catch {
    Write-Host "Error occurred:"
    Write-Host "Status Code: $($_.Exception.Response.StatusCode)"
    Write-Host "Status Description: $($_.Exception.Response.StatusDescription)"
    
    # Try to read the error response body
    try {
        $reader = New-Object System.IO.StreamReader($_.Exception.Response.GetResponseStream())
        $errorBody = $reader.ReadToEnd()
        Write-Host "Error Body:"
        Write-Host $errorBody
    } catch {
        Write-Host "Could not read error body"
    }
}
