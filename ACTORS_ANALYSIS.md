# VMS: Complete Actors Analysis

## Summary: 9 Main Actors in the System

The Vehicle Management System has **9 distinct actor types**, each with specific roles, permissions, and responsibilities.

---

## 1. 🦸 SUPER ADMIN
**Model**: `App\Models\SuperAdmin`  
**Guard**: `super_admin`  
**Scope**: Global (Platform-level)  
**Table**: `super_admins`

### Responsibilities
- Manage all companies and their data
- Configure global AI settings and thresholds
- Monitor system-wide analytics and reports
- Manage platform settings and configurations
- Access all company data across the platform

### Key Attributes
- `id`, `name`, `email`, `password`
- No `company_name` (global access)

### Permissions
- View all companies
- Configure AI thresholds (fuel anomaly, health scoring)
- Access all reports and analytics
- Manage system settings
- View audit logs

### Routes
- `/super-admin/dashboard`
- `/super-admin/settings`
- `/super-admin/reports`

---

## 2. 👔 ADMIN (Company Admin)
**Model**: `App\Models\Admin`  
**Guard**: `admin`  
**Scope**: Company-level  
**Table**: `admins`

### Responsibilities
- Manage company operations
- Oversee all departments and employees
- Configure company-specific settings
- Manage user accounts within the company
- Generate company reports

### Key Attributes
- `id`, `name`, `email`, `password`, `company_name`
- Scoped to single company

### Permissions
- Manage employees, drivers, vehicles
- Configure company branding (logo, colors, social links)
- View company-wide reports
- Manage departments
- Create and manage fuel actors

### Routes
- `/admin/dashboard`
- `/admin/employees`
- `/admin/vehicles`
- `/admin/settings`

---

## 3. 🚗 VEHICLE MANAGER
**Model**: `App\Models\VehicleManager`  
**Guard**: `vehicle_manager`  
**Scope**: Company-level  
**Table**: `vehicle_managers`

### Responsibilities
- Manage vehicle fleet operations
- Process vehicle requests
- Assign vehicles and drivers to trips
- Track active trips
- Monitor vehicle availability

### Key Attributes
- `id`, `name`, `email`, `password`, `company_name`
- Scoped to single company

### Permissions
- View all vehicle requests
- Approve/reject vehicle requests
- Assign vehicles and drivers
- Start/end trips
- Track trip progress
- View vehicle status and availability
- Generate vehicle reports

### Key Operations
- `VehicleRequestController@approve()` - Assign vehicle + driver
- `VehicleRequestController@startTrip()` - Begin trip with initial fuel
- `VehicleRequestController@endTrip()` - Complete trip and free resources
- `VehicleRequestController@activeTrips()` - View ongoing trips

### Routes
- `/vehicle-manager/requests`
- `/vehicle-manager/active-trips`
- `/vehicle-manager/track-trip/{id}`

---

## 4. ⛽ FUEL ACTOR
**Model**: `App\Models\FuelActor`  
**Guard**: `fuel_actor`  
**Scope**: Company-level  
**Table**: `fuel_actors`

### Responsibilities
- Manage fuel distribution
- Process fuel requests from drivers
- Approve fuel card pickups
- Track fuel consumption
- Monitor fuel anomalies

### Key Attributes
- `id`, `name`, `email`, `password`, `employee_id`, `company_name`
- Scoped to single company
- Linked to an Employee record

### Permissions
- View fuel requests
- Approve/reject fuel requests
- Manage fuel card pickups
- View fuel consumption reports
- Track fuel anomalies
- Generate fuel reports

### Key Operations
- Process fuel requests with consumption tracking
- Detect anomalies (theft/leaks)
- Approve fuel card distribution
- Upload fuel receipts

### Routes
- `/fuel-actor/fuel-requests`
- `/fuel-actor/fuel-cards`
- `/fuel-actor/reports`

---

## 5. 👨‍💼 DIRECTOR
**Model**: `App\Models\Director`  
**Guard**: `director`  
**Scope**: Company-level  
**Table**: `directors`

### Responsibilities
- Executive oversight of operations
- Approve high-level requests
- Authorize fuel card pickups
- Review reports and analytics
- Make strategic decisions

### Key Attributes
- `id`, `name`, `email`, `password`, `company_name`
- Scoped to single company

### Permissions
- Approve vehicle requests (final approval)
- Approve fuel card pickups
- View all reports
- Access analytics dashboard
- Manage directors and admins

### Key Operations
- Final approval in vehicle request workflow
- Authorize fuel card distribution
- Review complaint reports
- Access executive dashboard

### Routes
- `/director/dashboard`
- `/director/requests`
- `/director/fuel-cards`
- `/director/reports`

---

## 6. 👨‍💼 DEPARTMENT HEAD
**Model**: `App\Models\DepartmentHead`  
**Guard**: `department_head`  
**Scope**: Company-level (Department-scoped)  
**Table**: `department_heads`

