# CHAPTER FOUR
## SYSTEM DESIGN

---

## 4.1. Introduction

Design represents a critical milestone in every software development lifecycle. It serves as the essential bridge connecting requirements analysis with actual implementation and testing phases. For any technological system, the design stage establishes the architectural foundation and defines the business logic that governs system behavior, particularly when handling complex or exceptional scenarios.

This chapter presents the architectural design of the Vehicle Management System, which forms the structural foundation of the entire application. The content provides comprehensive guidance for constructing the system and outlines the technical specifications required for successful implementation. The primary deliverable of this phase is the system specification document, which functions as an architectural blueprint guiding all subsequent development activities.

Our design methodology embraces object-oriented principles and leverages the Model-View-Controller (MVC) architectural pattern provided by the Laravel framework. The system integrates artificial intelligence capabilities through specialized services that enable intelligent fleet management operations. This chapter encompasses several key areas: identification of design challenges, application of proven design patterns, development of structural diagrams, database schema design, decomposition into manageable subsystems, and establishment of user interface design guidelines that ensure usability and accessibility

---

## 4.2. Design Issues

System design is the process of describing, organizing, and structuring system components at both the architectural and detailed design levels, transforming functional models from analysis into practical solutions. In the context of a Vehicle Management System with AI-powered fleet intelligence, several design issues must be addressed to ensure its success.

**Multi-tenancy and data isolation** are paramount; the platform must ensure complete separation of company data while maintaining a single codebase. **Trust and safety** are critical, necessitating a reliable verification process for drivers and a transparent rating system for vehicles and drivers. **Scalability** is essential, requiring a dynamic infrastructure that can handle multiple concurrent requests and load management to maintain performance during peak times.

**AI service integration** presents unique challenges, requiring asynchronous processing to avoid blocking user operations while providing intelligent fuel anomaly detection and complaint triage. **Real-time resource tracking** features, such as vehicle and driver availability synchronization, enhance the operational efficiency. **Complex approval workflows** must be managed through state machines and event-driven architecture to maintain integrity across multi-level approvals.

**Driver-vehicle compatibility** validation is vital, ensuring drivers are only assigned to vehicles matching their license category and stage. **Fuel consumption tracking** requires baseline calculations and anomaly detection to identify theft or vehicle issues. **Security and authentication** must be upheld with multi-guard systems for different actor types, ensuring role-based access control and data privacy compliance.

Addressing these design issues is crucial for creating a successful, secure, and user-friendly vehicle management platform that serves multiple organizations efficiently

---

## 4.3. Design Patterns

Software design patterns represent time-tested solutions to recurring challenges encountered during application development. For a Vehicle Management System enhanced with artificial intelligence capabilities, the strategic application of these patterns results in systems that are more resilient, easier to maintain, and capable of scaling effectively.

These patterns function as reusable blueprints addressing typical architectural challenges, establishing industry best practices while creating a shared vocabulary that facilitates clearer communication among development team members. Patterns fall into three primary classifications: **creational patterns** address object instantiation mechanisms; **structural patterns** govern the composition and organization of classes and objects; and **behavioral patterns** define interaction protocols and communication flows between objects.

The Vehicle Management System implements multiple established patterns throughout its architecture:

The **Model-View-Controller (MVC)** pattern divides application responsibilities across three distinct components - Models handle data representation through Eloquent ORM, Views manage presentation through Blade templates, and Controllers orchestrate request processing. This division ensures clear responsibility boundaries and enhances system maintainability.

The **Repository Pattern** isolates data access operations through dedicated service classes including `SmartFleetEngine` and `MaintenancePredictorService`, delivering improved testability and the flexibility to modify underlying data sources without affecting business logic.

The **Service Layer Pattern** extracts business logic into standalone services managing fuel analysis, complaint categorization, health assessment, and maintenance forecasting. This approach encourages logic reuse and simplifies unit testing procedures.

The **Observer Pattern** enables automatic action triggering when model events occur, utilizing Laravel's event infrastructure to support decoupled event management for notifications and audit trail generation.

The **Strategy Pattern** establishes interchangeable algorithm families for various approval processes, AI analysis methodologies, and notification delivery mechanisms, offering adaptability to incorporate new strategies with minimal code changes.

The **Factory Pattern** handles object creation without requiring explicit class specification, employed for notification instantiation, report generation, and export functionality, thereby centralizing creation logic.

