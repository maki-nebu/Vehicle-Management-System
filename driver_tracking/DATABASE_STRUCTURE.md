# Database Structure for Driver Tracking App 🗄️

**Using Existing Database: `final1`**

This Flutter app connects to your existing vehicle management database.

---

## 📊 Your Current Database Structure

### **drivers** Table (Primary table for app)

| Column | Type | Null | Key | Default | Description |
|--------|------|------|-----|---------|-------------|
| `id` | bigint(20) unsigned | NO | PRI | NULL | Auto-increment primary key |
| `name` | varchar(255) | NO | | NULL | Driver's full name |
| `email` | varchar(191) | NO | UNI | NULL | Login email (unique) |
| `password` | varchar(255) | NO | | NULL | Hashed password (bcrypt) |
| `security_question_1` | varchar(255) | YES | | NULL | Security question 1 |
| `security_answer_1` | varchar(255) | YES | | NULL | Security answer 1 |
| `security_question_2` | varchar(255) | YES | | NULL | Security question 2 |
| `security_answer_2` | varchar(255) | YES | | NULL | Security answer 2 |
| `security_question_3` | varchar(255) | YES | | NULL | Security question 3 |
| `security_answer_3` | varchar(255) | YES | | NULL | Security answer 3 |
| `gender` | enum('Male','Female') | YES | | NULL | Driver gender |
| `phone_numbers` | longtext | YES | | NULL | Multiple phone numbers |
| `phone` | varchar(50) | YES | | NULL | Primary phone number |
| `license_number` | varchar(50) | YES | | NULL | Driver's license number |
| `license_category` | varchar(255) | NO | | 'public' | License category/type |
| `license_stage` | int(11) | NO | | 1 | License stage level |
| `profile_photo` | varchar(255) | YES | | NULL | Photo file path |
| `company_name` | varchar(255) | NO | | NULL | Company/organization name |
| `available` | tinyint(1) | NO | | 1 | Availability status (0=unavailable, 1=available) |
| `created_at` | timestamp | YES | | CURRENT_TIMESTAMP | Record creation time |
| `updated_at` | timestamp | YES | | CURRENT_TIMESTAMP | Last update time (auto-updates) |
| `image` | longblob | YES | | NULL | Profile image binary |
| `security_question` | varchar(255) | YES | | NULL | Legacy security question |
| `security_answer` | varchar(255) | YES | | NULL | Legacy security answer |
| `assigned_car_id` | bigint(20) unsigned | YES | MUL | NULL | Foreign key to cars table |

---

## 🔗 Related Tables (From your database)

### Other Tables Available:
- **cars** - Vehicle information
- **driver_locations** - GPS tracking data
- **admins** - Admin users
- **company_requests** - Company-related requests
- **complaints** - Complaint records
- **departments** - Department structure
- **employees** - Employee records

---

## 📱 Flutter App Field Mapping

The Flutter `UserModel` now matches your database exactly:

| Flutter Field | Database Column | Type |
|---------------|----------------|------|
| `id` | `id` | int |
| `name` | `name` | String |
| `email` | `email` | String |
| `phone` | `phone` | String? |
| `phoneNumbers` | `phone_numbers` | String? |
| `licenseNumber` | `license_number` | String? |
| `licenseCategory` | `license_category` | String? |
| `licenseStage` | `license_stage` | int? |
| `gender` | `gender` | String? |
| `companyName` | `company_name` | String? |
| `profilePhoto` | `profile_photo` | String? |
| `available` | `available` | bool |
| `assignedCarId` | `assigned_car_id` | int? |
| `token` | (API generated) | String? |

---

## 🔐 Sample Existing Drivers

From your database:

| ID | Name | Email | Vehicle |
|----|------|-------|---------|
| 1 | John | joni@gmail.com | - |
| 4 | barkon | bark@gmail.com | - |
| 5 | Makda Nebyu | mkk@gmail.com | - |
| 6 | dev | dev@gmail.com | - |
| 7 | nati | natl@gmail.com | - |
| 8 | mamo | driver@gmail.com | - |
| 10 | ayu | ayu@gmail.com | - |

---

## 🔄 Expected API Response Format

Your Laravel backend should return this format for login:

