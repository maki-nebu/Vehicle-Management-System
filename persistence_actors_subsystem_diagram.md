# VMS: Persistence Modeling & Subsystem Decomposition with Actors

```mermaid
graph TB
    subgraph Actors["👥 ACTORS LAYER"]
        SA["🦸 SuperAdmin"]
        Admin["👔 Admin"]
        Director["👨‍💼 Director"]
        VehMgr["🚗 VehicleManager"]
        FuelActor["⛽ FuelActor"]
        DeptHead["👨‍💼 DepartmentHead"]
        Employee["👨‍💻 Employee"]
        Driver["🚗 Driver"]
        PublicUser["👤 PublicUser"]
    end

    subgraph AuthSubsystem["🔐 Authentication & Authorization Subsystem"]
        SuperAdminModel["<b>SuperAdmin Model</b><br/>Guard: super_admin<br/>━━━━━━━━━━━━<br/>• id, name, email<br/>• password<br/>• Global access"]
        
        AdminModel["<b>Admin Model</b><br/>Guard: admin<br/>━━━━━━━━━━━━<br/>• id, name, email<br/>• password<br/>• company_name"]
        
        DirectorModel["<b>Director Model</b><br/>Guard: director<br/>━━━━━━━━━━━━<br/>• id, name, email<br/>• password<br/>• company_name"]
        
        VehMgrModel["<b>VehicleManager Model</b><br/>Guard: vehicle_manager<br/>━━━━━━━━━━━━<br/>• id, name, email<br/>• password<br/>• company_name"]
        
        FuelActorModel["<b>FuelActor Model</b><br/>Guard: fuel_actor<br/>━━━━━━━━━━━━<br/>• id, name, email<br/>• password<br/>• employee_id<br/>• company_name"]
        
        DeptHeadModel["<b>DepartmentHead Model</b><br/>Guard: department_head<br/>━━━━━━━━━━━━<br/>• id, name, email<br/>• password<br/>• department_id<br/>• company_name"]
        
        EmployeeModel["<b>Employee Model</b><br/>Guard: employee<br/>━━━━━━━━━━━━<br/>• id, name, email<br/>• password<br/>• department_id<br/>• company_name"]
        
        DriverModel["<b>Driver Model</b><br/>Guard: driver<br/>━━━━━━━━━━━━<br/>• id, name, email<br/>• password<br/>• license_number<br/>• available<br/>• company_name"]
    end

    subgraph OrgSubsystem["👥 Organizational Structure Subsystem"]
        DeptModel["<b>Department</b><br/>━━━━━━━━━━━━<br/>• id, name<br/>• company_name<br/>• head_id"]
        
        DeptHeadRel["<b>DepartmentHead</b><br/>Relationship<br/>━━━━━━━━━━━━<br/>• Manages Department<br/>• Approves Requests"]
        
        EmployeeRel["<b>Employee</b><br/>Relationship<br/>━━━━━━━━━━━━<br/>• Belongs to Dept<br/>• Submits Requests"]
    end

    subgraph FleetSubsystem["🚗 Fleet Management Subsystem"]
        VehicleModel["<b>Vehicle/Car</b><br/>━━━━━━━━━━━━<br/>• id, name<br/>• plate_number<br/>• fuel_capacity<br/>• mileage<br/>• health_score<br/>• is_available<br/>• company_name"]
        
        DriverRel["<b>Driver</b><br/>Relationship<br/>━━━━━━━━━━━━<br/>• 1:1 Assignment<br/>• available status<br/>• assigned_car_id"]
    end

    subgraph RequestSubsystem["📋 Request Management Subsystem"]
        VRModel["<b>VehicleRequest</b><br/>━━━━━━━━━━━━<br/>• id<br/>• employee_id<br/>• department_head_id<br/>• director_id<br/>• vehicle_id<br/>• driver_id<br/>• status<br/>• trip_status<br/>• start_at, end_at"]
        
        ERModel["<b>EmployeeRequest</b><br/>━━━━━━━━━━━━<br/>• id<br/>• employee_id<br/>• vehicle_id<br/>• driver_id<br/>• status<br/>• trip_status"]
        
        Workflow["<b>Approval Workflow</b><br/>━━━━━━━━━━━━<br/>pending → approved<br/>→ completed/rejected"]
    end

    subgraph FuelSubsystem["⛽ Fuel Management Subsystem"]
        FRModel["<b>FuelRequest</b><br/>━━━━━━━━━━━━<br/>• id<br/>• driver_id<br/>• car_id<br/>• liters_requested<br/>• liters_given<br/>• current_mileage<br/>• consumption_rate<br/>• is_anomaly<br/>• price_per_liter"]
        
        FCModel["<b>FuelCardPickup</b><br/>━━━━━━━━━━━━<br/>• id<br/>• director_id<br/>• fuel_actor_id<br/>• amount<br/>• status<br/>• approved_date"]
        
        Anomaly["<b>Anomaly Detection</b><br/>━━━━━━━━━━━━<br/>• Consumption Analysis<br/>• Baseline Comparison<br/>• Theft Detection"]
    end

    subgraph ComplaintSubsystem["🚨 Complaint Management Subsystem"]
        CompModel["<b>Complaint</b><br/>━━━━━━━━━━━━<br/>• id<br/>• complainer_id<br/>• complainer_type<br/>• subject, message<br/>• status<br/>• priority<br/>• ai_category<br/>• ai_risk_score<br/>• ai_sentiment"]
        
        ReplyModel["<b>ComplaintReply</b><br/>━━━━━━━━━━━━<br/>• id<br/>• complaint_id<br/>• responder_id<br/>• message"]
        
        Triage["<b>AI Triage</b><br/>━━━━━━━━━━━━<br/>• Categorization<br/>• Risk Scoring<br/>• Sentiment Analysis"]
    end

    subgraph NotifSubsystem["📢 Notification & Reporting Subsystem"]
        NotifModel["<b>Notification</b><br/>━━━━━━━━━━━━<br/>• id<br/>• user_id<br/>• user_type<br/>• type<br/>• message<br/>• link<br/>• is_read"]
        
        ReportModel["<b>Report</b><br/>━━━━━━━━━━━━<br/>• id<br/>• title<br/>• filters JSON<br/>• statistics JSON<br/>• created_by<br/>• company_name"]
    end

    subgraph SettingsSubsystem["⚙️ Settings & Configuration Subsystem"]
        SettingsModel["<b>Settings</b><br/>━━━━━━━━━━━━<br/>• company_name<br/>• logo_path<br/>• colors JSON<br/>• social_links<br/>• carousel_images"]
        
        SupSettingsModel["<b>SettingSup</b><br/>━━━━━━━━━━━━<br/>• ai_enabled<br/>• ai_fuel_anomaly_threshold<br/>• ai_health_critical_threshold<br/>• ai_health_warning_threshold"]
    end

    subgraph SmartSubsystem["🤖 Smart Processing Subsystem"]
        SmartEngine["<b>SmartFleetEngine</b><br/>━━━━━━━━━━━━<br/>• analyzeFuelRequest()<br/>• updateCarFuelBaseline()<br/>• updateVehicleHealth()<br/>• syncAvailability()<br/>• triageComplaint()"]
        
        MaintenanceService["<b>MaintenancePredictorService</b><br/>━━━━━━━━━━━━<br/>• runNightlyAnalysis()<br/>• checkForServiceNeed()"]
        
        AILogic["<b>AI Processing Logic</b><br/>━━━━━━━━━━━━<br/>• Anomaly Detection<br/>• Health Scoring<br/>• Complaint Triage<br/>• Maintenance Prediction"]
    end

    %% Actor to Authentication Subsystem
    SA -->|authenticates via| SuperAdminModel
    Admin -->|authenticates via| AdminModel
    Director -->|authenticates via| DirectorModel
    VehMgr -->|authenticates via| VehMgrModel
    FuelActor -->|authenticates via| FuelActorModel
    DeptHead -->|authenticates via| DeptHeadModel
    Employee -->|authenticates via| EmployeeModel
    Driver -->|authenticates via| DriverModel
    PublicUser -->|no auth| AuthSubsystem

    %% Authentication to Organizational
    AdminModel -->|manages| DeptModel
    DeptHeadModel -->|manages| DeptHeadRel
    EmployeeModel -->|belongs to| EmployeeRel

    %% Authentication to Fleet
    DriverModel -->|operates| VehicleModel
    VehMgrModel -->|manages| VehicleModel
    AdminModel -->|manages| VehicleModel

    %% Authentication to Request
    EmployeeModel -->|submits| VRModel
    DeptHeadModel -->|approves| VRModel
    DirectorModel -->|approves| VRModel
    VehMgrModel -->|assigns| VRModel
    DriverModel -->|executes| VRModel

    %% Authentication to Fuel
    DriverModel -->|requests| FRModel
    FuelActorModel -->|approves| FRModel
    DirectorModel -->|authorizes| FCModel
    FuelActorModel -->|manages| FCModel

    %% Authentication to Complaint
    DriverModel -->|submits| CompModel
    EmployeeModel -->|submits| CompModel
    DeptHeadModel -->|submits| CompModel
    AdminModel -->|reviews| CompModel
    DirectorModel -->|decides| CompModel

    %% Authentication to Notification
    NotifModel -->|notifies| EmployeeModel
    NotifModel -->|notifies| DriverModel
    NotifModel -->|notifies| DeptHeadModel
    ReportModel -->|accessed by| AdminModel
    ReportModel -->|accessed by| DirectorModel

    %% Authentication to Settings
    SuperAdminModel -->|configures| SupSettingsModel
    AdminModel -->|configures| SettingsModel

    %% Smart Processing connections
    SmartEngine -->|analyzes| FRModel
    SmartEngine -->|updates| VehicleModel
    SmartEngine -->|triages| CompModel
    SmartEngine -->|syncs| DriverModel
    MaintenanceService -->|predicts| VehicleModel
    SmartEngine --> AILogic
    MaintenanceService --> AILogic

    %% Subsystem to Subsystem
    VRModel -->|triggers| FRModel
    FRModel -->|triggers| CompModel
    CompModel -->|triggers| NotifModel
    VRModel -->|triggers| NotifModel

    style Actors fill:#FFF9C4,stroke:#F57F17,stroke-width:2px
    style AuthSubsystem fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style OrgSubsystem fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style FleetSubsystem fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style RequestSubsystem fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style FuelSubsystem fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style ComplaintSubsystem fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style NotifSubsystem fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style SettingsSubsystem fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style SmartSubsystem fill:#F3E5F5,stroke:#4A148C,stroke-width:2px
```