The **Singleton Pattern** guarantees single-instance access for configuration management, cache coordination, and AI service instances, ensuring controlled access to shared system resources.

The **Facade Pattern** delivers simplified interfaces to complex subsystem operations through Laravel Facades (Auth, DB, Cache) and custom facades for AI services, minimizing coupling while streamlining the programming interface.

Mastering and applying these patterns streamlines code organization while encouraging the creation of reusable components, effectively minimizing code duplication and accelerating the development timeline

---

## 4.4. Class Diagram

Class diagrams provide a static representation of system structure. They illustrate the relationships connecting classes, objects, attributes, and operations within the application. Among UML diagram types, class diagrams prove particularly valuable as they chart the system's architecture by documenting classes, their attributes, operational methods, and the relationships linking various objects.

The Vehicle Management System's class diagram encompasses several fundamental components:

**Authentication Classes** model the nine distinct actor roles within the system: SuperAdmin (operating at platform level), Admin (managing company operations), Director (handling executive approvals), DepartmentHead (overseeing department activities), Employee (initiating requests), Driver (operating vehicles), VehicleManager (coordinating fleet operations), and FuelActor (administering fuel distribution). Each authentication class derives from the Authenticatable parent class, inheriting common authentication capabilities.

**Core Business Classes** represent primary system entities: Vehicle (managing fleet assets with health metrics), VehicleRequest (processing booking requests through approval workflows), FuelRequest (handling fuel distribution with anomaly detection capabilities), Complaint (managing issue reports enhanced with AI categorization), Department (structuring organizational hierarchy), and Notification (coordinating system alerts).

**Service Classes** contain business logic implementations: SmartFleetEngine (delivering AI-driven analytics for fuel monitoring, complaint assessment, and maintenance forecasting), MaintenancePredictorService (executing predictive maintenance algorithms), NotificationHelper (orchestrating notification delivery), and EthiopianDateHelper (providing date conversion functionality).

**Class Relationships** demonstrate various connection types including associations (Employee initiates VehicleRequest), aggregation (Department encompasses Employees), composition (VehicleRequest contains FuelRequests), inheritance (all actor classes extend Authenticatable), and dependencies (Controllers rely on Models and Services for functionality).

**Reference**: The complete UML class diagram is available in `VMS_Class_Diagram.puml`

---

## 4.5. Collaboration Diagram

Collaboration diagrams (referred to as Communication Diagrams in UML 2.x) illustrate how objects interact to execute the behavior of specific use cases or portions thereof. Alongside sequence diagrams, collaboration diagrams assist designers in defining and clarifying object roles that execute particular event flows within use cases. These diagrams serve as primary information sources for determining class responsibilities and defining interfaces.

Within the Vehicle Management System, collaboration diagrams demonstrate several critical workflows:

**Vehicle Request Submission** depicts the interaction sequence where an Employee initiates a request through the VehicleRequestController, which processes the submission via the VehicleRequest model for data persistence, subsequently triggering the Notification system to alert the Department Head for approval action.

**Fuel Anomaly Detection** illustrates the process flow beginning with a Driver submitting a fuel request, processed through the FuelRequestController, then analyzed by the SmartFleetEngine to identify consumption irregularities, ultimately generating alerts to the FuelActor when suspicious consumption patterns emerge.

**Complaint AI Triage** demonstrates the automated classification workflow where complaints submitted by employees or drivers undergo analysis by the SmartFleetEngine, receiving category assignments and risk scores, then routing to appropriate administrators according to priority levels.

**Trip Assignment** portrays the resource allocation sequence where the VehicleManager verifies vehicle and driver availability, allocates resources to approved requests, and initiates notifications to all stakeholders including the assigned driver and the original requester.

**Reference**: Detailed interaction sequences are documented in `VMS_Collaboration_Diagram.puml`

---

## 4.6. Database Model

A database model constitutes a data model that establishes the structure and logical architecture of a database, encompassing the relationships and constraints governing how data storage and access occur. Individual database models are constructed based on the principles and concepts of the broader data model framework adopted by designers. Most data models can be visualized through accompanying database diagrams.

### 4.6.1. Entity Relationship Diagram (ERD)

An Entity-Relationship Diagram (ERD), also recognized as ER Diagram or ER model, represents a structural diagram type utilized in database design. ERDs employ data modeling techniques that assist in defining business processes and establish the foundation for database architecture. This diagram type is commonly applied in database design to model data and demonstrate how different entities (tables) interact with one another.

