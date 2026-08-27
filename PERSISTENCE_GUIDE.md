# Persistence Modeling & Subsystem Decomposition - VMS

## Overview
This document describes the 9 major subsystems of the Vehicle Management System with their persistence models and relationships.

---

## 1. FLEET MANAGEMENT SUBSYSTEM

### Entities
- **Vehicle (Car)**: Core fleet asset
  - Attributes: name, plate_number, fuel_capacity, mileage, health_score, ai_status, is_available
  - Relationships: One-to-One with Driver (assigned_car_id)
  
- **Driver**: Licensed operator
  - Attributes: name, license_number, license_category, license_stage, available, assigned_car_id
  - Relationships: One-to-One with Vehicle, Many-to-Many with VehicleRequests

### Persistence Pattern
- Direct Eloquent ORM mapping
- Availability flags for real-time status
- Health scoring for predictive maintenance

### Key Operations
- Vehicle assignment to driver
- Availability synchronization
- Health score updates

---

## 2. REQUEST MANAGEMENT SUBSYSTEM

### Entities
- **VehicleRequest**: Multi-level approval workflow
  - Attributes: employee_id, department_head_id, director_id, vehicle_id, driver_id, status, trip_status
  - Status Flow: pending → approved → completed/rejected
  - Trip Status: scheduled → started → finished
  
- **EmployeeRequest**: Similar to VehicleRequest but employee-initiated
  - Attributes: employee_id, vehicle_id, driver_id, status, trip_status

### Persistence Pattern
- Status-based state machine
- Temporal tracking (start_at, end_at, trip_start_time, trip_end_time)
- Location-based filtering (start_location, end_location, destination)

### Key Operations
- Approval chain validation
- Trip lifecycle management
- Resource allocation (vehicle + driver)
- Notification triggers on status changes

---

## 3. FUEL MANAGEMENT SUBSYSTEM

### Entities
- **FuelRequest**: Fuel consumption tracking
  - Attributes: driver_id, car_id, liters_requested, liters_given, current_mileage, consumption_rate, is_anomaly
  - Relationships: Belongs to Driver, Car, VehicleRequest
  
- **FuelCardPickup**: Fuel card distribution
  - Attributes: director_id, fuel_actor_id, amount, status, approved_date
  - Relationships: Belongs to Director, FuelActor

### Persistence Pattern
- Consumption rate calculation (KM/L)
- Anomaly flags for suspicious patterns
- Receipt path for audit trail
- Price tracking for cost analysis

### Key Operations
- Fuel request submission
- Anomaly detection (theft/leak identification)
- Baseline calculation from historical data
- Fuel card approval workflow

---

## 4. COMPLAINT MANAGEMENT SUBSYSTEM

### Entities
- **Complaint**: Issue tracking with AI triage
  - Attributes: complainer_id (polymorphic), subject, message, status, priority, ai_category, ai_risk_score, ai_sentiment
  - Relationships: Polymorphic to Driver/Employee/DepartmentHead, Belongs to Department
  
- **ComplaintReply**: Response tracking
  - Attributes: complaint_id, responder_id, message, created_at
  - Relationships: Belongs to Complaint

### Persistence Pattern
- Polymorphic relationships (complainer can be any user type)
- AI metadata fields (category, risk_score, sentiment, suggested_action)
- Status tracking (pending/resolved)

### Key Operations
- Complaint creation triggers AI triage
- Category assignment (Mechanical, Electrical, Safety, AC/Comfort, Administrative)
- Risk scoring (0-10 scale)
- Sentiment analysis (Neutral/Negative)

---

## 5. ORGANIZATIONAL STRUCTURE SUBSYSTEM

### Entities
- **Department**: Organizational unit
  - Attributes: name, company_name, head_id
  - Relationships: Has-Many Employees, Has-One DepartmentHead
  
- **Employee**: Staff member
  - Attributes: name, email, department_id, company_name
  - Relationships: Belongs to Department, Can submit VehicleRequests
  
- **DepartmentHead**: Department manager
  - Attributes: name, email, department_id, company_name
  - Relationships: Belongs to Department, Approves VehicleRequests
  
- **Director**: Executive role
  - Attributes: name, email, company_name
  - Relationships: Approves FuelCardPickups, Approves VehicleRequests

### Persistence Pattern
- Hierarchical structure (Department → DepartmentHead → Employees)
- Company isolation via company_name field
- Role-based relationships

### Key Operations
- Organizational hierarchy traversal
- Approval chain routing
- Company-scoped queries

---

## 6. AUTHENTICATION & AUTHORIZATION SUBSYSTEM

### Entities
- **Admin**: Company-level administrator
  - Guard: 'admin'
  - Attributes: name, email, password, company_name
  
- **SuperAdmin**: Platform-level administrator
  - Guard: 'super_admin'
  - Attributes: name, email, password
  
- **VehicleManager**: Fleet operations manager
  - Guard: 'vehicle_manager'
  - Attributes: name, email, company_name
  
- **FuelActor**: Fuel management specialist
  - Guard: 'fuel_actor'
  - Attributes: name, employee_id, company_name

### Persistence Pattern
- Multi-guard authentication (7 guards total)
- Separate tables per user type
- Password hashing and security questions
- Company isolation for non-super-admin users

### Key Operations
- Guard-based authentication
- Rate limiting (5 attempts per email|IP)
- Company context validation
- Cross-company access prevention

---