---

## Persistence Model with Actor Access Control

### 1. Authentication & Authorization Subsystem
**Actors**: All 8 authenticated actors + SuperAdmin

| Model | Actor | Guard | Scope | Access |
|-------|-------|-------|-------|--------|
| SuperAdmin | SuperAdmin | super_admin | Global | All companies |
| Admin | Admin | admin | Company | Single company |
| Director | Director | director | Company | Single company |
| VehicleManager | VehicleManager | vehicle_manager | Company | Single company |
| FuelActor | FuelActor | fuel_actor | Company | Single company |
| DepartmentHead | DepartmentHead | department_head | Department | Single department |
| Employee | Employee | employee | Department | Single department |
| Driver | Driver | driver | Company | Single company |

---

### 2. Organizational Structure Subsystem
**Actors**: Admin, DepartmentHead, Employee

| Model | Create | Read | Update | Delete |
|-------|--------|------|--------|--------|
| Department | Admin | Admin, DeptHead, Employee | Admin | Admin |
| DepartmentHead | Admin | Admin, DeptHead | Admin | Admin |
| Employee | Admin | Admin, DeptHead, Employee | Admin, Employee | Admin |

---

### 3. Fleet Management Subsystem
**Actors**: Admin, VehicleManager, Driver

| Model | Create | Read | Update | Delete |
|-------|--------|------|--------|--------|
| Vehicle | Admin | Admin, VehMgr, Driver | Admin, VehMgr | Admin |
| Driver | Admin | Admin, VehMgr, Driver | Admin, VehMgr | Admin |