The VMS database architecture comprises **20+ tables** structured into logical groupings:

**Authentication Tables** (8 tables) maintain user credentials and profile information for all actor categories: super_admins, admins, directors, department_heads, employees, drivers, vehicle_managers, and fuel_actors. Each table incorporates standard authentication attributes (email, password) alongside role-specific properties.

**Organizational Tables** encompass departments for organizational structure administration, connecting employees and department heads to their corresponding units.

**Fleet Tables** preserve vehicle information including designation, registration number, fuel capacity, odometer reading, health metrics, availability status, and fuel efficiency baseline utilized for anomaly identification.

**Request Tables** administer vehicle_requests and employee_requests containing attributes for approval workflow (status, approver identifiers), trip monitoring (start/end timestamps, locations), and resource allocation (vehicle_id, driver_id).

**Fuel Tables** monitor fuel_requests with consumption data (liters, mileage, consumption rate, anomaly indicators) and fuel_card_pickups for fuel card distribution administration.

**Complaint Tables** archive complaints with AI-generated attributes (category, risk score, sentiment, suggested action) and complaint_replies for resolution monitoring.

**Notification and Settings Tables** coordinate system notifications and configuration parameters at both company and platform tiers.

**Key Relationships** incorporate one-to-many (Department → Employees, Vehicle → FuelRequests), many-to-one (VehicleRequest → Employee/Vehicle/Driver), and one-to-many (Complaint → ComplaintReplies). Foreign key constraints maintain referential integrity.

**Indexing Strategy** encompasses primary keys on all identifier columns, foreign key indexes for join optimization, composite indexes on (company_name, status) for multi-tenant filtering, and unique indexes on email attributes for authentication.

**Reference**: The complete entity-relationship diagram is available in `VMS_ER_Diagram.puml`.

### 4.6.2. Persistence Modeling

A Persistent Model generally refers to the representation of persistent objects or data in a system, often in the context of data persistence. It demonstrates how objects are stored in a database or file system for long-term storage. These diagrams help illustrate the persistence mechanism and data structure used to store entities.

The VMS persistence model illustrates how application objects map to database tables through Laravel's Eloquent ORM. Each model class corresponds to a database table, with object attributes mapping to table columns. The persistence layer handles CRUD operations (Create, Read, Update, Delete) transparently, abstracting the underlying SQL operations.

**Persistence Mechanisms** include:

**Object-Relational Mapping (ORM)** through Laravel Eloquent, which translates object operations into SQL queries automatically, managing relationships between entities through defined associations.

**Transaction Management** ensures data consistency during complex operations involving multiple tables, particularly during approval workflows and resource assignments.

**Caching Strategy** employs Redis to store frequently accessed data such as settings and user sessions, reducing database load and improving response times.

**Query Optimization** utilizes eager loading to prevent N+1 query problems, database indexing for faster lookups, and pagination for handling large datasets efficiently.

**Reference**: The platform persistence model is documented in `VMS_Persistence_Modeling.puml`

### 4.6.3. Mapping with Normalization

Database normalization is a systematic approach to organizing data in a database to reduce redundancy and improve data integrity. The normalization process involves decomposing tables to eliminate data anomalies and ensure that data dependencies make sense.

**1. First Normal Form (1NF):**

Objective: Ensure that each column in a table contains atomic (indivisible) values, and each row is unique, which means there are no repeating groups or arrays in columns.

For example:
- **Drivers Table**: All attributes are atomic. Sample data:

| id | name | email | license_number | license_category | available | company_name | phone | created_at | updated_at |
|----|------|-------|----------------|------------------|-----------|--------------|-------|------------|------------|
| 1 | John Doe | john@vms.com | ET-12345 | Cargo | 1 | CompanyA | +251911234567 | 2024-01-01 10:00 | 2024-01-02 12:00 |

- **Vehicle Requests Table**: Separate from Vehicles, avoiding repeating data for multiple requests in a single row. Sample data:

| id | employee_id | vehicle_id | driver_id | start_location | end_location | status | start_at | end_at | created_at |
|----|-------------|------------|-----------|----------------|--------------|--------|----------|--------|------------|
| 1 | 5 | 3 | 1 | Addis Ababa | Bahir Dar | approved | 2024-01-05 08:00 | 2024-01-05 18:00 | 2024-01-01 10:00 |

