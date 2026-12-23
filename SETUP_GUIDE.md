# Setup Guide - Vehicle Service & Maintenance System

## ✅ What's Been Implemented

### Mobile App (Flutter)
- ✅ Vehicle Service Request Form (with improved CSS)
- ✅ Accident Report Form
- ✅ Service & Maintenance tracking
- ✅ All forms with government branding

### Web App (Laravel)
- ✅ Service Request management
- ✅ Maintenance Record form
- ✅ Accident Information tracking
- ✅ 3 Database migrations created
- ✅ 3 Eloquent models created
- ✅ Routes configured
- ✅ Controllers ready

---

## 🚀 Quick Setup Instructions

### Step 1: Run Database Migrations

```bash
cd "c:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"

# Run migrations
php artisan migrate

# Verify
php artisan migrate:status
```

### Step 2: Verify Tables Created

The following tables should now exist:
- ✅ `vehicle_service_requests`
- ✅ `vehicle_maintenance_records`
- ✅ `vehicle_accident_reports`

### Step 3: Test Models in Tinker

```bash
php artisan tinker
```

```php
// Test creating a service request
$request = \App\Models\VehicleServiceRequest::create([
    'vehicle_plate_number' => 'TEST-123',
    'vehicle_model' => 'Test Vehicle',
    'driver_id' => 1,
    'driver_name' => 'Test Driver',
    'service_category' => 'Engine Problem',
    'problem_description' => 'Test problem',
    'request_date' => now(),
    'priority' => 'Normal',
    'current_mileage' => 10000,
]);

echo "Service Request Created: " . $request->id;
```

---

## 📊 Database Schema Summary

### 1. vehicle_service_requests
**Purpose:** Driver submits service request → Vehicle Manager reviews

**Key Fields:**
- Vehicle info, driver info
- Service category, problem description
- Priority (Normal/Urgent/Critical)
- Status (Pending/Approved/Rejected/In Progress/Completed)
- Current mileage, photo
- Review tracking, scheduling

**Status Workflow:**
1. Driver submits → **Pending**
2. Manager reviews → **Approved** or **Rejected**
3. Work begins → **In Progress**
4. Work done → **Completed**

### 2. vehicle_maintenance_records
**Purpose:** Vehicle Manager records maintenance work performed

**Key Fields:**
- Vehicle info, mileage
- Maintenance type (Preventive/Corrective/Emergency/Scheduled)
- Category (Engine/Brakes/Electrical/etc.)
- Costs (auto-calculates total):
  - Spare parts cost
  - Labour cost
  - Other expenses
  - **Total cost (auto)**
- Service dates, next maintenance date
- Documents (JSON array)

**Cost Auto-Calculation:**
```php
total_cost = spare_parts_cost + labour_cost + other_expenses
```

### 3. vehicle_accident_reports
**Purpose:** Driver reports accident → Manager investigates

**Key Fields:**
- Vehicle info, driver info, trip reference
- Accident details (date, time, location, type)
- Damage level (5 levels)
- Safety status (safe to drive?)
- Other vehicles involved
- Investigation tracking
- Insurance claim management
- Police report details
- Injury tracking
- Repair status
- Photos & documents (JSON arrays)

**Investigation Workflow:**
1. Driver reports → **Reported**
2. Manager starts → **Under Investigation**
3. Investigation done → **Investigation Completed**
4. Case closed → **Resolved**

---

## 🔗 Integration Points

### Mobile App → Web App Flow

#### Service Request:
```
1. Driver fills form in mobile app
2. POST /api/service-requests
3. Creates VehicleServiceRequest record (status: Pending)
4. Vehicle Manager sees in web dashboard
5. Manager approves/rejects via web
6. Mobile app receives notification
```

#### Accident Report:
```
1. Driver fills accident form in mobile app
2. POST /api/accident-reports  
3. Creates VehicleAccidentReport record
4. Vehicle Manager investigates via web
5. Updates investigation status
6. Mobile app shows current status
```

---

## 📁 File Locations

### Database Files
```
database/migrations/
├── 2024_01_01_000001_create_vehicle_service_requests_table.php
├── 2024_01_01_000002_create_vehicle_maintenance_records_table.php
└── 2024_01_01_000003_create_vehicle_accident_reports_table.php

app/Models/
├── VehicleServiceRequest.php
├── VehicleMaintenanceRecord.php
└── VehicleAccidentReport.php
```

### View Files
```
resources/views/vehicle_manager/
├── service/
│   ├── index.blade.php (Service Requests)
│   └── create.blade.php
├── maintenance/
│   ├── index.blade.php
│   └── create.blade.php (Maintenance Form)
└── accident/
    ├── index.blade.php
    └── create.blade.php
```

### Mobile App Files
```
lib/screens/
├── vehicle_service_request_screen.dart (NEW - Improved CSS)
├── accident_report_form_screen.dart (NEW)
├── service_request_screen.dart (500km tracking)
└── accident_screen.dart (List view)
```

---

## 🎨 CSS Improvements Applied

### Vehicle Service Request Form
✅ **Section headers** now have dark gradient background
✅ **Field labels** separated from input fields
✅ **Improved spacing** and padding
✅ **Better borders** and shadows
✅ **Centered app bar** title
✅ **Professional card styling**

---

## 📋 Required Next Steps

### 1. Configure Foreign Keys (Optional but Recommended)