**Persistence Pattern**: 
- Vehicles have `is_available` flag (updated by VehicleManager)
- Drivers have `available` flag (updated by SmartFleetEngine)
- One-to-One relationship: Vehicle ↔ Driver

---

### 4. Request Management Subsystem
**Actors**: Employee, DepartmentHead, Director, VehicleManager, Driver

| Model | Create | Read | Update | Delete |
|-------|--------|------|--------|--------|
| VehicleRequest | Employee | All actors | DeptHead, Director, VehMgr | Admin |
| EmployeeRequest | Employee | All actors | DeptHead, Director, VehMgr | Admin |

**Approval Workflow**:
```
Employee (creates) 
  → DepartmentHead (approves: pending→approved)
  → Director (approves: approved→confirmed)
  → VehicleManager (assigns: confirmed→assigned)
  → Driver (executes: assigned→started→finished→completed)
```

**Persistence Pattern**:
- Status field: pending → approved → completed/rejected
- Trip status: scheduled → started → finished
- Timestamps: start_at, end_at, trip_start_time, trip_end_time
- Locations: start_location, end_location, destination

---

### 5. Fuel Management Subsystem
**Actors**: Driver, FuelActor, Director

| Model | Create | Read | Update | Delete |
|-------|--------|------|--------|--------|
| FuelRequest | Driver | Driver, FuelActor, Director | FuelActor, SmartEngine | Admin |
| FuelCardPickup | FuelActor | FuelActor, Director | Director, FuelActor | Admin |