**2. Second Normal Form (2NF):**

Objective: Remove partial dependencies. Each non-key attribute must depend on the whole primary key.

- For example, in the **Fuel Requests** table, the attributes liters_requested, current_mileage, and consumption_rate depend on the primary key fuel_request_id, ensuring no partial dependencies.
- Normalize **Vehicles** table with sample data:

| id | name | plate_number | fuel_capacity | mileage | health_score | is_available | company_name |
|----|------|--------------|---------------|---------|--------------|--------------|--------------|
| 1 | Toyota Hilux | AA-12345 | 80.00 | 45000 | 85 | 1 | CompanyA |

**3. Third Normal Form (3NF):**

Objective: Remove transitive dependencies. Non-primary key attributes must not depend on other non-primary key attributes.

- For instance, in the **Employees** table, all attributes (e.g., name, email, department_id) depend directly on the primary key employee_id.
- In **Vehicle Requests**, attributes like status, trip_status, and created_at depend only on the primary key id and not on other non-key columns.
- Sample Data for **Departments**:

| id | name | company_name | head_id | created_at |
|----|------|--------------|---------|------------|
| 1 | IT Department | CompanyA | 2 | 2024-01-01 10:00 |

- Sample Data for **Complaints**:

| id | complainer_id | complainer_type | subject | message | status | ai_category | ai_risk_score | company_name |
|----|---------------|-----------------|---------|---------|--------|-------------|---------------|--------------|
| 1 | 5 | App\Models\Driver | Engine Issue | Strange noise from engine | pending | Mechanical | 8 | CompanyA |

- Sample Data for **Complaint Replies**:

| id | complaint_id | responder_id | message | created_at |
|----|--------------|--------------|---------|------------|
| 1 | 1 | 3 | We will inspect the vehicle tomorrow | 2024-01-02 09:00 |

---

## 4.7. Subsystem Decomposition

System decomposition (or subsystem creation) of the Vehicle Management System involves dividing the platform into smaller subsystems with strong coherence. The different subsystems maintain loose coupling with one another. By analyzing the functional requirements, we have decomposed the system into distinct subsystems.

Subsystem decomposition breaks the system into manageable, cohesive modules with well-defined interfaces. This modular approach promotes separation of concerns, making the system easier to understand, develop, test, and maintain. Each subsystem has specific responsibilities and communicates with other subsystems through clearly defined interfaces.

The VMS architecture follows a **5-layer hierarchical structure**:

**Presentation Layer** handles user interaction through web interfaces (Blade templates), API endpoints (RESTful services), and public pages (company landing pages). This layer is responsible for rendering views and processing user input.

**Application Layer** contains seven major subsystems: Authentication Subsystem (multi-guard authentication, rate limiting, session management), Request Management Subsystem (vehicle request processing, approval workflow, trip tracking), Fuel Management Subsystem (fuel request processing, consumption analysis, anomaly detection), Complaint Management Subsystem (complaint submission, AI triage, resolution tracking), Fleet Management Subsystem (vehicle and driver management, availability tracking, health scoring), Notification Subsystem (notification generation and delivery), and Settings Subsystem (company branding, AI configuration).

**Business Logic Layer** encapsulates core business rules through three subsystems: Smart Processing Service (SmartFleetEngine for AI analytics, MaintenancePredictorService for predictive maintenance), Validation & Rules (driver compatibility, request validation, fuel validation), and Event Handling (model events, listeners, dispatchers).

**Persistence Layer** organizes data models into eight groups: Authentication Models, Organizational Models, Fleet Models, Request Models, Fuel Models, Complaint Models, Notification Models, and Settings Models. Each model group corresponds to related database tables.

**Data Layer** provides data storage through MySQL Database for persistent data and Cache Layer (Redis) for performance optimization.

**Subsystem Interactions** follow clear patterns: Request Management communicates with Fleet Management for resource assignment, Fuel Management triggers Complaint Management when anomalies are detected, all subsystems use the Notification Subsystem for alerts, and all subsystems leverage the Smart Processing Service for AI-powered analytics.

**Reference**: The complete subsystem architecture diagram is available in `VMS_Subsystem_Block_Diagram.puml`

---

## 4.8. Component Diagram