Edit migration files and uncomment foreign key lines:

```php
// In vehicle_service_requests migration
$table->foreign('driver_id')
      ->references('id')
      ->on('drivers')
      ->onDelete('cascade');

$table->foreign('reviewed_by')
      ->references('id')
      ->on('vehicle_managers')
      ->onDelete('set null');
```

Adjust table names (`drivers`, `vehicle_managers`) to match your existing schema.

### 2. Create API Endpoints

Create API controllers for mobile app:

```bash
php artisan make:controller Api/ServiceRequestController
php artisan make:controller Api/MaintenanceController
php artisan make:controller Api/AccidentController
```

Add routes in `routes/api.php`:

```php
Route::middleware('auth:sanctum')->group(function () {
    // Service Requests
    Route::post('/service-requests', [ServiceRequestController::class, 'store']);
    Route::get('/service-requests', [ServiceRequestController::class, 'index']);
    Route::get('/service-requests/{id}', [ServiceRequestController::class, 'show']);
    
    // Accidents
    Route::post('/accident-reports', [AccidentController::class, 'store']);
    Route::get('/accident-reports', [AccidentController::class, 'index']);
    
    // Maintenance History
    Route::get('/maintenance-records', [MaintenanceController::class, 'index']);
});
```

### 3. Set Up File Upload

Configure storage in `config/filesystems.php`:

```php
'disks' => [
    'service_photos' => [
        'driver' => 'local',
        'root' => storage_path('app/public/service_photos'),
        'url' => env('APP_URL').'/storage/service_photos',
        'visibility' => 'public',
    ],
    'accident_photos' => [
        'driver' => 'local',
        'root' => storage_path('app/public/accident_photos'),
        'url' => env('APP_URL').'/storage/accident_photos',
        'visibility' => 'public',
    ],
],
```

Create symlink:
```bash
php artisan storage:link
```

### 4. Add Notifications

Create notification classes:

```bash
php artisan make:notification ServiceRequestApproved
php artisan make:notification AccidentReportReceived
```

### 5. Create Seeders (Optional)

```bash
php artisan make:seeder ServiceRequestSeeder
php artisan make:seeder MaintenanceRecordSeeder
php artisan make:seeder AccidentReportSeeder
```

---

## 🧪 Testing Checklist

### Database
- [ ] Migrations run successfully
- [ ] Tables created with correct columns
- [ ] Indexes created
- [ ] Can create records via Tinker

### Web Interface
- [ ] Service requests page loads
- [ ] Maintenance form loads
- [ ] Can submit maintenance record
- [ ] Cost calculation works
- [ ] File upload works
- [ ] Accident report form loads

### Mobile App
- [ ] Service request form displays correctly
- [ ] All fields validate properly
- [ ] Can submit form (even without API)
- [ ] Success dialog appears
- [ ] Accident form opens from list
- [ ] Photo upload button triggers

### Model Methods
- [ ] `approve()` changes status
- [ ] `reject()` saves reason
- [ ] `schedule()` sets date
- [ ] `markCompleted()` updates status
- [ ] Scopes return correct records
- [ ] Accessors work properly

---

## 🔧 Troubleshooting

### Migration Errors

**Problem:** Table already exists
```bash
# Solution: Rollback first
php artisan migrate:rollback --step=3
php artisan migrate
```

**Problem:** Foreign key constraint fails
```bash
# Solution: Comment out foreign keys temporarily
# Edit migration file, comment out foreign key lines
# Run migration
# Add foreign keys later via separate migration
```

### Model Not Found

**Problem:** Class not found
```bash
# Solution: Clear and regenerate autoload
composer dump-autoload
php artisan clear-compiled
php artisan optimize
```

### Cost Not Calculating

**Problem:** Total cost stays zero
```php
// Ensure the boot() method is in VehicleMaintenanceRecord model
// It auto-calculates on save
```

---

## 📚 Documentation References

- **Full Schema Details:** `DATABASE_SCHEMA_DOCUMENTATION.md`
- **Implementation Summary:** `COMPREHENSIVE_FORMS_IMPLEMENTATION.md`
- **Service System Details:** `SERVICE_MAINTENANCE_SYSTEM.md`

---

## ✅ Verification Commands

```bash
# Check if tables exist
php artisan tinker
Schema::hasTable('vehicle_service_requests')
Schema::hasTable('vehicle_maintenance_records')
Schema::hasTable('vehicle_accident_reports')

# Count records
\App\Models\VehicleServiceRequest::count()
\App\Models\VehicleMaintenanceRecord::count()
\App\Models\VehicleAccidentReport::count()

# Test a scope
\App\Models\VehicleServiceRequest::pending()->count()
```

---

## 🎯 Success Criteria

Your system is ready when:

✅ All 3 migrations run successfully  
✅ All 3 models work in Tinker  
✅ Web forms load and submit  
✅ Mobile forms display correctly  
✅ Cost calculation works in maintenance form  
✅ Status workflows understood  
✅ File structure documented  

---

## 📞 Need Help?

1. Check `DATABASE_SCHEMA_DOCUMENTATION.md` for model usage
2. Review migration files for column details
3. Test in Tinker before building UI
4. Verify routes are registered: `php artisan route:list | grep service`

---

**Status:** ✅ Database Ready | ⏳ API Pending | ⏳ Testing Needed

**Next:** Run migrations and create API endpoints!