**Approval Workflow**:
```
Driver (requests fuel)
  → SmartFleetEngine (analyzes consumption)
  → FuelActor (approves: pending→approved)
  → Director (authorizes fuel card)
  → FuelActor (distributes)
```

**Persistence Pattern**:
- Consumption rate: KM/L (kilometers per liter)
- Anomaly detection: is_anomaly flag
- Baseline tracking: fuel_efficiency_baseline on Vehicle
- Receipt tracking: receipt_path for audit trail

---

### 6. Complaint Management Subsystem
**Actors**: Driver, Employee, DepartmentHead, Admin, Director

| Model | Create | Read | Update | Delete |
|-------|--------|------|--------|--------|
| Complaint | Driver, Employee, DeptHead | All actors | Admin, Director | Admin |
| ComplaintReply | Admin, Director | All actors | Admin, Director | Admin |

**Triage Workflow**:
```
Driver/Employee/DeptHead (submits)
  → SmartFleetEngine (AI triage)
  → Admin (reviews)
  → Director (decides)
  → DepartmentHead (implements)
```

**Persistence Pattern**:
- Polymorphic complainer: complainer_id + complainer_type
- AI fields: ai_category, ai_risk_score, ai_sentiment, ai_suggested_action
- Status: pending → resolved
- Priority: low, medium, high

---

### 7. Notification & Reporting Subsystem
**Actors**: All actors (receive notifications), Admin, Director (generate reports)

| Model | Create | Read | Update | Delete |
|-------|--------|------|--------|--------|
| Notification | System | All actors | All actors (mark read) | Admin |
| Report | Admin, Director | Admin, Director | Admin, Director | Admin |

**Persistence Pattern**:
- Polymorphic user: user_id + user_type
- Read status: is_read flag
- Report filters: JSON storage
- Report statistics: JSON storage

---

### 8. Settings & Configuration Subsystem
**Actors**: SuperAdmin (global), Admin (company)

| Model | Create | Read | Update | Delete |
|-------|--------|------|--------|--------|
| Settings | Admin | Admin, SuperAdmin | Admin | Admin |
| SettingSup | SuperAdmin | SuperAdmin | SuperAdmin | SuperAdmin |

**Persistence Pattern**:
- Company branding: logo_path, colors (JSON), social_links (JSON)
- AI configuration: ai_enabled, thresholds (global)
- JSON storage for complex configurations

---

### 9. Smart Processing Subsystem
**Actors**: SmartFleetEngine (automated), MaintenancePredictorService (scheduled)

**Persistence Pattern**:
- Event-driven: Triggered on model creation/update
- Updates existing entities: Vehicle, FuelRequest, Complaint
- Scheduled jobs: Nightly maintenance analysis
- No direct persistence (updates other subsystems)

---

## Data Flow: Vehicle Request with Actor Interactions

