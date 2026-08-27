# VMS: Subsystem Decomposition Architecture

```mermaid
graph TB
    subgraph VMS["Vehicle Management System"]
        direction TB
        
        subgraph PresentationLayer["📱 Presentation Layer"]
            Web["Web Interface<br/>━━━━━━━━━━━━<br/>• Blade Templates<br/>• Bootstrap UI<br/>• JavaScript"]
            API["API Layer<br/>━━━━━━━━━━━━<br/>• REST Endpoints<br/>• Sanctum Auth<br/>• JSON Response"]
            PublicPages["Public Pages<br/>━━━━━━━━━━━━<br/>• Company Landing<br/>• About/Contact<br/>• Services"]
        end
        
        subgraph ApplicationLayer["🎯 Application Layer"]
            direction TB
            
            subgraph AuthSubsystem["🔐 Authentication & Authorization Subsystem"]
                AuthController["AuthController<br/>━━━━━━━━━━━━<br/>• showLogin()<br/>• login()<br/>• logout()"]
                
                MultiGuard["Multi-Guard System<br/>━━━━━━━━━━━━<br/>• super_admin guard<br/>• admin guard<br/>• director guard<br/>• employee guard<br/>• driver guard<br/>• department_head guard<br/>• vehicle_manager guard<br/>• fuel_actor guard"]
                
                RateLimiter["Rate Limiter<br/>━━━━━━━━━━━━<br/>• 5 attempts limit<br/>• Email|IP throttle<br/>• Countdown timer"]
                
                CompanyIsolation["Company Isolation<br/>━━━━━━━━━━━━<br/>• company_name validation<br/>• Cross-company prevention<br/>• Security questions"]
                
                AuthController --> MultiGuard
                AuthController --> RateLimiter
                AuthController --> CompanyIsolation
            end
            
            subgraph RequestSubsystem["📋 Request Management Subsystem"]
                VRController["VehicleRequestController<br/>━━━━━━━━━━━━<br/>• index()<br/>• create()<br/>• store()<br/>• approve()<br/>• reject()<br/>• complete()"]
                
                ApprovalEngine["Approval Engine<br/>━━━━━━━━━━━━<br/>• Workflow validation<br/>• Status transitions<br/>• Permission checks"]
                
                TripTracking["Trip Tracking<br/>━━━━━━━━━━━━<br/>• startTrip()<br/>• endTrip()<br/>• activeTrips()<br/>• trackTrip()"]
                
                VRController --> ApprovalEngine
                VRController --> TripTracking
            end
            
            subgraph FuelSubsystem["⛽ Fuel Management Subsystem"]
                FuelController["FuelRequestController<br/>━━━━━━━━━━━━<br/>• submitRequest()<br/>• approveRequest()<br/>• rejectRequest()"]
                
                FuelCardController["FuelCardController<br/>━━━━━━━━━━━━<br/>• requestPickup()<br/>• approvePickup()<br/>• distributeCard()"]
                
                ConsumptionAnalyzer["Consumption Analyzer<br/>━━━━━━━━━━━━<br/>• Calculate KM/L<br/>• Compare baseline<br/>• Flag anomalies"]
                
                FuelController --> ConsumptionAnalyzer
                FuelCardController --> ConsumptionAnalyzer
            end
            
            subgraph ComplaintSubsystem["🚨 Complaint Management Subsystem"]
                ComplaintController["ComplaintController<br/>━━━━━━━━━━━━<br/>• submitComplaint()<br/>• viewComplaints()<br/>• replyComplaint()"]
                
                TriageEngine["AI Triage Engine<br/>━━━━━━━━━━━━<br/>• Categorize<br/>• Risk Score<br/>• Sentiment Analysis"]
                
                ResolutionTracker["Resolution Tracker<br/>━━━━━━━━━━━━<br/>• Track status<br/>• Manage replies<br/>• Generate reports"]
                
                ComplaintController --> TriageEngine
                ComplaintController --> ResolutionTracker
            end
            
            subgraph FleetSubsystem["🚗 Fleet Management Subsystem"]
                VehicleController["VehicleController<br/>━━━━━━━━━━━━<br/>• listVehicles()<br/>• createVehicle()<br/>• updateStatus()"]
                
                DriverController["DriverController<br/>━━━━━━━━━━━━<br/>• listDrivers()<br/>• createDriver()<br/>• validateLicense()"]
                
                AvailabilityManager["Availability Manager<br/>━━━━━━━━━━━━<br/>• syncAvailability()<br/>• Mark busy<br/>• Mark available"]
                
                HealthScoring["Health Scoring<br/>━━━━━━━━━━━━<br/>• Calculate score<br/>• Track mileage<br/>• Monitor complaints"]
                
                VehicleController --> AvailabilityManager
                DriverController --> AvailabilityManager
                VehicleController --> HealthScoring
            end
            
            subgraph NotificationSubsystem["📢 Notification & Reporting Subsystem"]
                NotificationController["NotificationController<br/>━━━━━━━━━━━━<br/>• getNotifications()<br/>• markRead()<br/>• deleteNotification()"]
                
                ReportController["ReportController<br/>━━━━━━━━━━━━<br/>• generateReport()<br/>• exportPDF()<br/>• exportExcel()"]
                
                NotificationEngine["Notification Engine<br/>━━━━━━━━━━━━<br/>• Create notifications<br/>• Polymorphic users<br/>• Track links"]
                
                ReportEngine["Report Engine<br/>━━━━━━━━━━━━<br/>• Filter data<br/>• Calculate stats<br/>• Format output"]
                
                NotificationController --> NotificationEngine
                ReportController --> ReportEngine
            end
            
            subgraph SettingsSubsystem["⚙️ Settings & Configuration Subsystem"]
                SettingsController["SettingsController<br/>━━━━━━━━━━━━<br/>• getSettings()<br/>• updateSettings()<br/>• uploadLogo()"]
                
                BrandingEngine["Branding Engine<br/>━━━━━━━━━━━━<br/>• Company colors<br/>• Logo management<br/>• Social links"]
                
                AIConfigEngine["AI Config Engine<br/>━━━━━━━━━━━━<br/>• Anomaly threshold<br/>• Health thresholds<br/>• Enable/disable AI"]
                
                SettingsController --> BrandingEngine
                SettingsController --> AIConfigEngine
            end
        end
        
        subgraph BusinessLogicLayer["⚙️ Business Logic Layer"]
            direction TB
            
            subgraph SmartProcessing["🤖 Smart Processing Service"]
                SmartFleetEngine["SmartFleetEngine<br/>━━━━━━━━━━━━<br/>• analyzeFuelRequest()<br/>• updateCarFuelBaseline()<br/>• updateVehicleHealth()<br/>• syncAvailability()<br/>• triageComplaint()"]
                
                MaintenancePredictor["MaintenancePredictorService<br/>━━━━━━━━━━━━<br/>• runNightlyAnalysis()<br/>• checkForServiceNeed()<br/>• predictMaintenance()"]
                
                AIProcessing["AI Processing Logic<br/>━━━━━━━━━━━━<br/>• Anomaly Detection<br/>• Health Scoring<br/>• Complaint Triage<br/>• Maintenance Prediction"]
                
                SmartFleetEngine --> AIProcessing
                MaintenancePredictor --> AIProcessing
            end
            
            subgraph ValidationLayer["✓ Validation & Rules"]
                DriverCompatibility["Driver Compatibility<br/>━━━━━━━━━━━━<br/>• canDrive()<br/>• Stage validation<br/>• Category validation"]
                
                RequestValidation["Request Validation<br/>━━━━━━━━━━━━<br/>• Availability check<br/>• Permission check<br/>• Status validation"]
                
                FuelValidation["Fuel Validation<br/>━━━━━━━━━━━━<br/>• Consumption check<br/>• Anomaly detection<br/>• Price validation"]
                
                DriverCompatibility
                RequestValidation
                FuelValidation
            end
            
            subgraph EventHandling["📡 Event Handling"]
                ModelEvents["Model Events<br/>━━━━━━━━━━━━<br/>• created<br/>• updated<br/>• deleted"]
                
                EventListeners["Event Listeners<br/>━━━━━━━━━━━━<br/>• ComplaintCreated<br/>• RequestApproved<br/>• FuelRequested"]
                
                EventDispatcher["Event Dispatcher<br/>━━━━━━━━━━━━<br/>• Trigger listeners<br/>• Queue jobs<br/>• Log events"]
                
                ModelEvents --> EventListeners
                EventListeners --> EventDispatcher
            end
        end
        
        subgraph PersistenceLayer["💾 Persistence Layer"]
            direction TB
            
            subgraph AuthModels["🔐 Authentication Models"]
                SuperAdminModel["SuperAdmin<br/>━━━━━━━━━━━━<br/>• id, name, email<br/>• password<br/>• Global scope"]
                
                AdminModel["Admin<br/>━━━━━━━━━━━━<br/>• id, name, email<br/>• password<br/>• company_name"]
                
                DirectorModel["Director<br/>━━━━━━━━━━━━<br/>• id, name, email<br/>• password<br/>• company_name"]
                
                OtherActorModels["Other Actor Models<br/>━━━━━━━━━━━━<br/>• VehicleManager<br/>• FuelActor<br/>• DepartmentHead<br/>• Employee<br/>• Driver"]
            end
            
            subgraph OrgModels["👥 Organizational Models"]
                DepartmentModel["Department<br/>━━━━━━━━━━━━<br/>• id, name<br/>• company_name<br/>• head_id"]
                
                EmployeeModel["Employee<br/>━━━━━━━━━━━━<br/>• id, name, email<br/>• department_id<br/>• company_name"]
            end
            
            subgraph FleetModels["🚗 Fleet Models"]
                VehicleModel["Vehicle/Car<br/>━━━━━━━━━━━━<br/>• id, name<br/>• plate_number<br/>• fuel_capacity<br/>• health_score<br/>• is_available"]
                
                DriverModel["Driver<br/>━━━━━━━━━━━━<br/>• id, name, email<br/>• license_number<br/>• available<br/>• assigned_car_id"]
            end
            
            subgraph RequestModels["📋 Request Models"]
                VRModel["VehicleRequest<br/>━━━━━━━━━━━━<br/>• id, employee_id<br/>• vehicle_id, driver_id<br/>• status, trip_status<br/>• start_at, end_at"]
                
                ERModel["EmployeeRequest<br/>━━━━━━━━━━━━<br/>• id, employee_id<br/>• vehicle_id, driver_id<br/>• status, trip_status"]
            end
            
            subgraph FuelModels["⛽ Fuel Models"]
                FRModel["FuelRequest<br/>━━━━━━━━━━━━<br/>• id, driver_id<br/>• liters_requested<br/>• consumption_rate<br/>• is_anomaly"]
                
                FCModel["FuelCardPickup<br/>━━━━━━━━━━━━<br/>• id, director_id<br/>• fuel_actor_id<br/>• amount, status"]
            end
            
            subgraph ComplaintModels["🚨 Complaint Models"]
                CompModel["Complaint<br/>━━━━━━━━━━━━<br/>• id, complainer_id<br/>• subject, message<br/>• ai_category<br/>• ai_risk_score"]
                
                ReplyModel["ComplaintReply<br/>━━━━━━━━━━━━<br/>• id, complaint_id<br/>• responder_id<br/>• message"]
            end
            
            subgraph NotifModels["📢 Notification Models"]
                NotifModel["Notification<br/>━━━━━━━━━━━━<br/>• id, user_id<br/>• user_type<br/>• message, link<br/>• is_read"]
                
                ReportModel["Report<br/>━━━━━━━━━━━━<br/>• id, title<br/>• filters JSON<br/>• statistics JSON"]
            end
            
            subgraph SettingsModels["⚙️ Settings Models"]
                SettingsModel["Settings<br/>━━━━━━━━━━━━<br/>• company_name<br/>• logo_path<br/>• colors JSON"]
                
                SupSettingsModel["SettingSup<br/>━━━━━━━━━━━━<br/>• ai_enabled<br/>• thresholds"]
            end
        end
        
        subgraph DataLayer["🗄️ Data Layer"]
            Database["MySQL Database<br/>━━━━━━━━━━━━<br/>• 30+ Tables<br/>• Relationships<br/>• Indexes<br/>• Constraints"]
            
            Cache["Cache Layer<br/>━━━━━━━━━━━━<br/>• Settings cache<br/>• Query cache<br/>• Session cache"]
            
            Database
            Cache
        end
    end
    
    %% Layer connections
    Web --> AuthSubsystem
    API --> AuthSubsystem
    PublicPages --> SettingsSubsystem
    
    AuthSubsystem --> SmartProcessing
    RequestSubsystem --> SmartProcessing
    FuelSubsystem --> SmartProcessing
    ComplaintSubsystem --> SmartProcessing
    FleetSubsystem --> SmartProcessing
    
    SmartProcessing --> ValidationLayer
    SmartProcessing --> EventHandling
    
    AuthSubsystem --> AuthModels
    RequestSubsystem --> RequestModels
    FuelSubsystem --> FuelModels
    ComplaintSubsystem --> ComplaintModels
    FleetSubsystem --> FleetModels
    NotificationSubsystem --> NotifModels
    SettingsSubsystem --> SettingsModels
    
    AuthModels --> Database
    OrgModels --> Database
    FleetModels --> Database
    RequestModels --> Database
    FuelModels --> Database
    ComplaintModels --> Database
    NotifModels --> Database
    SettingsModels --> Database
    
    Database --> Cache
    
    style VMS fill:#F5F5F5,stroke:#333,stroke-width:3px
    style PresentationLayer fill:#FFF9C4,stroke:#F57F17,stroke-width:2px
    style ApplicationLayer fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style BusinessLogicLayer fill:#F3E5F5,stroke:#4A148C,stroke-width:2px
    style PersistenceLayer fill:#C8E6C9,stroke:#1B5E20,stroke-width:2px
    style DataLayer fill:#FFCCBC,stroke:#BF360C,stroke-width:2px
```

