# VMS Persistence Modeling & Subsystem Decomposition Diagram

```mermaid
graph TB
    subgraph Fleet["🚗 Fleet Management Subsystem"]
        Vehicle["<b>Vehicle/Car</b><br/>━━━━━━━━━━━━<br/>• id<br/>• name<br/>• plate_number<br/>• fuel_capacity<br/>• mileage<br/>• health_score<br/>• ai_status<br/>• is_available"]
        Driver["<b>Driver</b><br/>━━━━━━━━━━━━<br/>• id<br/>• name<br/>• license_number<br/>• license_category<br/>• license_stage<br/>• available<br/>• assigned_car_id"]
        Vehicle -->|1:1 Assignment| Driver
    end

    subgraph Request["📋 Request Management Subsystem"]
        VR["<b>VehicleRequest</b><br/>━━━━━━━━━━━━<br/>• id<br/>• employee_id<br/>• department_head_id<br/>• director_id<br/>• vehicle_id<br/>• driver_id<br/>• status<br/>• trip_status<br/>• start_at/end_at<br/>• start_location<br/>• end_location"]
        ER["<b>EmployeeRequest</b><br/>━━━━━━━━━━━━<br/>• id<br/>• employee_id<br/>• vehicle_id<br/>• driver_id<br/>• status<br/>• trip_status"]
        Workflow["<b>Approval Workflow</b><br/>━━━━━━━━━━━━<br/>pending → approved<br/>→ completed/rejected"]
        VR --> Workflow
        ER --> Workflow
    end

    subgraph Fuel["⛽ Fuel Management Subsystem"]
        FR["<b>FuelRequest</b><br/>━━━━━━━━━━━━<br/>• id<br/>• driver_id<br/>• car_id<br/>• liters_requested<br/>• liters_given<br/>• current_mileage<br/>• consumption_rate<br/>• is_anomaly<br/>• price_per_liter<br/>• total_price"]
        FCP["<b>FuelCardPickup</b><br/>━━━━━━━━━━━━<br/>• id<br/>• director_id<br/>• fuel_actor_id<br/>• amount<br/>• status<br/>• approved_date"]
        Anomaly["<b>Anomaly Detection</b><br/>━━━━━━━━━━━━<br/>• Consumption Analysis<br/>• Baseline Comparison<br/>• Theft/Leak Detection"]
        FR --> Anomaly
    end

    subgraph Complaint["🚨 Complaint Management Subsystem"]
        Comp["<b>Complaint</b><br/>━━━━━━━━━━━━<br/>• id<br/>• complainer_id<br/>• complainer_type<br/>• subject<br/>• message<br/>• status<br/>• priority<br/>• ai_category<br/>• ai_risk_score<br/>• ai_sentiment"]
        Reply["<b>ComplaintReply</b><br/>━━━━━━━━━━━━<br/>• id<br/>• complaint_id<br/>• responder_id<br/>• message"]
        Triage["<b>AI Triage</b><br/>━━━━━━━━━━━━<br/>• Categorization<br/>• Risk Scoring<br/>• Sentiment Analysis"]
        Comp --> Reply
        Comp --> Triage
    end

    subgraph Org["👥 Organizational Structure Subsystem"]
        Dept["<b>Department</b><br/>━━━━━━━━━━━━<br/>• id<br/>• name<br/>• company_name<br/>• head_id"]
        Emp["<b>Employee</b><br/>━━━━━━━━━━━━<br/>• id<br/>• name<br/>• email<br/>• department_id<br/>• company_name"]
        DH["<b>DepartmentHead</b><br/>━━━━━━━━━━━━<br/>• id<br/>• name<br/>• department_id<br/>• company_name"]
        Dir["<b>Director</b><br/>━━━━━━━━━━━━<br/>• id<br/>• name<br/>• company_name"]
        Dept -->|has| DH
        Dept -->|has| Emp
    end

    subgraph Auth["🔐 Authentication & Authorization Subsystem"]
        Admin["<b>Admin</b><br/>━━━━━━━━━━━━<br/>Guard: admin<br/>• company_name"]
        SA["<b>SuperAdmin</b><br/>━━━━━━━━━━━━<br/>Guard: super_admin<br/>• global access"]
        VM["<b>VehicleManager</b><br/>━━━━━━━━━━━━<br/>Guard: vehicle_manager<br/>• company_name"]
        FA["<b>FuelActor</b><br/>━━━━━━━━━━━━<br/>Guard: fuel_actor<br/>• employee_id"]
        AuthGuard["<b>Multi-Guard Auth</b><br/>━━━━━━━━━━━━<br/>7 Guards Total<br/>Rate Limiting<br/>Company Isolation"]
        Admin --> AuthGuard
        SA --> AuthGuard
        VM --> AuthGuard
        FA --> AuthGuard
    end

    subgraph Notif["📢 Notification & Reporting Subsystem"]
        Notif["<b>Notification</b><br/>━━━━━━━━━━━━<br/>• id<br/>• user_id<br/>• user_type<br/>• type<br/>• message<br/>• link<br/>• is_read"]
        Report["<b>Report</b><br/>━━━━━━━━━━━━<br/>• id<br/>• title<br/>• filters (JSON)<br/>• statistics (JSON)<br/>• created_by<br/>• company_name"]
        NL["<b>NotificationLink</b><br/>━━━━━━━━━━━━<br/>• notification_id<br/>• link_type<br/>• link_id"]
        Notif --> NL
    end

    subgraph Settings["⚙️ Settings & Configuration Subsystem"]
        Set["<b>Settings</b><br/>━━━━━━━━━━━━<br/>• company_name<br/>• logo_path<br/>• colors (JSON)<br/>• social_links<br/>• carousel_images"]
        SupSet["<b>SettingSup</b><br/>━━━━━━━━━━━━<br/>• ai_enabled<br/>• ai_fuel_anomaly_threshold<br/>• ai_health_critical_threshold<br/>• ai_health_warning_threshold"]
    end

    subgraph Smart["🤖 Smart Processing Subsystem"]
        Engine["<b>SmartFleetEngine</b><br/>━━━━━━━━━━━━<br/>• analyzeFuelRequest()<br/>• updateCarFuelBaseline()<br/>• updateVehicleHealth()<br/>• syncAvailability()<br/>• triageComplaint()"]
        Maint["<b>MaintenancePredictorService</b><br/>━━━━━━━━━━━━<br/>• runNightlyAnalysis()<br/>• checkForServiceNeed()"]
        AI["<b>AI Processing Logic</b><br/>━━━━━━━━━━━━<br/>• Anomaly Detection<br/>• Health Scoring<br/>• Complaint Triage<br/>• Maintenance Prediction"]
        Engine --> AI
        Maint --> AI
    end

    %% Cross-subsystem relationships
    Vehicle -.->|tracks fuel| FR
    VR -.->|requests| Vehicle
    VR -.->|assigns| Driver
    FR -.->|submitted by| Driver
    Comp -.->|about vehicle| Vehicle
    Engine -.->|analyzes| FR
    Engine -.->|updates health| Vehicle
    Engine -.->|triages| Comp
    Notif -.->|notifies on| VR
    Notif -.->|notifies on| FR
    Emp -.->|submits| VR
    DH -.->|approves| VR
    Dir -.->|approves| VR

    style Fleet fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style Request fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style Fuel fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style Complaint fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style Org fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style Auth fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style Notif fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style Settings fill:#E1F5FF,stroke:#01579B,stroke-width:2px
    style Smart fill:#F3E5F5,stroke:#4A148C,stroke-width:2px
```

