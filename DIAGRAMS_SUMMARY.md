# VMS: Persistence Modeling & Subsystem Decomposition Diagrams

## 📊 Two Main Diagrams Created

### 1️⃣ **Persistence Modeling Diagram (ER Diagram)**
**File**: `VMS_ER_Diagram.puml`

#### What it shows:
- **Entities** (Tables) - All database tables
- **Attributes** (Columns) - Fields in each table
- **Primary Keys (PK)** - Unique identifiers
- **Foreign Keys (FK)** - Relationships between tables
- **Cardinality** - 1:1, 1:M, M:M relationships

#### Entities Included:

**Authentication Entities (8)**
```
SuperAdmin → Global access
Admin → Company-scoped
Director → Company-scoped
DepartmentHead → Department-scoped
Employee → Department-scoped
Driver → Company-scoped
VehicleManager → Company-scoped
FuelActor → Company-scoped
```

**Organizational Entities (2)**
```
Department → Organizational unit
Employee → Staff member
```

**Fleet Entities (2)**
```
Vehicle → Fleet asset
Driver → Vehicle operator
```

**Request Entities (2)**
```
VehicleRequest → Vehicle request workflow
EmployeeRequest → Employee request workflow
```

**Fuel Entities (2)**
```
FuelRequest → Fuel consumption tracking
FuelCardPickup → Fuel card distribution
```

**Complaint Entities (2)**
```
Complaint → Issue tracking
ComplaintReply → Response tracking
```

**Notification Entities (2)**
```
Notification → System notifications
Report → Generated reports
```

**Settings Entities (2)**
```
Settings → Company configuration
SettingSup → Global AI configuration
```

#### Key Relationships:

```
[Employee] ──submits──> [VehicleRequest] <──assigns── [Vehicle]
                              ↓
                         [Driver]
                              ↓
                        [FuelRequest]
                              ↓
                        [Complaint]
                              ↓
                      [Notification]
```

#### How to Read:
- **Boxes** = Tables/Entities
- **Lines** = Relationships
- **PK** = Primary Key (unique identifier)
- **FK** = Foreign Key (reference to another table)
- **1:1** = One-to-One relationship
- **1:M** = One-to-Many relationship
- **M:M** = Many-to-Many relationship

---

### 2️⃣ **Subsystem Decomposition Diagram (Component/Block Diagram)**
**File**: `VMS_Subsystem_Block_Diagram.puml`

#### What it shows:
- **Subsystems** (Blocks) - Major system components
- **Components** (Sub-blocks) - Smaller units within subsystems
- **Connections** (Arrows) - Communication between subsystems
- **Data Flow** - How data moves through the system

#### Subsystems Included:

**Presentation Layer**
```
┌─ User Interface
   ├─ Web Interface
   ├─ API Endpoints
   └─ Public Pages
```

**Application Layer (7 Subsystems)**
```
┌─ Authentication Subsystem
   ├─ AuthController
   ├─ Multi-Guard System
   └─ Rate Limiter

┌─ Request Management Subsystem
   ├─ VehicleRequestController
   ├─ Approval Engine
   └─ Trip Tracking

┌─ Fuel Management Subsystem
   ├─ FuelRequestController
   ├─ Consumption Analyzer
   └─ Anomaly Detection

┌─ Complaint Management Subsystem
   ├─ ComplaintController
   ├─ AI Triage Engine
   └─ Resolution Tracker

┌─ Fleet Management Subsystem
   ├─ VehicleController
   ├─ DriverController
   ├─ Availability Manager
   └─ Health Scoring

┌─ Notification Subsystem
   ├─ NotificationController
   └─ Notification Engine

┌─ Settings Subsystem
   ├─ SettingsController
   ├─ Branding Engine
   └─ AI Config Engine
```

**Business Logic Layer (3 Subsystems)**
```
┌─ Smart Processing Service
   ├─ SmartFleetEngine
   ├─ MaintenancePredictorService
   └─ AI Processing Logic

┌─ Validation & Rules
   ├─ Driver Compatibility
   ├─ Request Validation
   └─ Fuel Validation

┌─ Event Handling
   ├─ Model Events
   ├─ Event Listeners
   └─ Event Dispatcher
```