### Responsibilities
- Manage department operations
- Approve employee vehicle requests
- Oversee department employees
- Submit complaints
- Review department reports

### Key Attributes
- `id`, `name`, `email`, `password`, `department_id`, `company_name`
- Scoped to single company and department

### Permissions
- Approve vehicle requests from their department
- View department employees
- Submit complaints
- View department reports
- Manage department settings

### Key Operations
- Approve vehicle requests (first approval level)
- Route requests to Director
- Submit complaints about vehicles/drivers
- Access department dashboard

### Routes
- `/department/dashboard`
- `/department/requests`
- `/department/employees`
- `/department/complaints`

---

## 7. 👨‍💻 EMPLOYEE
**Model**: `App\Models\Employee`  
**Guard**: `employee`  
**Scope**: Company-level (Department-scoped)  
**Table**: `employees`

### Responsibilities
- Request vehicles for business trips
- Submit complaints
- View their own requests
- Track trip status
- Provide feedback

### Key Attributes
- `id`, `name`, `email`, `password`, `department_id`, `company_name`
- Scoped to single company and department

### Permissions
- Submit vehicle requests
- View their own requests
- Submit complaints
- View notifications
- Access employee dashboard

### Key Operations
- Create vehicle requests
- Submit complaints about vehicles/drivers
- View request status
- Receive notifications on request approval/rejection

### Routes
- `/employee/dashboard`
- `/employee/requests`
- `/employee/complaints`
- `/employee/notifications`

---

## 8. 🚗 DRIVER
**Model**: `App\Models\Driver`  
**Guard**: `driver`  
**Scope**: Company-level  
**Table**: `drivers`

### Responsibilities
- Operate assigned vehicles
- Submit fuel requests
- Report vehicle issues
- Track trip details
- Maintain vehicle logs

### Key Attributes
- `id`, `name`, `email`, `password`, `company_name`
- `license_number`, `license_category`, `license_stage`
- `available` (boolean), `assigned_car_id`
- Scoped to single company

### Permissions
- Submit fuel requests
- Submit complaints about vehicles
- View assigned vehicle details
- View trip history
- Access driver dashboard

### Key Operations
- Request fuel with mileage tracking
- Report vehicle issues/complaints
- Track consumption rates
- View assigned vehicle status
- Receive trip assignments

### License Validation
- **Stage Rule**: Driver's license stage must be ≥ vehicle's required stage
- **Category Rule**:
  - Cargo drivers can drive both Cargo and Public vehicles
  - Public drivers can ONLY drive Public vehicles

### Routes
- `/driver/dashboard`
- `/driver/fuel-requests`
- `/driver/complaints`
- `/driver/vehicle-status`

---

## 9. 🌐 PUBLIC USER (Unauthenticated)
**Scope**: Public/Company Pages  
**Authentication**: None required

### Responsibilities
- Browse company information
- View public pages
- Contact company

### Permissions
- View company landing page
- View company information
- View contact information
- Submit contact forms

### Routes
- `/{company_name}` (landing page)
- `/{company_name}/about`
- `/{company_name}/contact`
- `/{company_name}/services`

---

## Actor Hierarchy & Approval Chain

```
┌─────────────────────────────────────────────────────────────┐
│                    SUPER ADMIN (Global)                     │
│              Platform-level Configuration                   │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│                    ADMIN (Company-level)                    │
│              Company Operations Management                  │
└─────────────────────────────────────────────────────────────┘
                            ↓
        ┌───────────────────┬───────────────────┐
        ↓                   ↓                   ↓
    DIRECTOR          VEHICLE MANAGER      FUEL ACTOR
  (Approvals)        (Fleet Ops)          (Fuel Mgmt)
        ↓
  DEPARTMENT HEAD
  (Department Ops)
        ↓
    EMPLOYEE
  (Request Initiator)
        ↓
    DRIVER
  (Execution)
```

---

## Vehicle Request Approval Workflow

```
1. EMPLOYEE submits VehicleRequest
   ↓
2. DEPARTMENT HEAD approves (first level)
   ↓
3. DIRECTOR approves (final level)
   ↓
4. VEHICLE MANAGER assigns Vehicle + Driver
   ↓
5. DRIVER receives assignment
   ↓
6. DRIVER requests fuel (FUEL ACTOR approves)
   ↓
7. DRIVER executes trip
   ↓
8. VEHICLE MANAGER marks trip complete
```

---

## Fuel Request Approval Workflow

```
1. DRIVER submits FuelRequest
   ↓
2. FUEL ACTOR reviews consumption
   ↓
3. SmartFleetEngine analyzes for anomalies
   ↓
4. If anomaly detected → Alert FUEL ACTOR
   ↓
5. FUEL ACTOR approves/rejects
   ↓
6. DIRECTOR approves fuel card pickup
   ↓
7. FUEL ACTOR distributes fuel card
```

