# VMS: Actors Interaction & Use Case Diagram

```mermaid
graph TB
    subgraph Global["🌍 Global Level"]
        SA["🦸 SuperAdmin<br/>━━━━━━━━━━━━<br/>• Configure AI thresholds<br/>• View all companies<br/>• Platform settings<br/>• Global analytics"]
    end

    subgraph Company["🏢 Company Level"]
        Admin["👔 Admin<br/>━━━━━━━━━━━━<br/>• Manage users<br/>• Company settings<br/>• Branding config<br/>• Company reports"]
        
        Director["👨‍💼 Director<br/>━━━━━━━━━━━━<br/>• Approve requests<br/>• Approve fuel cards<br/>• Executive reports<br/>• Strategic decisions"]
        
        VehMgr["🚗 VehicleManager<br/>━━━━━━━━━━━━<br/>• Assign vehicles<br/>• Track trips<br/>• Manage availability<br/>• Trip reports"]
        
        FuelActor["⛽ FuelActor<br/>━━━━━━━━━━━━<br/>• Approve fuel requests<br/>• Detect anomalies<br/>• Manage fuel cards<br/>• Fuel reports"]
        
        DeptHead["👨‍💼 DepartmentHead<br/>━━━━━━━━━━━━<br/>• Approve dept requests<br/>• Manage employees<br/>• Submit complaints<br/>• Dept reports"]
        
        Employee["👨‍💻 Employee<br/>━━━━━━━━━━━━<br/>• Submit requests<br/>• Submit complaints<br/>• View status<br/>• Receive notifications"]
        
        Driver["🚗 Driver<br/>━━━━━━━━━━━━<br/>• Request fuel<br/>• Submit complaints<br/>• Track trips<br/>• View assignments"]
    end

    subgraph Public["🌐 Public"]
        PublicUser["👤 PublicUser<br/>━━━━━━━━━━━━<br/>• Browse pages<br/>• View info<br/>• Contact company"]
    end

    %% Hierarchical relationships
    SA -->|manages| Admin
    Admin -->|oversees| Director
    Admin -->|manages| VehMgr
    Admin -->|manages| FuelActor
    Admin -->|manages| DeptHead
    
    %% Approval workflows
    Director -->|approves| VehMgr
    DeptHead -->|approves| Employee
    Employee -->|submits| VehMgr
    VehMgr -->|assigns| Driver
    
    %% Fuel workflow
    Driver -->|requests| FuelActor
    FuelActor -->|approves| Director
    Director -->|authorizes| FuelActor
    
    %% Complaint workflow
    Driver -->|submits| DeptHead
    Employee -->|submits| DeptHead
    DeptHead -->|submits| Admin
    
    %% Public access
    PublicUser -->|views| Company
    
    style SA fill:#FFE082,stroke:#F57F17,stroke-width:2px
    style Admin fill:#B3E5FC,stroke:#01579B,stroke-width:2px
    style Director fill:#C8E6C9,stroke:#1B5E20,stroke-width:2px
    style VehMgr fill:#F8BBD0,stroke:#880E4F,stroke-width:2px
    style FuelActor fill:#D1C4E9,stroke:#311B92,stroke-width:2px
    style DeptHead fill:#FFCCBC,stroke:#BF360C,stroke-width:2px
    style Employee fill:#C0CAF5,stroke:#1A237E,stroke-width:2px
    style Driver fill:#B2DFDB,stroke:#004D40,stroke-width:2px
    style PublicUser fill:#F5F5F5,stroke:#616161,stroke-width:2px
```

---

## Vehicle Request Workflow (Actor-Based)

```mermaid
sequenceDiagram
    participant E as Employee
    participant DH as DepartmentHead
    participant D as Director
    participant VM as VehicleManager
    participant Dr as Driver
    participant FA as FuelActor
    participant AI as SmartFleetEngine

    E->>DH: 1. Submit VehicleRequest
    Note over DH: Review request details
    DH->>D: 2. Forward for approval
    Note over D: Verify resources available
    D->>VM: 3. Approve & assign
    Note over VM: Select Vehicle + Driver
    VM->>Dr: 4. Assign trip
    Note over Dr: Receive assignment
    Dr->>FA: 5. Request fuel
    Note over FA: Check consumption baseline
    FA->>AI: 6. Analyze fuel request
    AI->>FA: 7. Return anomaly status
    FA->>D: 8. Approve fuel card
    Note over D: Authorize fuel distribution
    D->>Dr: 9. Fuel card ready
    Note over Dr: Execute trip
    Dr->>VM: 10. Start trip
    Note over VM: Record initial fuel
    Dr->>VM: 11. End trip
    Note over VM: Record final fuel
    VM->>E: 12. Trip completed notification
```

---

## Fuel Request Workflow (Actor-Based)