```json
{
  "id": 8,
  "name": "mamo",
  "email": "driver@gmail.com",
  "phone": "+251-XXX-XXXX",
  "phone_numbers": "0911234567, 0922345678",
  "license_number": "DL-12345",
  "license_category": "public",
  "license_stage": 1,
  "gender": "Male",
  "company_name": "Transport Company",
  "profile_photo": "photos/driver_8.jpg",
  "available": 1,
  "assigned_car_id": 5,
  "token": "1|AbCdEfGhIjKlMnOpQrStUvWxYz1234567890"
}
```

Or nested format:
```json
{
  "driver": {
    "id": 8,
    "name": "mamo",
    "email": "driver@gmail.com",
    ...
  },
  "token": "1|AbCdEfGhIjKlMnOpQrStUvWxYz1234567890"
}
```

---

## 🚀 Laravel Backend Example (AuthController)

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $driver = Driver::where('email', $request->email)->first();

        if (!$driver || !Hash::check($request->password, $driver->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Check if driver is available
        if (!$driver->available) {
            return response()->json([
                'message' => 'Driver account is currently unavailable'
            ], 403);
        }

        // Create API token
        $token = $driver->createToken('mobile-app')->plainTextToken;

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
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully']);
    }

    public function user(Request $request)
    {
        return response()->json($request->user());
    }
}
```

### Driver Model (app/Models/Driver.php)

```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Driver extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'drivers';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'phone_numbers',
        'license_number',
        'license_category',
        'license_stage',
        'gender',
        'company_name',
        'profile_photo',
        'available',
        'assigned_car_id',
    ];

    protected $hidden = [
        'password',
        'security_question_1',
        'security_answer_1',
        'security_question_2',
        'security_answer_2',
        'security_question_3',
        'security_answer_3',
        'security_question',
        'security_answer',
        'image',
    ];

    protected $casts = [
        'available' => 'boolean',
        'license_stage' => 'integer',
        'assigned_car_id' => 'integer',
    ];

    // Relationship with cars table
    public function assignedCar()
    {
        return $this->belongsTo(Car::class, 'assigned_car_id');
    }
}
```

---

## ✅ Setup Checklist

- [x] Database table: `drivers` exists
- [ ] Install Laravel Sanctum for API tokens
- [ ] Create API routes (`/api/login`, `/api/user`)
- [ ] Test login with existing driver (e.g., driver@gmail.com)
- [ ] Configure CORS for mobile app
- [ ] Start server: `php artisan serve --host=0.0.0.0 --port=8000`

---

## 🔮 Future Enhancements

With your database structure, you can add:

- **GPS Tracking** - Use `driver_locations` table
- **Vehicle Management** - Use `cars` table with `assigned_car_id` relationship
- **Trip Management** - Extend with trips/deliveries
- **Profile Photos** - Display `profile_photo` or `image` field
- **Availability Toggle** - Update `available` status in realtime

---

Need help setting up the Laravel API endpoints? Let me know! 🚀

---

## 📊 Database Tables

### 1. **users** (or **drivers**) Table

This is the main table for driver authentication and information.

#### Schema:

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | INT/BIGINT | PRIMARY KEY, AUTO_INCREMENT | Unique driver identifier |
| `name` | VARCHAR(255) | NOT NULL | Driver's full name |
| `email` | VARCHAR(255) | NOT NULL, UNIQUE | Login email (username) |
| `password` | VARCHAR(255) | NOT NULL | Hashed password (bcrypt) |
| `phone` | VARCHAR(20) | NULLABLE | Contact phone number |
| `license_number` | VARCHAR(50) | NULLABLE | Driver's license number |
| `vehicle_id` | VARCHAR(50) / INT | NULLABLE, FOREIGN KEY (optional) | Assigned vehicle identifier |
| `role` | VARCHAR(20) | DEFAULT 'driver' | User role (driver, admin, etc.) |
| `status` | ENUM | DEFAULT 'active' | active, inactive, suspended |
| `created_at` | TIMESTAMP | AUTO | Account creation date |
| `updated_at` | TIMESTAMP | AUTO | Last update timestamp |
| `email_verified_at` | TIMESTAMP | NULLABLE | Email verification timestamp |
| `remember_token` | VARCHAR(100) | NULLABLE | For "remember me" feature |

#### Indexes:
```sql
INDEX idx_email (email)
INDEX idx_license (license_number)
INDEX idx_vehicle (vehicle_id)
```

---

### 2. **personal_access_tokens** (Laravel Sanctum)

For API token-based authentication.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | BIGINT | PRIMARY KEY, AUTO_INCREMENT | Token ID |
| `tokenable_type` | VARCHAR(255) | NOT NULL | Model type (User/Driver) |
| `tokenable_id` | BIGINT | NOT NULL | User/Driver ID |
| `name` | VARCHAR(255) | NOT NULL | Token name/device |
| `token` | VARCHAR(64) | NOT NULL, UNIQUE | Hashed token |
| `abilities` | TEXT | NULLABLE | Token permissions |
| `last_used_at` | TIMESTAMP | NULLABLE | Last API call timestamp |
| `expires_at` | TIMESTAMP | NULLABLE | Token expiration |
| `created_at` | TIMESTAMP | AUTO | Token creation date |
| `updated_at` | TIMESTAMP | AUTO | Last update |

---

### 3. **vehicles** (Optional - for future features)

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | INT/BIGINT | PRIMARY KEY, AUTO_INCREMENT | Vehicle ID |
| `vehicle_number` | VARCHAR(50) | NOT NULL, UNIQUE | License plate / ID |
| `make` | VARCHAR(100) | NULLABLE | Vehicle manufacturer |
| `model` | VARCHAR(100) | NULLABLE | Vehicle model |
| `year` | INT | NULLABLE | Manufacturing year |
| `type` | VARCHAR(50) | NULLABLE | truck, van, car |
| `status` | ENUM | DEFAULT 'available' | available, in_use, maintenance |
| `current_driver_id` | INT | NULLABLE, FOREIGN KEY | Currently assigned driver |
| `created_at` | TIMESTAMP | AUTO | Record creation |
| `updated_at` | TIMESTAMP | AUTO | Last update |

---

### 4. **trips** (Future feature)

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | BIGINT | PRIMARY KEY, AUTO_INCREMENT | Trip ID |
| `driver_id` | INT | NOT NULL, FOREIGN KEY | Assigned driver |
| `vehicle_id` | INT | NOT NULL, FOREIGN KEY | Assigned vehicle |
| `start_location` | VARCHAR(255) | NULLABLE | Starting address |
| `end_location` | VARCHAR(255) | NULLABLE | Destination address |
| `start_time` | TIMESTAMP | NULLABLE | Trip start time |
| `end_time` | TIMESTAMP | NULLABLE | Trip end time |
| `status` | ENUM | DEFAULT 'pending' | pending, in_progress, completed, cancelled |
| `distance_km` | DECIMAL(10,2) | NULLABLE | Total distance |
| `created_at` | TIMESTAMP | AUTO | Trip creation |
| `updated_at` | TIMESTAMP | AUTO | Last update |

---

### 5. **gps_locations** (Future feature - for tracking)

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | BIGINT | PRIMARY KEY, AUTO_INCREMENT | Location ID |
| `trip_id` | BIGINT | NOT NULL, FOREIGN KEY | Related trip |
| `driver_id` | INT | NOT NULL, FOREIGN KEY | Driver |
| `latitude` | DECIMAL(10,8) | NOT NULL | GPS latitude |
| `longitude` | DECIMAL(11,8) | NOT NULL | GPS longitude |
| `speed` | DECIMAL(5,2) | NULLABLE | Speed in km/h |
| `heading` | DECIMAL(5,2) | NULLABLE | Compass direction |
| `accuracy` | DECIMAL(6,2) | NULLABLE | GPS accuracy in meters |
| `recorded_at` | TIMESTAMP | NOT NULL | Timestamp of location |
| `created_at` | TIMESTAMP | AUTO | DB insert time |

---

## 📝 SQL Migration Examples

### Laravel Migration - Users/Drivers Table

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone', 20)->nullable();
            $table->string('license_number', 50)->nullable();
            $table->string('vehicle_id', 50)->nullable();
            $table->string('role')->default('driver');
            $table->enum('status', ['active', 'inactive', 'suspended'])
                  ->default('active');
            $table->rememberToken();
            $table->timestamps();
            
            // Indexes
            $table->index('email');
            $table->index('license_number');
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};
```