The component diagram shows the organization and dependencies among software components. Components are modular parts of the system that encapsulate implementation details and expose well-defined interfaces. Understanding component relationships is essential for managing dependencies and ensuring system maintainability.

The VMS component architecture is organized into several layers:

**Frontend Components** include Blade Templates for server-side rendering, JavaScript Assets for client-side interactivity, CSS Stylesheets for responsive design, and Public Assets (images, fonts, icons) for visual elements.

**Controller Components** handle HTTP requests and coordinate application flow. The system includes 30+ controllers organized by actor type: AuthController, VehicleRequestController, FuelRequestController, ComplaintController, VehicleController, DriverController, NotificationController, and SettingsController.

**Service Components** encapsulate business logic: SmartFleetEngine (AI-powered analytics), MaintenancePredictorService (predictive maintenance), NotificationHelper (notification management), EthiopianDateHelper (date utilities), and DriverCompatibilityService (validation logic).

**Model Components** represent data entities organized into groups: Authentication Models (9 actor types), Vehicle Model, VehicleRequest Model, FuelRequest Model, Complaint Model, Department Model, Notification Model, and Settings Model.

**Middleware Components** filter HTTP requests: Authentication Middleware (verify user identity), Authorization Middleware (check permissions), Rate Limiting Middleware (prevent abuse), and CORS Middleware (cross-origin requests).

**External Components** provide infrastructure services: Laravel Framework (core framework), MySQL Database (data persistence), Redis Cache (performance optimization), Queue System (asynchronous processing), and Mail System (email notifications).

**Component Dependencies** follow a hierarchical pattern: Frontend components depend on Controllers, Controllers depend on Middleware and Services, Services depend on Models, Models depend on the Database, and all components depend on the Laravel Framework.

**See**: `VMS_Component_Diagram.puml` for the complete component architecture.

---

## 4.9. Deployment Diagram

The deployment diagram shows the physical deployment of software components on hardware nodes. It illustrates the system's runtime architecture, including servers, network connections, and the distribution of software artifacts across physical infrastructure. This diagram is crucial for understanding system deployment, scalability, and infrastructure requirements.

The VMS production deployment architecture consists of multiple specialized nodes:

**Client Devices** include web browsers (desktop/laptop) and mobile browsers accessing the system via HTTPS connections through a load balancer.

**Load Balancer Node** runs Nginx Load Balancer for SSL termination, traffic distribution across web servers, and health checks to ensure high availability.

**Web Server Nodes** (multiple instances) each run Nginx web server and PHP-FPM for processing requests. Specifications: 4 CPU cores, 8GB RAM, Ubuntu 22.04. These servers handle HTTP requests and forward them to the application server.

**Application Server Node** hosts the Laravel Application, SmartFleetEngine, Controllers, and Services. This is the core processing unit. Specifications: 8 CPU cores, 16GB RAM, PHP 8.1+.

**Database Server Node** runs MySQL 8.0 with the VMS Database. Configured with master-slave replication for redundancy. Specifications: 8 CPU cores, 32GB RAM, SSD storage for optimal performance.

**Cache Server Node** runs Redis for session data and cached queries, providing in-memory storage for performance optimization. Specifications: 4 CPU cores, 8GB RAM.

**Queue Server Node** runs Laravel Queue Worker for processing background jobs including AI analysis tasks. Specifications: 4 CPU cores, 8GB RAM.

**Mail Server Node** provides SMTP Service for sending email notifications to users.

**File Storage Node** manages Public Files (user uploads), Private Files (sensitive documents), and Logs (system logs).

**Network Architecture** is organized into zones: Public Network (client devices), DMZ (load balancer and web servers), Private Network (application, database, cache, queue, storage servers), and External Services (mail server). This segmentation enhances security by isolating critical components.

**See**: `VMS_Deployment_Diagram.puml` for the complete deployment architecture.

---

## 4.10. System Architecture

Software architecture is a set of principles that define the way software is designed and developed. Architecture defines the structure of the software system and how it is organized. It also describes the relationships between components, levels of abstraction, and other aspects of the software system. Architecture can be used to define the goals of a project, or it can be used to guide the design and development of a new system. Software architecture is a set of principles that define the way software is designed and developed.

### 4.10.1. Overall System Architecture