**Persistence Layer (8 Model Groups)**
```
┌─ Authentication Models (8 models)
┌─ Organizational Models (2 models)
┌─ Fleet Models (2 models)
┌─ Request Models (2 models)
┌─ Fuel Models (2 models)
┌─ Complaint Models (2 models)
┌─ Notification Models (2 models)
┌─ Settings Models (2 models)
```

**Data Layer**
```
┌─ Data Storage
   ├─ MySQL Database
   └─ Cache Layer
```

#### Key Data Flows:

**Vehicle Request Flow**
```
[User Interface]
    ↓
[Authentication Subsystem]
    ↓
[Request Management Subsystem]
    ↓
[Fleet Management Subsystem] (assign vehicle/driver)
    ↓
[Fuel Management Subsystem] (create fuel request)
    ↓
[Smart Processing Service] (analyze consumption)
    ↓
[Notification Subsystem] (notify user)
    ↓
[Data Storage] (persist data)
```

**Complaint Processing Flow**
```
[User Interface]
    ↓
[Complaint Management Subsystem]
    ↓
[Smart Processing Service] (AI triage)
    ↓
[Notification Subsystem] (notify)
    ↓
[Data Storage] (persist)
```

**Fuel Anomaly Detection Flow**
```
[Fuel Management Subsystem]
    ↓
[Smart Processing Service] (analyze)
    ↓
[Complaint Management Subsystem] (if anomaly)
    ↓
[Notification Subsystem] (alert)
    ↓
[Data Storage] (persist)
```

---

## 🎯 How to View the Diagrams

### **Option 1: PlantUML Online (Recommended)**
```
1. Go to: https://www.plantuml.com/plantuml/uml/
2. Copy code from: VMS_ER_Diagram.puml or VMS_Subsystem_Block_Diagram.puml
3. Paste into editor
4. View diagram
5. Export as PNG/SVG
```

### **Option 2: VS Code Extension**
```
1. Install: "PlantUML" extension
2. Open: VMS_ER_Diagram.puml or VMS_Subsystem_Block_Diagram.puml
3. Right-click → "Preview Current Diagram"
4. View in side panel
```

### **Option 3: Command Line**
```bash
# Install PlantUML
npm install -g plantuml

# Generate PNG
plantuml VMS_ER_Diagram.puml -o output.png
plantuml VMS_Subsystem_Block_Diagram.puml -o output.png
```

---

## 📋 Diagram Comparison

| Aspect | ER Diagram | Block Diagram |
|--------|-----------|---------------|
| **Shows** | Database structure | System architecture |
| **Entities** | Tables & columns | Subsystems & components |
| **Relationships** | Foreign keys | Data flow & communication |
| **Focus** | Data persistence | System organization |
| **Use Case** | Database design | System design |
| **Audience** | DBAs, Backend devs | Architects, All devs |

---

## 🔍 Key Insights

### From ER Diagram:
- **30+ Tables** organized into 8 model groups
- **Multi-tenancy** via `company_name` field
- **Polymorphic relationships** for flexible complaints/notifications
- **Status machines** for workflow states
- **JSON storage** for complex configurations

### From Block Diagram:
- **5 Architectural Layers** (Presentation → Data)
- **7 Application Subsystems** handling specific domains
- **3 Business Logic Subsystems** for processing
- **8 Persistence Model Groups** for data storage
- **Clear separation of concerns** between layers

---

## 📚 Related Documents

1. **PERSISTENCE_GUIDE.md** - Detailed persistence layer documentation
2. **ACTORS_ANALYSIS.md** - 9 actors and their roles
3. **HOW_TO_VIEW_DIAGRAMS.md** - Multiple ways to view diagrams
4. **VMS_ER_Diagram.puml** - Entity-Relationship Diagram (PlantUML)
5. **VMS_Subsystem_Block_Diagram.puml** - Component/Block Diagram (PlantUML)

---

## ✅ Summary

You now have:

1. **ER Diagram** showing:
   - All 30+ database tables
   - All attributes and keys
   - All relationships and cardinality
   - Multi-tenancy structure

2. **Block Diagram** showing:
   - 5 architectural layers
   - 7 application subsystems
   - 3 business logic subsystems
   - Data flow between components
   - System organization

Both diagrams work together to provide a complete picture of the VMS architecture!