---

## Subsystem Decomposition Hierarchy

```
┌─────────────────────────────────────────────────────────────────┐
│                 Vehicle Management System                       │
└─────────────────────────────────────────────────────────────────┘
                            ↓
        ┌───────────────────┬───────────────────┬────────────────┐
        ↓                   ↓                   ↓                ↓
    ┌─────────┐         ┌──────────┐      ┌──────────┐     ┌──────────┐
    │Presentation│      │Application│     │Business  │     │Persistence│
    │  Layer    │      │  Layer     │     │Logic     │     │  Layer    │
    └─────────┘         └──────────┘      └──────────┘     └──────────┘
        ↓                   ↓                   ↓                ↓
    ┌─────────┐         ┌──────────┐      ┌──────────┐     ┌──────────┐
    │Web UI   │         │Auth      │      │Smart     │     │Models    │
    │API      │         │Request   │      │Processing│     │Tables    │
    │Public   │         │Fuel      │      │Validation│     │Cache     │
    │Pages    │         │Complaint │      │Events    │     │Database  │
    │         │         │Fleet     │      │          │     │          │
    │         │         │Notif     │      │          │     │          │
    │         │         │Settings  │      │          │     │          │
    └─────────┘         └──────────┘      └──────────┘     └──────────┘
```

---