We have selected the client-server architecture to design the Vehicle Management System. The client-server architecture refers to a system that hosts, delivers, and manages most of the resources and services that the client requests. In this model, all requests and services are delivered over a network, and it is also referred to as the networking computing model or client-server network.

We use client-server architecture because:

• **Centralized Data Management**: The data is centralized within the system that is maintained in a single place. All vehicle information, requests, fuel records, and user data are stored in a central MySQL database server, ensuring consistency and eliminating data redundancy across the platform.

• **Efficient Resource Delivery**: The model is efficient in delivering resources to the client and also requires low-cost maintenance. The system uses caching mechanisms (Redis) to optimize data retrieval and reduce database load, ensuring fast response times for users.

• **Easy Management**: It is easy to manage, and the data can be easily delivered to the client. System administrators can manage all company data, user accounts, and configurations from a centralized admin panel without requiring access to individual client machines.

• **Enhanced Security**: As the data is centralized, this system is more secure and serves added security to the data. The server implements multi-guard authentication, role-based access control, HTTPS encryption, and multi-tenant data isolation to protect sensitive information.

• **Scalability and Flexibility**: Within this type of model, more clients and servers can be embedded into the server, which makes the performance outstanding and increases the model's overall flexibility. The system can accommodate multiple companies, unlimited users, and growing fleets without architectural changes.

With three-tier architecture for the client, web application server, and database server tiers, the designed system complies with client-server architecture. We can see that the system uses a graphical user interface (GUI) to allow users to interact with the application through web browsers, providing role-specific dashboards for nine different actor types.

**Architecture Tiers**:

**Tier 1 - Presentation Layer (Client Tier)**: Web browsers on desktop and mobile devices serve as the client interface. Users access the system through responsive web pages built with Blade templates, Bootstrap 5, and JavaScript. Each actor type (SuperAdmin, Admin, Director, DepartmentHead, Employee, Driver, VehicleManager, FuelActor) receives a customized dashboard tailored to their specific responsibilities and permissions.

**Tier 2 - Application Layer (Web Server Tier)**: The middle tier consists of web servers (Nginx) and application servers (PHP-FPM) running the Laravel 9.x framework. This tier processes business logic, handles authentication and authorization, executes AI-powered services (SmartFleetEngine for fuel anomaly detection and complaint triage), manages workflows (vehicle request approvals, resource assignments), and coordinates communication between the client and database tiers.

**Tier 3 - Data Layer (Database Server Tier)**: The backend tier comprises MySQL 8.0 database servers for persistent data storage and Redis cache servers for session management and performance optimization. This tier stores all system data including user accounts, vehicles, requests, fuel records, complaints, and notifications, ensuring data integrity through foreign key constraints and transaction management.

### 4.10.2. Detail of Architectural Patterns and Styles

The architectural pattern captures the design structures of various systems and elements of software so that they can be reused. During the process of writing software code, developers encounter similar problems multiple times within a project, within the company, and within their careers. One way to address this is to create design patterns that give engineers a reusable way to solve these problems, allowing software engineers to achieve the same output structurally for a given project.

The Vehicle Management System implements several proven architectural patterns:

**Model-View-Controller (MVC) Pattern**: The system follows the MVC architectural pattern provided by the Laravel framework. The Model layer represents data entities and business logic through Eloquent ORM classes (Vehicle, VehicleRequest, FuelRequest, Complaint, etc.). The View layer handles presentation logic using Blade templating engine to render HTML pages dynamically. The Controller layer processes HTTP requests, coordinates between models and views, and implements application workflows. This separation of concerns makes the codebase more maintainable, testable, and allows multiple developers to work on different layers simultaneously without conflicts.

**Layered Architecture Pattern**: The system is organized into five distinct layers with clear responsibilities. The Presentation Layer manages user interfaces and input validation. The Application Layer contains seven subsystems (Authentication, Request Management, Fuel Management, Complaint Management, Fleet Management, Notification, Settings) that implement business workflows. The Business Logic Layer encapsulates domain rules through services (SmartFleetEngine, MaintenancePredictorService) and validation logic. The Persistence Layer handles data access through Eloquent models. The Data Layer provides physical storage through MySQL and Redis. Each layer depends only on the layer directly below it, promoting loose coupling and high cohesion.

