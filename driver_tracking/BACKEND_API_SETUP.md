# 🔧 Setup Laravel Backend API for Login

Your backend needs API routes to handle login requests from the mobile app.

## Step 1: Create API Routes

**File Location:** `routes/api.php` in your Laravel project

**Open:** `C:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System\routes\api.php`

**Add this code at the top:**

```php
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Health check endpoint
Route::get('/health', function() {
    return response()->json([
        'status' => 'ok',
        'message' => 'Server is running',
        'time' => now()
    ]);
});

// Login endpoint
Route::post('/login', function(Request $request) {
    // Validate request
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // Find driver in database
    $driver = DB::table('drivers')
        ->where('email', $request->email)
        ->first();

    // Check if driver exists and password is correct
    if (!$driver || !Hash::check($request->password, $driver->password)) {
        return response()->json([
            'message' => 'Invalid email or password'
        ], 401);
    }

    // Return driver data
    return response()->json([
        'id' => $driver->id,
        'name' => $driver->name,
        'email' => $driver->email,
        'phone' => $driver->phone,
        'phone_numbers' => $driver->phone_numbers,
        'license_number' => $driver->license_number,
        'license_category' => $driver->license_category,
        'license_stage' => $driver->license_stage,
        'gender' => $driver->gender,
        'company_name' => $driver->company_name,
        'profile_photo' => $driver->profile_photo,
        'available' => $driver->available,
        'assigned_car_id' => $driver->assigned_car_id,
        'token' => 'token_' . $driver->id . '_' . time(),
    ], 200);
});
```

**Save the file!**

---

## Step 2: Clear Laravel Cache

Open Command Prompt in your Laravel project and run:

```cmd
cd "C:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"

php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

---

## Step 3: Restart Laravel Server

1. **Stop** the current server (close the command window or press Ctrl+C)
2. **Start** it again:
   ```cmd
   php artisan serve --host=0.0.0.0 --port=8000
   ```

---

## Step 4: Test Login from App

1. Open the app on your phone
2. Turn **OFF** Demo Mode
3. Enter a real driver email from your database:
   - Email: `driver@gmail.com` (or `ayu@gmail.com`, etc.)
   - Password: the actual password for that driver
4. Tap **"Sign In"**

---

## 🐛 Troubleshooting:

### If you get "Invalid email or password":
- Make sure the email exists in your `drivers` table
- Make sure the password is correct
- Check phpMyAdmin to verify the driver data

### If it still just loads and does nothing:
- Check the Laravel server terminal for error messages
- The terminal will show what went wrong

### To check if API is working:
Open phone browser and go to:
```
http://192.168.173.201:8000/api/health
```

Should show: `{"status":"ok","message":"Server is running"}`

---

## ✅ What This Does:

- Creates `/api/health` endpoint for testing connection
- Creates `/api/login` endpoint for driver authentication
- Checks email and password against your `drivers` table
- Returns driver data to the app when login succeeds

---

**Add this code to routes/api.php and restart the server!** 🚀