## Subsystem Decomposition Details

### 1. PRESENTATION LAYER
**Components**:
- **Web Interface**: Blade templates, Bootstrap UI, JavaScript
- **API Layer**: REST endpoints, Sanctum authentication, JSON responses
- **Public Pages**: Company landing pages, about, contact, services

**Responsibility**: User interaction and data presentation

---

### 2. APPLICATION LAYER (7 Subsystems)

#### 2.1 Authentication & Authorization Subsystem
**Components**:
- AuthController (showLogin, login, logout)
- Multi-Guard System (8 guards)
- Rate Limiter (5 attempts, email|IP throttle)
- Company Isolation (validation, security questions)

**Responsibility**: User authentication and authorization

---

#### 2.2 Request Management Subsystem
**Components**:
- VehicleRequestController (CRUD, approve, reject, complete)
- Approval Engine (workflow validation, status transitions)
- Trip Tracking (startTrip, endTrip, activeTrips, trackTrip)

**Responsibility**: Vehicle request lifecycle management

---

#### 2.3 Fuel Management Subsystem
**Components**:
- FuelRequestController (submit, approve, reject)
- FuelCardController (request, approve, distribute)
- Consumption Analyzer (KM/L calculation, baseline comparison, anomaly flagging)

**Responsibility**: Fuel request processing and anomaly detection