## 7. NOTIFICATION & REPORTING SUBSYSTEM

### Entities
- **Notification**: System notifications
  - Attributes: user_id, user_type (polymorphic), type, message, link, is_read
  - Relationships: Polymorphic to any user type, Has-Many NotificationLinks
  
- **Report**: Generated reports
  - Attributes: title, description, filters (JSON), statistics (JSON), created_by, company_name
  - Relationships: Belongs to User, Scoped to Company
  
- **NotificationLink**: Notification metadata
  - Attributes: notification_id, link_type, link_id
  - Relationships: Belongs to Notification

### Persistence Pattern
- Polymorphic notifications for all user types
- JSON storage for complex filters and statistics
- Read status tracking
- Link tracking for audit trail

### Key Operations
- Notification creation on request approval/rejection
- Report generation with custom filters
- Export to PDF/Excel
- Notification read status updates

---

## 8. SETTINGS & CONFIGURATION SUBSYSTEM

### Entities
- **Settings**: Per-company configuration
  - Attributes: company_name, logo_path, colors (JSON), social_links (JSON), carousel_images
  - Relationships: Scoped to Company
  
- **SettingSup**: Platform-level AI configuration
  - Attributes: ai_enabled, ai_fuel_anomaly_threshold, ai_health_critical_threshold, ai_health_warning_threshold
  - Relationships: Global settings

### Persistence Pattern
- JSON storage for complex configurations
- Per-company branding customization
- Global AI thresholds for all companies

### Key Operations
- Company branding retrieval
- AI threshold configuration
- Settings caching for performance

---

## 9. SMART PROCESSING SUBSYSTEM

### Services (Not Persisted Directly)
- **SmartFleetEngine**: Core AI service
  - Methods:
    - `analyzeFuelRequest()`: Detects consumption anomalies
    - `updateCarFuelBaseline()`: Calculates average efficiency
    - `updateVehicleHealth()`: Scores vehicle condition (0-100)
    - `syncAvailability()`: Marks resources as busy/available
    - `triageComplaint()`: AI categorization and risk scoring
  
- **MaintenancePredictorService**: Predictive maintenance
  - Methods:
    - `runNightlyAnalysis()`: Scheduled health check
    - `checkForServiceNeed()`: Predicts maintenance based on mileage

### Persistence Pattern
- Updates existing entities (Car, FuelRequest, Complaint)
- Event-driven (triggered on model creation)
- Scheduled jobs (nightly analysis)

### Key Operations
- Real-time anomaly detection
- Predictive maintenance scheduling
- Complaint triage automation
- Health score calculation

---

## Cross-Subsystem Relationships

```
Fleet Management ←→ Request Management
    ↓                    ↓
    └─→ Fuel Management ←┘
         ↓
    Smart Processing ←→ Complaint Management
         ↓
    Organizational Structure
         ↓
    Authentication & Authorization
         ↓
    Notification & Reporting
         ↓
    Settings & Configuration
```

---

## Data Flow Example: Vehicle Request Approval

1. **Employee** submits VehicleRequest (Request Management)
2. **DepartmentHead** approves (Organizational Structure)
3. **Director** assigns Vehicle + Driver (Fleet Management)
4. **VehicleManager** marks resources as unavailable (Smart Processing - syncAvailability)
5. **Notification** created for Employee (Notification Subsystem)
6. **Trip** starts with initial fuel (Fuel Management)
7. **SmartFleetEngine** analyzes fuel consumption (Smart Processing)
8. **Complaint** filed if issue occurs (Complaint Management)
9. **Report** generated for analytics (Reporting Subsystem)

---

## Persistence Best Practices Used

1. **Eloquent ORM**: Direct model-to-table mapping
2. **Relationships**: Eager loading with `with()` to prevent N+1 queries
3. **Polymorphic Relations**: Flexible complaint and notification systems
4. **JSON Storage**: Complex configurations and filters
5. **Timestamps**: Automatic created_at/updated_at tracking
6. **Soft Deletes**: Logical deletion for audit trails
7. **Company Isolation**: company_name field for multi-tenancy
8. **Status Machines**: Enum-like status fields for workflow states
9. **Indexing**: Foreign keys and frequently queried fields
10. **Caching**: Settings and configuration caching

---

## Database Schema Summary

| Subsystem | Tables | Purpose |
|-----------|--------|---------|
| Fleet Management | vehicles, drivers | Core fleet assets |
| Request Management | vehicle_requests, employee_requests | Approval workflows |
| Fuel Management | fuel_requests, fuel_card_pickups | Fuel tracking |
| Complaint Management | complaints, complaint_replies | Issue tracking |
| Organizational | departments, employees, department_heads, directors | Hierarchy |
| Authentication | admins, super_admins, vehicle_managers, fuel_actors | User types |
| Notification | notifications, notification_links | System alerts |
| Settings | settings, setting_sups | Configuration |
| Smart Processing | (updates existing tables) | AI/ML logic |

---

## Key Insights

- **Multi-tenant**: All user-facing entities have company_name field
- **Event-driven**: Model events trigger AI processing
- **Polymorphic**: Flexible relationships for complaints and notifications
- **State machines**: Status fields manage workflow states
- **Temporal**: Timestamps track all state changes
- **Audit trail**: Receipt paths and notification links maintain history
- **Performance**: Eager loading and caching optimize queries
- **Security**: Rate limiting and company isolation prevent abuse