---

## Complaint Submission & Triage

```
Complaint Submitters:
├── DRIVER (about vehicle/fuel)
├── EMPLOYEE (about vehicle/driver)
└── DEPARTMENT HEAD (about vehicle/driver)

Complaint Processing:
├── SmartFleetEngine AI Triage
│   ├── Category Assignment (Mechanical, Electrical, Safety, etc.)
│   ├── Risk Scoring (0-10)
│   └── Sentiment Analysis
├── ADMIN reviews
├── DEPARTMENT HEAD responds
└── DIRECTOR approves resolution
```

---

## Multi-Tenancy & Company Isolation

All actors (except SuperAdmin) are scoped to a single company:

| Actor | Company Scoped | Table Field |
|-------|---|---|
| SuperAdmin | ❌ No | - |
| Admin | ✅ Yes | `company_name` |
| Director | ✅ Yes | `company_name` |
| DepartmentHead | ✅ Yes | `company_name` |
| Employee | ✅ Yes | `company_name` |
| Driver | ✅ Yes | `company_name` |
| VehicleManager | ✅ Yes | `company_name` |
| FuelActor | ✅ Yes | `company_name` |
| PublicUser | ✅ Yes | URL parameter |

---

## Authentication Guards Summary

```php
// In config/auth.php
'guards' => [
    'super_admin'      => SuperAdmin model
    'admin'            => Admin model
    'director'         => Director model
    'department_head'  => DepartmentHead model
    'employee'         => Employee model
    'driver'           => Driver model
    'vehicle_manager'  => VehicleManager model
    'fuel_actor'       => FuelActor model
]
```

---

## Key Permissions by Actor

| Permission | SuperAdmin | Admin | Director | DeptHead | Employee | Driver | VehMgr | FuelActor |
|---|---|---|---|---|---|---|---|---|
| View All Companies | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Manage Settings | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Approve Requests | ❌ | ✅ | ✅ | ✅ | ❌ | ❌ | ✅ | ❌ |
| Submit Requests | ❌ | ❌ | ❌ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Request Fuel | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ | ❌ | ❌ |
| Approve Fuel | ❌ | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ | ✅ |
| Submit Complaints | ❌ | ❌ | ❌ | ✅ | ✅ | ✅ | ❌ | ❌ |
| Manage Vehicles | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ✅ | ❌ |
| Track Trips | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ | ✅ | ❌ |
| View Reports | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ | ✅ | ✅ |

---

## Actor Interaction Diagram

```
┌──────────────┐
│  PUBLIC USER │ ← Browse company pages
└──────────────┘

┌──────────────┐
│  SUPER ADMIN │ ← Configure global AI settings
└──────────────┘
        ↓
┌──────────────┐
│    ADMIN     │ ← Manage company operations
└──────────────┘
        ↓
    ┌───┴───┬───────────┬──────────┐
    ↓       ↓           ↓          ↓
┌────────┐ ┌────────┐ ┌────────┐ ┌──────────┐
│DIRECTOR│ │VEH MGR │ │FUEL ACT│ │DEPT HEAD │
└────────┘ └────────┘ └────────┘ └──────────┘
    ↓           ↓           ↓          ↓
    └───────────┼───────────┼──────────┘
                ↓           ↓
            ┌────────┐  ┌────────┐
            │EMPLOYEE│  │ DRIVER │
            └────────┘  └────────┘
```

---

## Summary Table

| # | Actor | Guard | Scope | Primary Role | Key Action |
|---|-------|-------|-------|--------------|-----------|
| 1 | SuperAdmin | `super_admin` | Global | Platform management | Configure AI thresholds |
| 2 | Admin | `admin` | Company | Company operations | Manage users & settings |
| 3 | Director | `director` | Company | Executive approval | Approve requests & fuel |
| 4 | DepartmentHead | `department_head` | Department | Department management | Approve dept requests |
| 5 | Employee | `employee` | Department | Request initiator | Submit vehicle requests |
| 6 | Driver | `driver` | Company | Vehicle operation | Request fuel & report issues |
| 7 | VehicleManager | `vehicle_manager` | Company | Fleet operations | Assign vehicles & track trips |
| 8 | FuelActor | `fuel_actor` | Company | Fuel management | Approve fuel requests |
| 9 | PublicUser | None | Public | Information access | Browse company pages |

---

## Conclusion

The VMS has a well-structured **9-actor system** with clear role separation:
- **1 Global Actor**: SuperAdmin (platform-level)
- **7 Company-level Actors**: Admin, Director, VehicleManager, FuelActor, DepartmentHead, Employee, Driver
- **1 Public Actor**: Unauthenticated users

Each actor has specific permissions, responsibilities, and workflows integrated into the multi-tenant architecture.