---

#### 2.4 Complaint Management Subsystem
**Components**:
- ComplaintController (submit, view, reply)
- AI Triage Engine (categorize, risk score, sentiment analysis)
- Resolution Tracker (status tracking, reply management, reporting)

**Responsibility**: Complaint submission, triage, and resolution

---

#### 2.5 Fleet Management Subsystem
**Components**:
- VehicleController (list, create, update status)
- DriverController (list, create, validate license)
- Availability Manager (sync availability, mark busy/available)
- Health Scoring (calculate score, track mileage, monitor complaints)

**Responsibility**: Vehicle and driver management

---

#### 2.6 Notification & Reporting Subsystem
**Components**:
- NotificationController (get, mark read, delete)
- ReportController (generate, export PDF, export Excel)
- Notification Engine (create notifications, polymorphic users, track links)
- Report Engine (filter data, calculate stats, format output)

**Responsibility**: System notifications and report generation

---

#### 2.7 Settings & Configuration Subsystem
**Components**:
- SettingsController (get, update, upload logo)
- Branding Engine (company colors, logo management, social links)
- AI Config Engine (anomaly threshold, health thresholds, enable/disable AI)

**Responsibility**: System configuration and company branding

---

### 3. BUSINESS LOGIC LAYER

#### 3.1 Smart Processing Service
**Components**:
- SmartFleetEngine (5 main methods)
- MaintenancePredictorService (nightly analysis)
- AI Processing Logic (anomaly detection, health scoring, complaint triage, maintenance prediction)