**Service-Oriented Architecture (SOA)**: Business logic is encapsulated in reusable service classes that can be invoked by multiple controllers. The SmartFleetEngine service provides AI-powered analytics for fuel consumption analysis, complaint categorization, and vehicle health scoring. The MaintenancePredictorService forecasts maintenance needs based on vehicle usage patterns. The NotificationHelper service centralizes notification delivery across all subsystems. This approach promotes code reusability, simplifies testing through dependency injection, and allows services to be modified independently without affecting controllers.

**Event-Driven Architecture**: The system uses Laravel's event system to implement asynchronous processing and loose coupling between components. Model events (creating, created, updating, updated, deleting, deleted) automatically trigger listeners that send notifications, update audit logs, and synchronize resource availability. For example, when a VehicleRequest is approved, an event fires that notifies the requester, updates the vehicle and driver availability status, and logs the approval action. This pattern allows new functionality to be added by simply creating new event listeners without modifying existing code.

**Repository Pattern**: Data access logic is abstracted through service classes that act as repositories, providing a clean interface between controllers and models. This pattern allows the underlying data source to be changed (from MySQL to PostgreSQL, for example) without affecting business logic. It also simplifies unit testing by allowing mock repositories to be injected during tests.

**Multi-Tenant Architecture**: The system implements a shared database, separate schema approach where multiple companies (tenants) share the same application instance and database infrastructure, but their data is logically isolated. Each company-scoped table includes a company_name column, and global query scopes automatically filter all queries by the authenticated user's company. This architecture optimizes resource utilization (single codebase, single database) while maintaining complete data privacy and security between tenants.

---

## 4.11. User-Interface (UI) Design

The VMS user interface is designed with usability, accessibility, and responsiveness in mind. A well-designed user interface is crucial for user adoption and satisfaction, ensuring that users can efficiently complete their tasks with minimal cognitive load.

**UI Design Principles** guide the interface development:

**Consistency** ensures uniform navigation across all pages, consistent color schemes and typography, and standard button styles and form layouts throughout the application.

**Simplicity** promotes clean, uncluttered layouts with clear visual hierarchy and minimal cognitive load, making it easy for users to understand and navigate the system.

**Feedback** provides loading indicators for asynchronous operations, success/error messages for all actions, and real-time validation on forms to keep users informed about system status.

**Accessibility** follows WCAG 2.1 Level AA compliance standards, supports keyboard navigation, ensures screen reader compatibility, and offers high contrast mode for users with visual impairments.

**Responsiveness** implements mobile-first design approach with breakpoints for tablet (768px-1024px) and desktop (>1024px) devices, ensuring touch-friendly interface elements for mobile users.

**Dashboard Layouts** are customized for each actor type. The SuperAdmin Dashboard displays platform-wide statistics, company growth charts, and system health metrics. The Admin Dashboard shows company-specific metrics including total employees, active vehicles, and pending requests with quick action buttons. The Employee Dashboard focuses on request status, history, and a quick request submission form. The Driver Dashboard emphasizes current trip details, fuel request forms, and vehicle health status.

**Form Design** follows single-column layouts with step-by-step guidance. Forms include real-time validation with inline error messages, date pickers for temporal fields, autocomplete for location inputs, and clear action buttons (Submit, Save Draft, Cancel).

**Table Design** features sortable columns, filterable data by status and other criteria, pagination (25 items per page), and row actions (View, Approve, Reject). On mobile devices, tables transform into stacked cards for better readability.

**Color Scheme** uses semantic colors: Primary Blue (#007bff) for actions and links, Success Green (#28a745) for approvals, Warning Yellow (#ffc107) for pending status, Danger Red (#dc3545) for rejections, and Info Cyan (#17a2b8) for notifications. Neutral colors include light gray backgrounds (#f8f9fa), dark gray text (#212529), and medium gray borders (#dee2e6).

**Typography** employs 'Segoe UI' font family with bold headings (1.5-2.5rem), regular body text (1rem), and small text (0.875rem) for optimal readability.

**Notification Design** includes toast notifications positioned at the top-right corner with 5-second auto-dismiss, and in-app notifications with badge indicators and dropdown lists showing recent alerts.

---

## Summary

Chapter 4 has presented the comprehensive system design for the Vehicle Management System, covering design issues, design patterns, structural diagrams (class, collaboration, component), database model, subsystem decomposition, deployment architecture, system architecture, and user interface design principles. The design provides a solid foundation for implementation, ensuring the system is scalable, maintainable, secure, and user-friendly.

---

**End of Chapter 4**