---

## Subsystem Decomposition Summary

| # | Subsystem | Purpose | Key Entities |
|---|-----------|---------|--------------|
| 1 | **Fleet Management** | Vehicle & Driver tracking | Vehicle, Driver |
| 2 | **Request Management** | Multi-level approval workflows | VehicleRequest, EmployeeRequest |
| 3 | **Fuel Management** | Fuel consumption & anomaly detection | FuelRequest, FuelCardPickup |
| 4 | **Complaint Management** | Issue tracking with AI triage | Complaint, ComplaintReply |
| 5 | **Organizational Structure** | Company hierarchy | Department, Employee, DepartmentHead, Director |
| 6 | **Authentication & Authorization** | Multi-guard auth system | Admin, SuperAdmin, VehicleManager, FuelActor |
| 7 | **Notification & Reporting** | Alerts & report generation | Notification, Report, NotificationLink |
| 8 | **Settings & Configuration** | Company branding & AI config | Settings, SettingSup |
| 9 | **Smart Processing** | AI/ML services | SmartFleetEngine, MaintenancePredictorService |

---

## Data Flow: Vehicle Request Lifecycle

```
1. Employee submits VehicleRequest
   ↓
2. DepartmentHead approves
   ↓
3. Director assigns Vehicle + Driver
   ↓
4. SmartFleetEngine syncAvailability()
   ↓
5. Notification sent to Employee
   ↓
6. Trip starts with initial fuel
   ↓
7. SmartFleetEngine analyzeFuelRequest()
   ↓
8. If anomaly detected → Complaint filed
   ↓
9. SmartFleetEngine triageComplaint()
   ↓
10. Report generated for analytics
```

---

## Persistence Patterns

### 1. **Eloquent ORM**
- Direct model-to-table mapping
- Automatic timestamps (created_at, updated_at)

### 2. **Relationships**
- One-to-One: Vehicle ↔ Driver
- One-to-Many: Department → Employees
- Many-to-Many: Requests ↔ Vehicles/Drivers
- Polymorphic: Complaints, Notifications

### 3. **Multi-tenancy**
- `company_name` field on all user-facing entities
- Company isolation in queries

### 4. **State Machines**
- Status fields: pending → approved → completed
- Trip status: scheduled → started → finished

### 5. **JSON Storage**
- Complex configurations (colors, social links)
- Report filters and statistics

### 6. **Audit Trail**
- Receipt paths for fuel requests
- Notification links for tracking
- Complaint replies for history

---

## Key Relationships

```
Fleet Management
    ↓
Request Management ←→ Organizational Structure
    ↓                      ↓
Fuel Management ←→ Smart Processing
    ↓                      ↓
Complaint Management ←→ Notification & Reporting
    ↓
Authentication & Authorization
    ↓
Settings & Configuration
```

---

## Recommended Tools to View/Edit Diagrams

1. **Mermaid Live Editor** (Recommended)
   - URL: https://mermaid.live
   - Paste the mermaid code above
   - Export as PNG/SVG

2. **GitHub** (Free)
   - Commit this file to GitHub
   - Mermaid renders automatically

3. **VS Code Extensions**
   - Mermaid Preview
   - Markdown Preview Mermaid Support

4. **PlantUML Online**
   - URL: https://www.plantuml.com/plantuml/uml/
   - Use the .puml file created earlier

5. **Lucidchart** (Paid)
   - Import and customize further

6. **Draw.io** (Free)
   - Import SVG exports

---

## How to Use These Diagrams

1. **For Documentation**: Include in README or architecture docs
2. **For Onboarding**: Show new developers the system structure
3. **For Planning**: Identify subsystems affected by changes
4. **For Refactoring**: Understand dependencies before moving code
5. **For Testing**: Plan integration tests between subsystems