### Raw SQL - Users Table

```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NULL,
    license_number VARCHAR(50) NULL,
    vehicle_id VARCHAR(50) NULL,
    role VARCHAR(20) DEFAULT 'driver',
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_license (license_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Laravel Sanctum Installation

```bash
# Install Sanctum
composer require laravel/sanctum

# Publish config
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# Run migrations
php artisan migrate
```

---

## 🔐 Sample Data (For Testing)

### Insert Test Driver

```sql
-- Password is 'password' (hashed with bcrypt)
INSERT INTO users (name, email, password, phone, license_number, vehicle_id, role, status, created_at, updated_at)
VALUES (
    'John Doe',
    'driver@example.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- bcrypt('password')
    '+1-555-0192',
    'DL-987654321',
    'TRUCK-104',
    'driver',
    'active',
    NOW(),
    NOW()
);

-- Additional test drivers
INSERT INTO users (name, email, password, phone, license_number, vehicle_id, role, status, created_at, updated_at)
VALUES 
    ('Jane Smith', 'jane.smith@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1-555-0193', 'DL-123456789', 'VAN-202', 'driver', 'active', NOW(), NOW()),
    ('Mike Johnson', 'mike@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1-555-0194', 'DL-555777999', 'TRUCK-105', 'driver', 'active', NOW(), NOW());