```mermaid
sequenceDiagram
    participant Dr as Driver
    participant FA as FuelActor
    participant AI as SmartFleetEngine
    participant D as Director

    Dr->>FA: 1. Submit FuelRequest
    Note over FA: Current mileage & fuel level
    FA->>AI: 2. Analyze consumption
    AI->>AI: Calculate consumption rate
    AI->>AI: Compare with baseline
    AI->>FA: 3. Return analysis
    
    alt Anomaly Detected
        FA->>FA: Flag as suspicious
        FA->>D: Alert Director
        Note over D: Review anomaly
        D->>FA: Approve/Reject
    else Normal
        FA->>D: 4. Request fuel card approval
        Note over D: Verify amount
        D->>FA: 5. Approve fuel card
        FA->>Dr: 6. Fuel card ready
    end
```

---

## Complaint Workflow (Actor-Based)

```mermaid
sequenceDiagram
    participant Dr as Driver/Employee
    participant DH as DepartmentHead
    participant AI as SmartFleetEngine
    participant Admin as Admin
    participant D as Director

    Dr->>DH: 1. Submit Complaint
    Note over DH: Receive complaint
    DH->>AI: 2. Trigger AI Triage
    AI->>AI: Categorize complaint
    AI->>AI: Calculate risk score
    AI->>AI: Analyze sentiment
    AI->>DH: 3. Return triage results
    DH->>Admin: 4. Forward to Admin
    Note over Admin: Review categorization
    Admin->>D: 5. Escalate if high-risk
    Note over D: Make decision
    D->>DH: 6. Send resolution
    DH->>Dr: 7. Notify complainant
```

---

## Actor Permissions Matrix

```mermaid
graph LR
    subgraph Permissions["Actor Permissions"]
        direction TB
        
        SA["SuperAdmin<br/>━━━━━━━━━━━━<br/>✓ All companies<br/>✓ Global settings<br/>✓ AI config<br/>✓ Platform reports"]
        
        Admin["Admin<br/>━━━━━━━━━━━━<br/>✓ Company users<br/>✓ Company settings<br/>✓ Branding<br/>✓ Company reports"]
        
        Director["Director<br/>━━━━━━━━━━━━<br/>✓ Approve requests<br/>✓ Approve fuel<br/>✓ Executive reports<br/>✓ Strategic view"]
        
        VehMgr["VehicleManager<br/>━━━━━━━━━━━━<br/>✓ Assign vehicles<br/>✓ Track trips<br/>✓ Manage availability<br/>✓ Trip reports"]
        
        FuelActor["FuelActor<br/>━━━━━━━━━━━━<br/>✓ Approve fuel<br/>✓ Detect anomalies<br/>✓ Fuel cards<br/>✓ Fuel reports"]
        
        DeptHead["DepartmentHead<br/>━━━━━━━━━━━━<br/>✓ Approve dept req<br/>✓ Manage employees<br/>✓ Submit complaints<br/>✓ Dept reports"]
        
        Employee["Employee<br/>━━━━━━━━━━━━<br/>✓ Submit requests<br/>✓ Submit complaints<br/>✓ View status<br/>✓ Notifications"]
        
        Driver["Driver<br/>━━━━━━━━━━━━<br/>✓ Request fuel<br/>✓ Submit complaints<br/>✓ Track trips<br/>✓ View assignments"]
    end
    
    style SA fill:#FFE082
    style Admin fill:#B3E5FC
    style Director fill:#C8E6C9
    style VehMgr fill:#F8BBD0
    style FuelActor fill:#D1C4E9
    style DeptHead fill:#FFCCBC
    style Employee fill:#C0CAF5
    style Driver fill:#B2DFDB
```

---

## Use Cases by Actor

### SuperAdmin Use Cases
```
1. Configure AI Thresholds
   - Set fuel anomaly detection threshold
   - Set vehicle health critical/warning levels
   - Enable/disable AI features

2. Monitor Platform
   - View all companies
   - Access global analytics
   - Review system logs

3. Manage Global Settings
   - Platform branding
   - Email configurations
   - System maintenance
```

### Admin Use Cases
```
1. Manage Company Users
   - Create/edit/delete employees
   - Create/edit/delete drivers
   - Assign roles and permissions

2. Configure Company
   - Set company branding (logo, colors)
   - Configure social links
   - Set company policies

3. Generate Reports
   - Company-wide analytics
   - User activity reports
   - Financial reports
```

### Director Use Cases
```
1. Approve Requests
   - Review vehicle requests
   - Approve/reject requests
   - Assign resources

2. Authorize Fuel
   - Approve fuel card pickups
   - Review fuel anomalies
   - Authorize fuel distribution

3. Strategic Oversight
   - View executive dashboard
   - Access analytics
   - Make strategic decisions
```

### VehicleManager Use Cases
```
1. Manage Vehicle Requests
   - View pending requests
   - Assign vehicles and drivers
   - Track request status

2. Track Trips
   - View active trips
   - Monitor trip progress
   - Start/end trips

3. Manage Availability
   - Update vehicle status
   - Update driver availability
   - Sync resources
```

### FuelActor Use Cases
```
1. Process Fuel Requests
   - Review fuel requests
   - Approve/reject requests
   - Track consumption

2. Detect Anomalies
   - Review anomaly alerts
   - Investigate suspicious patterns
   - Report findings

3. Manage Fuel Cards
   - Distribute fuel cards
   - Track card usage
   - Generate fuel reports
```