**Responsibility**: AI/ML processing and intelligent decision-making

---

#### 3.2 Validation & Rules
**Components**:
- Driver Compatibility (canDrive, stage validation, category validation)
- Request Validation (availability check, permission check, status validation)
- Fuel Validation (consumption check, anomaly detection, price validation)

**Responsibility**: Business rule enforcement

---

#### 3.3 Event Handling
**Components**:
- Model Events (created, updated, deleted)
- Event Listeners (ComplaintCreated, RequestApproved, FuelRequested)
- Event Dispatcher (trigger listeners, queue jobs, log events)

**Responsibility**: Event-driven architecture

---

### 4. PERSISTENCE LAYER

#### 4.1 Authentication Models
- SuperAdmin, Admin, Director, VehicleManager, FuelActor, DepartmentHead, Employee, Driver

#### 4.2 Organizational Models
- Department, Employee

#### 4.3 Fleet Models
- Vehicle/Car, Driver

#### 4.4 Request Models
- VehicleRequest, EmployeeRequest

#### 4.5 Fuel Models
- FuelRequest, FuelCardPickup

#### 4.6 Complaint Models
- Complaint, ComplaintReply

#### 4.7 Notification Models
- Notification, Report

#### 4.8 Settings Models
- Settings, SettingSup

---

### 5. DATA LAYER

**Components**:
- MySQL Database (30+ tables, relationships, indexes, constraints)
- Cache Layer (settings cache, query cache, session cache)

**Responsibility**: Data storage and retrieval

---

## Subsystem Dependencies

```
Presentation Layer
    ↓
Application Layer (7 Subsystems)
    ↓
Business Logic Layer
    ↓
Persistence Layer
    ↓
Data Layer
```

**Cross-Subsystem Dependencies**:
```
Request Subsystem → Fleet Subsystem (vehicle/driver assignment)
Request Subsystem → Fuel Subsystem (fuel request creation)
Fuel Subsystem → Smart Processing (anomaly detection)
Complaint Subsystem → Smart Processing (AI triage)
All Subsystems → Notification Subsystem (notifications)
All Subsystems → Settings Subsystem (configuration)
```

---

## Subsystem Interaction Patterns

### 1. Request Approval Flow
```
Request Subsystem
    ↓ (approval)
Fleet Subsystem (assign vehicle/driver)
    ↓ (assignment)
Fuel Subsystem (fuel request)
    ↓ (analysis)
Smart Processing (anomaly detection)
    ↓ (result)
Notification Subsystem (notify user)
```

### 2. Complaint Processing Flow
```
Complaint Subsystem (submit)
    ↓ (trigger)
Smart Processing (AI triage)
    ↓ (categorize)
Complaint Subsystem (update)
    ↓ (notify)
Notification Subsystem (send alert)
```

### 3. Fuel Anomaly Detection Flow
```
Fuel Subsystem (submit request)
    ↓ (trigger)
Smart Processing (analyze consumption)
    ↓ (detect anomaly)
Fuel Subsystem (flag anomaly)
    ↓ (alert)
Notification Subsystem (notify FuelActor)
```

---

## Subsystem Responsibilities Matrix

| Subsystem | Create | Read | Update | Delete | Validate | Notify |
|-----------|--------|------|--------|--------|----------|--------|
| Auth | ✓ | ✓ | ✓ | ✓ | ✓ | - |
| Request | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| Fuel | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| Complaint | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| Fleet | ✓ | ✓ | ✓ | ✓ | ✓ | - |
| Notification | ✓ | ✓ | ✓ | ✓ | - | - |
| Settings | - | ✓ | ✓ | - | ✓ | - |
| Smart Processing | - | ✓ | ✓ | - | ✓ | - |

---

## Conclusion

The VMS is decomposed into **5 architectural layers** with **7 application subsystems**:

1. **Presentation Layer**: User interfaces (Web, API, Public Pages)
2. **Application Layer**: 7 subsystems handling specific domains
3. **Business Logic Layer**: Smart processing, validation, event handling
4. **Persistence Layer**: 8 model groups (Auth, Org, Fleet, Request, Fuel, Complaint, Notification, Settings)
5. **Data Layer**: MySQL database and caching

Each subsystem has clear responsibilities, dependencies, and interaction patterns.
