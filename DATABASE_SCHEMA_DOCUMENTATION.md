# Database Schema Documentation

## Overview
This document describes the database schema for the Vehicle Management System's service requests, maintenance records, and accident reporting features.

---

## Table of Contents
1. [Vehicle Service Requests](#1-vehicle-service-requests)
2. [Vehicle Maintenance Records](#2-vehicle-maintenance-records)
3. [Vehicle Accident Reports](#3-vehicle-accident-reports)
4. [Relationships](#relationships)
5. [Running Migrations](#running-migrations)
6. [Model Usage Examples](#model-usage-examples)

---

## 1. Vehicle Service Requests

### Table: `vehicle_service_requests`

**Purpose:** Stores service requests submitted by drivers when they notice problems with their vehicles.

### Columns

#### A. Vehicle Information
| Column | Type | Description |
|--------|------|-------------|
| `vehicle_plate_number` | VARCHAR(255) | Vehicle's license plate number |
| `vehicle_model` | VARCHAR(255) | Vehicle make and model |
| `driver_id` | UNSIGNEDBIGINT | Foreign key to drivers table |
| `driver_name` | VARCHAR(255) | Driver's full name |

#### B. Service Information
| Column | Type | Description |
|--------|------|-------------|
| `service_category` | VARCHAR(255) | Type of service needed (Engine, Brakes, etc.) |
| `problem_description` | TEXT | Detailed description of the problem |
| `request_date` | DATE | When the request was made |
| `priority` | ENUM | Normal, Urgent, Critical |

#### C. Supporting Information
| Column | Type | Description |
|--------|------|-------------|
| `current_mileage` | INTEGER | Vehicle's current odometer reading |
| `photo_path` | VARCHAR(255) | Path to uploaded problem photo |
| `additional_comments` | TEXT | Optional additional information |

#### Status & Tracking
| Column | Type | Description |
|--------|------|-------------|
| `status` | ENUM | Pending, Approved, Rejected, In Progress, Completed |
| `reviewed_by` | UNSIGNEDBIGINT | Vehicle manager who reviewed |
| `reviewed_at` | TIMESTAMP | When review occurred |
| `review_notes` | TEXT | Manager's review notes |
| `rejection_reason` | TEXT | Reason if rejected |

#### Scheduled Service Details
| Column | Type | Description |
|--------|------|-------------|
| `scheduled_date` | DATE | When service is scheduled |
| `assigned_mechanic` | VARCHAR(255) | Mechanic assigned to work |
| `service_provider` | VARCHAR(255) | Garage/service center |

#### Completion Details
| Column | Type | Description |
|--------|------|-------------|
| `completion_date` | DATE | When service was completed |
| `actual_cost` | DECIMAL(10,2) | Final cost of service |
| `work_completed` | TEXT | Description of work done |

#### System Columns
| Column | Type | Description |
|--------|------|-------------|
| `id` | BIGINT | Primary key |
| `created_at` | TIMESTAMP | Record creation time |
| `updated_at` | TIMESTAMP | Last update time |
| `deleted_at` | TIMESTAMP | Soft delete timestamp |

### Indexes
- `driver_id`
- `vehicle_plate_number`
- `status`
- `request_date`
- `priority`

### Model: `VehicleServiceRequest`

#### Key Methods
```php
approve($reviewerId, $notes = null)
reject($reviewerId, $reason)
schedule($date, $mechanic, $provider = null)
markInProgress()
markCompleted($completionDate, $cost, $workDone)
```

#### Scopes
```php
pending()
approved()
completed()
highPriority()
recent()
```

#### Accessors
```php
status_color
priority_color
is_critical
is_pending
```

---

## 2. Vehicle Maintenance Records

### Table: `vehicle_maintenance_records`

**Purpose:** Records all maintenance work performed on vehicles, including costs and schedules.

### Columns

#### A. Vehicle Information
| Column | Type | Description |
|--------|------|-------------|
| `vehicle_plate_number` | VARCHAR(255) | Vehicle's license plate |
| `vehicle_model` | VARCHAR(255) | Vehicle make and model |
| `current_mileage` | INTEGER | Odometer reading at service |

#### B. Maintenance Details
| Column | Type | Description |
|--------|------|-------------|
| `maintenance_type` | ENUM | Preventive, Corrective, Emergency, Scheduled |
| `maintenance_category` | ENUM | Engine, Brakes, Electrical, etc. (10 categories) |
| `work_description` | TEXT | Detailed description of work performed |

#### C. Maintenance Cost
| Column | Type | Description |
|--------|------|-------------|
| `service_provider` | VARCHAR(255) | Garage or service center name |
| `spare_parts_cost` | DECIMAL(10,2) | Cost of parts |
| `labour_cost` | DECIMAL(10,2) | Labor charges |
| `other_expenses` | DECIMAL(10,2) | Additional costs |
| `total_cost` | DECIMAL(10,2) | **Auto-calculated** total |

#### D. Maintenance Dates
| Column | Type | Description |
|--------|------|-------------|
| `service_start_date` | DATE | When service began |
| `completion_date` | DATE | When service was completed |
| `next_maintenance_date` | DATE | Scheduled next service date |
| `maintenance_status` | ENUM | Scheduled, In Progress, Completed |

#### E. Documents
| Column | Type | Description |
|--------|------|-------------|
| `document_paths` | JSON | Array of file paths (invoices, receipts) |

#### Additional Tracking
| Column | Type | Description |
|--------|------|-------------|
| `created_by` | UNSIGNEDBIGINT | Vehicle manager who created record |
| `service_request_id` | UNSIGNEDBIGINT | Link to originating service request |
| `notes` | TEXT | Additional notes |

#### System Columns
| Column | Type | Description |
|--------|------|-------------|
| `id` | BIGINT | Primary key |
| `created_at` | TIMESTAMP | Record creation time |
| `updated_at` | TIMESTAMP | Last update time |
| `deleted_at` | TIMESTAMP | Soft delete timestamp |

### Indexes
- `vehicle_plate_number`
- `maintenance_type`
- `maintenance_status`
- `service_start_date`
- `completion_date`
- `next_maintenance_date`

### Model: `VehicleMaintenanceRecord`

#### Key Features
- **Auto-calculates `total_cost`** when saving
- Stores multiple documents as JSON array
- Tracks service history per vehicle

#### Methods
```php
markCompleted()
markInProgress()
addDocument($path)
removeDocument($path)
```

#### Scopes
```php
completed()
inProgress()
scheduled()
recent()
byVehicle($plateNumber)
dueForService() // Returns records with next service within 7 days
```

#### Accessors
```php
status_color
is_completed
formatted_total_cost
has_documents
```

---

## 3. Vehicle Accident Reports

### Table: `vehicle_accident_reports`

**Purpose:** Comprehensive accident reporting with investigation tracking and insurance management.

### Columns

#### A. Vehicle and Driver Information
| Column | Type | Description |
|--------|------|-------------|
| `vehicle_plate_number` | VARCHAR(255) | Vehicle's license plate |
| `vehicle_model` | VARCHAR(255) | Vehicle make and model |
| `driver_id` | UNSIGNEDBIGINT | Foreign key to drivers |
| `driver_name` | VARCHAR(255) | Driver's full name |
| `trip_reference_number` | VARCHAR(255) | Associated trip ID |

#### B. Accident Information
| Column | Type | Description |
|--------|------|-------------|
| `accident_date` | DATE | Date of accident |
| `accident_time` | TIME | Time of accident |
| `accident_location` | TEXT | Exact location description |
| `accident_type` | ENUM | 7 types (collision, rollover, etc.) |
| `accident_description` | TEXT | Detailed description |

#### C. Damage and Safety Information
| Column | Type | Description |
|--------|------|-------------|
| `vehicle_damage_level` | ENUM | 5 levels (No damage to Severe) |
| `vehicle_safe_to_drive` | ENUM | Yes, No, Not sure |
| `other_vehicles_involved` | ENUM | Yes, No |
| `other_vehicles_details` | TEXT | Details of other vehicles |

#### D. Supporting Documents
| Column | Type | Description |
|--------|------|-------------|
| `accident_photo_paths` | JSON | Array of accident photo paths |
| `document_paths` | JSON | Array of document paths |

#### Investigation & Follow-up
| Column | Type | Description |
|--------|------|-------------|
| `investigation_status` | ENUM | 5 statuses (Reported to Closed) |
| `investigated_by` | UNSIGNEDBIGINT | Vehicle manager assigned |
| `investigation_notes` | TEXT | Investigation findings |
| `investigation_started_at` | TIMESTAMP | Investigation start |
| `investigation_completed_at` | TIMESTAMP | Investigation completion |

#### Insurance & Repair
| Column | Type | Description |
|--------|------|-------------|
| `insurance_claim_filed` | BOOLEAN | Whether claim was filed |
| `insurance_claim_number` | VARCHAR(255) | Claim reference number |
| `estimated_repair_cost` | DECIMAL(10,2) | Initial cost estimate |
| `actual_repair_cost` | DECIMAL(10,2) | Final repair cost |
| `repair_status` | ENUM | Not Required, Pending, In Progress, Completed |

#### Police Report
| Column | Type | Description |
|--------|------|-------------|
| `police_report_filed` | BOOLEAN | Whether police report exists |
| `police_report_number` | VARCHAR(255) | Police report reference |
| `police_notes` | TEXT | Police report details |

#### Injuries & Medical
| Column | Type | Description |
|--------|------|-------------|
| `injuries_reported` | BOOLEAN | Whether injuries occurred |
| `injury_details` | TEXT | Description of injuries |
| `medical_attention_required` | BOOLEAN | Whether medical care needed |

#### Vehicle Status After Accident
| Column | Type | Description |
|--------|------|-------------|
| `vehicle_status_after_accident` | ENUM | Operational, Limited, Non-Operational, Total Loss |

#### Final Resolution
| Column | Type | Description |
|--------|------|-------------|
| `resolution_notes` | TEXT | Final resolution details |
| `resolved_date` | DATE | When case was closed |

#### System Columns
| Column | Type | Description |
|--------|------|-------------|
| `id` | BIGINT | Primary key |
| `created_at` | TIMESTAMP | Record creation time |
| `updated_at` | TIMESTAMP | Last update time |
| `deleted_at` | TIMESTAMP | Soft delete timestamp |

### Indexes
- `driver_id`
- `vehicle_plate_number`
- `accident_date`
- `investigation_status`
- `vehicle_safe_to_drive`
- `repair_status`

### Model: `VehicleAccidentReport`

#### Methods
```php
startInvestigation($investigatorId)
completeInvestigation($notes)
resolve($resolutionNotes)
fileInsuranceClaim($claimNumber)
addPhoto($path)
addDocument($path)
updateRepairStatus($status, $actualCost = null)
```

#### Scopes
```php
reported()
underInvestigation()
resolved()
recent()
withInjuries()
criticalDamage()
unsafeToDrive()
```

#### Accessors
```php
investigation_status_color
severity_level // Auto-calculated from damage level
severity_color
has_photos
has_documents
is_under_investigation
is_resolved
has_insurance_claim
```

---

## Relationships

### VehicleServiceRequest
```php
// Belongs To
driver() -> Driver
reviewer() -> VehicleManager

// Has One
maintenanceRecord() -> VehicleMaintenanceRecord
```

### VehicleMaintenanceRecord
```php
// Belongs To
creator() -> VehicleManager
serviceRequest() -> VehicleServiceRequest
```

### VehicleAccidentReport
```php
// Belongs To
driver() -> Driver
investigator() -> VehicleManager
```

---

## Running Migrations

### Step 1: Navigate to project directory
```bash
cd "c:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"
```

### Step 2: Run migrations
```bash
php artisan migrate
```

### Step 3: Verify tables created
```bash
php artisan migrate:status
```

### Step 4 (Optional): Create seed data
```bash
php artisan db:seed
```

### Rollback (if needed)
```bash
php artisan migrate:rollback --step=3
```

### Fresh migration (caution: deletes all data)
```bash
php artisan migrate:fresh
```

---

## Model Usage Examples

### 1. Creating a Service Request

```php
use App\Models\VehicleServiceRequest;

$request = VehicleServiceRequest::create([
    'vehicle_plate_number' => 'ABC-1234',
    'vehicle_model' => 'Toyota Corolla',
    'driver_id' => 1,
    'driver_name' => 'John Doe',
    'service_category' => 'Engine Problem',
    'problem_description' => 'Engine making unusual noise',
    'request_date' => now(),
    'priority' => 'Urgent',
    'current_mileage' => 125000,
    'photo_path' => 'uploads/service_photos/abc123.jpg',
    'additional_comments' => 'Started yesterday',
]);
```

### 2. Approving a Service Request

```php
$request = VehicleServiceRequest::find(1);
$request->approve(
    reviewerId: auth()->id(),
    notes: 'Approved for immediate service'
);

// Or schedule it
$request->schedule(
    date: '2024-02-15',
    mechanic: 'Mike Smith',
    provider: 'City Auto Repair'
);
```

### 3. Creating a Maintenance Record

```php
use App\Models\VehicleMaintenanceRecord;

$maintenance = VehicleMaintenanceRecord::create([
    'vehicle_plate_number' => 'ABC-1234',
    'vehicle_model' => 'Toyota Corolla',
    'current_mileage' => 125500,
    'maintenance_type' => 'Preventive Maintenance',
    'maintenance_category' => 'Engine',
    'work_description' => 'Oil change and filter replacement',
    'service_provider' => 'City Auto Repair',
    'spare_parts_cost' => 2500.00,
    'labour_cost' => 1500.00,
    'other_expenses' => 500.00,
    // total_cost is auto-calculated
    'service_start_date' => '2024-02-15',
    'completion_date' => '2024-02-15',
    'next_maintenance_date' => '2024-05-15',
    'maintenance_status' => 'Completed',
    'created_by' => auth()->id(),
    'service_request_id' => 1, // Link to original request
]);
```

### 4. Creating an Accident Report

```php
use App\Models\VehicleAccidentReport;

$accident = VehicleAccidentReport::create([
    'vehicle_plate_number' => 'ABC-1234',
    'vehicle_model' => 'Toyota Corolla',
    'driver_id' => 1,
    'driver_name' => 'John Doe',
    'trip_reference_number' => 'TRIP-2024-001',
    'accident_date' => '2024-02-10',
    'accident_time' => '14:30:00',
    'accident_location' => 'Main Street, City Center',
    'accident_type' => 'Collision with another vehicle',
    'accident_description' => 'Rear-ended at traffic light',
    'vehicle_damage_level' => 'Minor damage (scratches, dents)',
    'vehicle_safe_to_drive' => 'Yes',
    'other_vehicles_involved' => 'Yes',
    'other_vehicles_details' => 'Red sedan, plate XYZ-5678',
    'accident_photo_paths' => ['photos/acc1.jpg', 'photos/acc2.jpg'],
    'document_paths' => ['docs/police_report.pdf'],
]);

// Start investigation
$accident->startInvestigation(investigatorId: auth()->id());

// File insurance claim
$accident->fileInsuranceClaim('INS-2024-12345');

// Complete investigation
$accident->completeInvestigation('Minor accident, no major concerns');

// Resolve
$accident->resolve('Repairs completed, insurance settled');
```

### 5. Querying Records

```php
// Get all pending service requests
$pending = VehicleServiceRequest::pending()->get();

// Get high priority requests
$critical = VehicleServiceRequest::highPriority()->recent()->get();

// Get completed maintenance for a vehicle
$history = VehicleMaintenanceRecord::completed()
    ->byVehicle('ABC-1234')
    ->recent()
    ->get();

// Get vehicles due for service in next 7 days
$dueForService = VehicleMaintenanceRecord::dueForService()->get();

// Get accidents under investigation
$investigations = VehicleAccidentReport::underInvestigation()->get();

// Get accidents with injuries
$withInjuries = VehicleAccidentReport::withInjuries()->recent()->get();

// Get critical damage accidents
$critical = VehicleAccidentReport::criticalDamage()->get();
```

### 6. Working with Documents

```php
// Add document to maintenance record
$maintenance = VehicleMaintenanceRecord::find(1);
$maintenance->addDocument('invoices/inv_001.pdf');

// Add photos to accident report
$accident = VehicleAccidentReport::find(1);
$accident->addPhoto('accidents/photo1.jpg');
$accident->addPhoto('accidents/photo2.jpg');
$accident->addDocument('accidents/police_report.pdf');

// Check if has documents
if ($maintenance->has_documents) {
    // Display documents
}

if ($accident->has_photos) {
    // Display photos
}
```

---

## Important Notes

### Auto-Calculations
- `VehicleMaintenanceRecord`: `total_cost` is automatically calculated from parts + labour + other expenses
- `VehicleAccidentReport`: `severity_level` is automatically derived from `vehicle_damage_level`

### Soft Deletes
All models use soft deletes. Records are never permanently deleted, only marked as deleted with `deleted_at` timestamp.

### JSON Columns
- `document_paths` and `accident_photo_paths` are stored as JSON arrays
- Use Laravel's array casting to work with them seamlessly

### Enums
Ensure your forms match the ENUM values exactly, or validation will fail.

### Timestamps
- All models automatically track `created_at` and `updated_at`
- Investigation and review timestamps are manually set

### Foreign Keys
Foreign key relationships are commented out in migrations. Uncomment and adjust table names according to your existing schema.

---

## Next Steps

1. **Run migrations** to create tables
2. **Test models** in Tinker:
   ```bash
   php artisan tinker
   ```
3. **Create API endpoints** for mobile app
4. **Set up file upload** handling
5. **Configure foreign keys** based on your existing schema
6. **Create seeders** for testing
7. **Add validation rules** in controllers
8. **Set up notifications** for status changes

---

## Support

For questions or issues with the database schema:
- Review this documentation
- Check model methods and scopes
- Test queries in Tinker
- Review migration files for exact column definitions