### DepartmentHead Use Cases
```
1. Approve Department Requests
   - Review employee requests
   - Approve/reject requests
   - Forward to Director

2. Manage Department
   - View employees
   - Assign responsibilities
   - Monitor performance

3. Handle Complaints
   - Receive complaints
   - Submit complaints
   - Track resolution
```

### Employee Use Cases
```
1. Request Vehicles
   - Submit vehicle request
   - Specify trip details
   - Track request status

2. Submit Complaints
   - Report vehicle issues
   - Report driver issues
   - Track complaint status

3. View Notifications
   - Receive request updates
   - View trip status
   - Access dashboard
```

### Driver Use Cases
```
1. Request Fuel
   - Submit fuel request
   - Provide mileage info
   - Track fuel approval

2. Report Issues
   - Submit vehicle complaints
   - Report maintenance needs
   - Provide feedback

3. Execute Trips
   - View assignments
   - Start trip
   - End trip
   - Track fuel consumption
```

---

## Actor Interaction Map

```
┌─────────────────────────────────────────────────────────────┐
│                      SUPER ADMIN                            │
│              (Global Configuration & Monitoring)            │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│                        ADMIN                                │
│              (Company Operations Management)                │
└─────────────────────────────────────────────────────────────┘
                            ↓
        ┌───────────────────┬───────────────────┐
        ↓                   ↓                   ↓
    DIRECTOR            VEHICLE MANAGER      FUEL ACTOR
  (Approvals)          (Fleet Operations)   (Fuel Management)
        ↓                   ↓                   ↓
        └───────────────────┼───────────────────┘
                            ↓
                    DEPARTMENT HEAD
                  (Department Management)
                            ↓
        ┌───────────────────┴───────────────────┐
        ↓                                       ↓
    EMPLOYEE                               DRIVER
  (Request Initiator)                   (Execution)
        ↓                                       ↓
        └───────────────────┬───────────────────┘
                            ↓
                    PUBLIC USER
                  (Information Access)
```

---

## Actor Responsibilities Summary

| Actor | Primary Role | Key Responsibility | Approval Authority |
|-------|---|---|---|
| SuperAdmin | Platform Admin | Global configuration | None (highest) |
| Admin | Company Admin | Company operations | SuperAdmin |
| Director | Executive | Strategic approvals | Admin |
| VehicleManager | Fleet Ops | Vehicle assignments | Director |
| FuelActor | Fuel Mgmt | Fuel distribution | Director |
| DepartmentHead | Dept Mgmt | Department operations | Director |
| Employee | Requester | Submit requests | DepartmentHead |
| Driver | Executor | Execute trips | VehicleManager |
| PublicUser | Visitor | Browse info | None |

---

## Data Flow Between Actors

### Vehicle Request Flow
```
Employee (creates)
    ↓
DepartmentHead (approves)
    ↓
Director (approves)
    ↓
VehicleManager (assigns)
    ↓
Driver (executes)
    ↓
FuelActor (fuel approval)
    ↓
Director (fuel authorization)
    ↓
Driver (receives fuel)
```

### Complaint Flow
```
Driver/Employee (submits)
    ↓
DepartmentHead (receives)
    ↓
SmartFleetEngine (AI triage)
    ↓
Admin (reviews)
    ↓
Director (decides)
    ↓
DepartmentHead (implements)
    ↓
Driver/Employee (notified)
```

### Fuel Request Flow
```
Driver (requests)
    ↓
FuelActor (reviews)
    ↓
SmartFleetEngine (analyzes)
    ↓
FuelActor (approves/rejects)
    ↓
Director (fuel card auth)
    ↓
FuelActor (distributes)
    ↓
Driver (receives)
```

---

## Key Interactions

### 1. Request Approval Chain
- **Initiator**: Employee
- **First Approver**: DepartmentHead
- **Final Approver**: Director
- **Executor**: VehicleManager → Driver

### 2. Fuel Authorization Chain
- **Requester**: Driver
- **Reviewer**: FuelActor
- **Analyzer**: SmartFleetEngine (AI)
- **Authorizer**: Director
- **Distributor**: FuelActor

### 3. Complaint Resolution Chain
- **Submitter**: Driver/Employee/DepartmentHead
- **Analyzer**: SmartFleetEngine (AI Triage)
- **Reviewer**: Admin
- **Decider**: Director
- **Implementer**: DepartmentHead

### 4. Company Management Chain
- **Owner**: SuperAdmin
- **Manager**: Admin
- **Overseers**: Director, VehicleManager, FuelActor
- **Operators**: DepartmentHead, Employee, Driver

---

## Conclusion

The **9 actors** form a hierarchical structure with clear approval chains:
- **1 Global**: SuperAdmin
- **1 Company Admin**: Admin
- **3 Approvers**: Director, VehicleManager, FuelActor
- **2 Managers**: DepartmentHead, Employee
- **1 Executor**: Driver
- **1 Public**: PublicUser

Each actor has specific responsibilities and interacts with others through well-defined workflows.
