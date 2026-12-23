# Laravel Backend Setup Instructions

## 📁 Files Created

All files are ready to copy to your Laravel project!

---

## 🚀 Installation Steps

### **Step 1: Copy Route File**
```bash
# Copy backend_api_routes.php content to:
routes/api.php
```

### **Step 2: Create Controllers**
Create folder: `app/Http/Controllers/Api/`

Copy these files:
1. `AuthController.php` → `app/Http/Controllers/Api/AuthController.php`
2. `FuelRequestController.php` → `app/Http/Controllers/Api/FuelRequestController.php`
3. `VehicleController.php` → `app/Http/Controllers/Api/VehicleController.php`
4. `DriverController.php` → `app/Http/Controllers/Api/DriverController.php`
5. `LocationController.php` → `app/Http/Controllers/Api/LocationController.php`

### **Step 3: Create Model**
```bash
# Copy FuelRequest_Model.php to:
app/Models/FuelRequest.php
```

### **Step 4: Create Migration**
```bash
# Copy create_fuel_requests_table.php to:
database/migrations/2024_01_01_000001_create_fuel_requests_table.php
```

### **Step 5: Update Driver Model**
Edit `app/Models/Driver.php`:

```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Driver extends Authenticatable
{
    use HasApiTokens; // Add this line!

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'license_number',
        'license_category',
        'license_stage',
        'gender',
        'company_name',
        'available',
        'assigned_car_id',
        // ... other fields
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
```

### **Step 6: Run Migrations**
```bash
cd "C:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"

php artisan migrate
```

### **Step 7: Install Sanctum (if not installed)**
```bash
composer require laravel/sanctum

php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

php artisan migrate
```

### **Step 8: Configure CORS**
Edit `config/cors.php`:

```php
'paths' => ['api/*', 'sanctum/csrf-cookie'],
'allowed_origins' => ['*'],
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
```

---

## ✅ Test API Endpoints

### **Test 1: Health Check**
```bash
# Browser or Postman:
GET http://192.168.173.201:8000/api/health

# Expected response:
{
  "status": "ok",
  "timestamp": "2024-01-01 12:00:00",
  "message": "VMS API is running"
}
```

### **Test 2: Login**
```bash
POST http://192.168.173.201:8000/api/login
Content-Type: application/json

{
  "email": "driver@example.com",
  "password": "password"
}

# Expected response:
{
  "id": 1,
  "name": "Driver Name",
  "email": "driver@example.com",
  "token": "1|xxxxx..."
}
```

### **Test 3: Get Vehicles**
```bash
GET http://192.168.173.201:8000/api/drivers/1/vehicles
Authorization: Bearer {token}
```

### **Test 4: Submit Fuel Request**
```bash
POST http://192.168.173.201:8000/api/fuel-requests
Authorization: Bearer {token}
Content-Type: application/json

{
  "driver_id": 1,
  "car_id": 1,
  "car_name": "Selam",
  "car_code": "AA98454",
  "current_fuel_level": 25,
  "current_mileage": 15000,
  "liters": 50,
  "price_per_liter": 45.50,
  "total_price": 2275.00,
  "reason": "Long distance trip"
}
```

---

## 🔧 Troubleshooting

### **Error: Class not found**
```bash
composer dump-autoload
```

### **Error: Table doesn't exist**
```bash
php artisan migrate:fresh
# Warning: This will delete all data!
```

### **Error: 401 Unauthorized**
- Check if token is included in Authorization header
- Format: `Authorization: Bearer {token}`

### **Error: CORS**
```bash
php artisan config:clear
php artisan cache:clear
```

---

## 📊 Database Structure

### **New Table: fuel_requests**
```sql
- id (primary key)
- driver_id (foreign key → drivers)
- car_id (foreign key → cars)
- car_name (string)
- car_code (string)
- current_fuel_level (integer 0-100)
- current_mileage (integer)
- liters (decimal)
- price_per_liter (decimal)
- total_price (decimal)
- reason (text, nullable)
- status (pending/approved/rejected/completed)
- requested_at (timestamp)
- approved_at (timestamp, nullable)
- approved_by (foreign key → users, nullable)
- created_at, updated_at
```

---

## 🎯 Next Steps

After setup is complete:

1. ✅ Test all API endpoints with Postman
2. ✅ Create test driver account in database
3. ✅ Test login from mobile app
4. ✅ Test fuel request submission
5. ✅ Verify data saves to database

---

## 📱 App is Ready!

The mobile app already has all API calls configured.
Once backend is set up, everything will work automatically!

**Files Location:**
```
Laravel Project/
├── routes/api.php (from backend_api_routes.php)
├── app/
│   ├── Http/Controllers/Api/
│   │   ├── AuthController.php
│   │   ├── FuelRequestController.php
│   │   ├── VehicleController.php
│   │   ├── DriverController.php
│   │   └── LocationController.php
│   └── Models/
│       └── FuelRequest.php
└── database/migrations/
    └── 2024_01_01_000001_create_fuel_requests_table.php
```