```

---

## 🔄 Expected API Response Format

### Login Response (`POST /api/login`)

The app expects one of these formats:

#### Format 1: Flat structure
```json
{
  "id": 1,
  "name": "John Doe",
  "email": "driver@example.com",
  "phone": "+1-555-0192",
  "license_number": "DL-987654321",
  "vehicle_id": "TRUCK-104",
  "token": "1|AbCdEfGhIjKlMnOpQrStUvWxYz1234567890"
}
```

#### Format 2: Nested structure
```json
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "driver@example.com",
    "phone": "+1-555-0192",
    "license_number": "DL-987654321",
    "vehicle_id": "TRUCK-104"
  },
  "token": "1|AbCdEfGhIjKlMnOpQrStUvWxYz1234567890",
  "message": "Login successful"
}
```

### Alternative Field Names Supported

The app is flexible and accepts these variations:

| App Field | Alternative Names Accepted |
|-----------|---------------------------|
| `phone` | `phone_number` |
| `license_number` | `driver_license` |
| `vehicle_id` | `assigned_vehicle` |
| `token` | `access_token` |

---

## 🚀 Laravel Backend Implementation Example

### User Model (app/Models/User.php)

```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'license_number',
        'vehicle_id',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
```

### Login Controller (app/Http/Controllers/AuthController.php)

```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Check if user is active
        if ($user->status !== 'active') {
            return response()->json([
                'message' => 'Account is not active'
            ], 403);
        }

        // Create token
        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'license_number' => $user->license_number,
            'vehicle_id' => $user->vehicle_id,
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully']);
    }

    public function user(Request $request)
    {
        return response()->json($request->user());
    }
}
```

### Routes (routes/api.php)

```php
<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::get('/health', fn() => response()->json(['status' => 'ok']));

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
```

---

## ✅ Database Setup Checklist

- [ ] Create `users` table with required fields
- [ ] Install Laravel Sanctum (or equivalent token auth)
- [ ] Create `personal_access_tokens` table
- [ ] Add test driver user with hashed password
- [ ] Set up API routes (`/api/login`, `/api/user`)
- [ ] Configure CORS for mobile app access
- [ ] Test login endpoint returns proper JSON format
- [ ] Verify token authentication works

---

## 🔮 Future Tables (For Enhancement)

When you add more features, you'll need:

- **trips** - Delivery/route assignments
- **gps_locations** - Real-time location tracking
- **vehicles** - Vehicle fleet management
- **deliveries** - Delivery details and proof
- **vehicle_inspections** - Pre-trip checklists
- **notifications** - Push notification logs

---

Need help setting up the database or backend? Let me know! 🚀