```
1. EMPLOYEE submits VehicleRequest
   ↓ Persists to: vehicle_requests table
   ↓ Status: pending
   
2. DEPARTMENT HEAD approves
   ↓ Updates: vehicle_requests.status = approved
   ↓ Updates: vehicle_requests.department_head_id
   
3. DIRECTOR approves
   ↓ Updates: vehicle_requests.status = confirmed
   ↓ Updates: vehicle_requests.director_id
   
4. VEHICLE MANAGER assigns Vehicle + Driver
   ↓ Updates: vehicle_requests.vehicle_id, driver_id
   ↓ Updates: vehicle_requests.status = assigned
   ↓ Updates: vehicles.is_available = false
   ↓ Updates: drivers.available = false
   
5. NOTIFICATION created for EMPLOYEE
   ↓ Persists to: notifications table
   ↓ user_id = employee_id, user_type = Employee
   
6. DRIVER receives assignment
   ↓ Reads: vehicle_requests where driver_id = current_driver
   
7. DRIVER requests fuel
   ↓ Persists to: fuel_requests table
   ↓ Includes: current_mileage, current_fuel_level
   
8. SMART FLEET ENGINE analyzes fuel
   ↓ Reads: fuel_requests, vehicles (fuel_efficiency_baseline)
   ↓ Calculates: consumption_rate
   ↓ Updates: fuel_requests.is_anomaly, anomaly_details
   ↓ Updates: vehicles.health_score
   
9. FUEL ACTOR approves fuel
   ↓ Updates: fuel_requests.status = approved
   
10. DIRECTOR authorizes fuel card
    ↓ Persists to: fuel_card_pickups table
    ↓ Updates: fuel_card_pickups.status = approved
    
11. FUEL ACTOR distributes fuel card
    ↓ Updates: fuel_card_pickups.status = distributed
    
12. DRIVER starts trip
    ↓ Updates: vehicle_requests.trip_status = started
    ↓ Updates: vehicle_requests.trip_start_time = now()
    
13. DRIVER ends trip
    ↓ Updates: vehicle_requests.trip_status = finished
    ↓ Updates: vehicle_requests.trip_end_time = now()
    ↓ Updates: vehicle_requests.status = completed
    
14. VEHICLE MANAGER marks complete
    ↓ Updates: vehicles.is_available = true
    ↓ Updates: drivers.available = true
    
15. SMART FLEET ENGINE syncs availability
    ↓ Reads: vehicle_requests (active trips)
    ↓ Updates: vehicles.is_available, drivers.available
    
16. REPORT generated
    ↓ Persists to: reports table
    ↓ Includes: filters, statistics (JSON)
    ↓ created_by = admin_id or director_id
```

---

## Multi-Tenancy in Persistence Model

All user-facing entities have `company_name` field for isolation:

```
SuperAdmin (no company_name) → Global access
    ↓
Admin (company_name) → Company-scoped
    ├── Director (company_name)
    ├── VehicleManager (company_name)
    ├── FuelActor (company_name)
    ├── DepartmentHead (company_name)
    ├── Employee (company_name)
    └── Driver (company_name)
```

**Query Pattern**:
```php
// All queries filtered by company_name
VehicleRequest::where('company_name', auth()->user()->company_name)->get();
```

---

## Persistence Best Practices

1. **Eloquent ORM**: Direct model-to-table mapping
2. **Relationships**: Eager loading with `with()` to prevent N+1 queries
3. **Polymorphic Relations**: Flexible complaint and notification systems
4. **JSON Storage**: Complex configurations and filters
5. **Timestamps**: Automatic created_at/updated_at tracking
6. **Status Machines**: Enum-like status fields for workflow states
7. **Company Isolation**: company_name field for multi-tenancy
8. **Audit Trail**: Receipt paths and notification links maintain history
9. **Event-Driven**: Model events trigger AI processing
10. **Caching**: Settings and configuration caching for performance

---

## Summary

The persistence model is organized into **9 subsystems**, each with specific **actor access patterns**:

1. **Authentication & Authorization**: 8 actor models + SuperAdmin
2. **Organizational Structure**: Admin, DepartmentHead, Employee
3. **Fleet Management**: Admin, VehicleManager, Driver
4. **Request Management**: Employee, DepartmentHead, Director, VehicleManager, Driver
5. **Fuel Management**: Driver, FuelActor, Director
6. **Complaint Management**: Driver, Employee, DepartmentHead, Admin, Director
7. **Notification & Reporting**: All actors (notifications), Admin/Director (reports)
8. **Settings & Configuration**: SuperAdmin (global), Admin (company)
9. **Smart Processing**: Automated services (SmartFleetEngine, MaintenancePredictorService)

Each subsystem maintains data integrity through **multi-tenancy**, **approval workflows**, and **event-driven AI processing**.
