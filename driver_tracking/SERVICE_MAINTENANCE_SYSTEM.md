# Service & Maintenance Request System

## Overview
Implemented a request-based service and maintenance system where:
1. **Drivers** send service requests (triggered automatically after 500km or manually)
2. **Vehicle Managers** review and approve/reject requests
3. **System** tracks service history and schedules

## Mobile Application (Flutter)

### New Screen: ServiceRequestScreen
**Path:** `lib/screens/service_request_screen.dart`

#### Features:
- **Two Tabs:**
  - My Requests: Shows all service requests submitted by the driver
  - Service History: Shows completed services

- **Automatic Service Alert:**
  - Red banner appears when vehicle needs service (≥500km since last service)
  - Shows KM since last service
  - Quick access to request service

- **Service Request Form:**
  - Vehicle information auto-populated
  - Current KM and KM since last service displayed
  - Service Type (Oil Change, Brake Check, etc.)
  - Urgency Level (Low, Medium, High)
  - Reason for service
  - Additional notes
  - Auto-sets urgency to "High" if ≥500km

- **Request Status Tracking:**
  - **Pending:** Yellow badge, awaiting manager approval
  - **Approved:** Green badge, scheduled date shown
  - **Rejected:** Red badge (if implemented)

- **Request Cards Show:**
  - Service type
  - Vehicle number
  - Request date
  - Current KM
  - KM since last service (color-coded warning)
  - Urgency level (color-coded)
  - Status badge
  - Scheduled date (if approved)
  - Full details in modal view

- **Service History Cards Show:**
  - Service type
  - Mechanic name
  - Service date
  - Vehicle KM at service
  - Cost
  - Completed status

### Updated Files:
1. **dashboard_screen.dart**
   - Changed import from `service_screen.dart` to `service_request_screen.dart`
   - Updated menu item from "Service" to "Service & Maintenance"
   - Navigation points to new ServiceRequestScreen

2. **assets/languages/en.json**
   - Added translations:
     - `service_maintenance`: "Service & Maintenance"
     - `my_requests`: "My Requests"
     - `service_history`: "Service History"
     - `no_service_requests`: "No service requests"
     - `no_service_history`: "No service history"
     - `request_service_when_needed`: "Request service when your vehicle needs maintenance"
     - `service_history_will_appear_here`: "Your service history will appear here"
     - `request_service`: "Request Service"
     - `service_request_submitted`: "Service request submitted successfully"
     - `submit_request`: "Submit Request"
     - `service_required`: "Service Required!"
     - `request_details`: "Request Details"

## Vehicle Management System (Laravel)

### Updated Controller: ServiceController
**Path:** `app/Http/Controllers/VehicleManager/ServiceController.php`

#### New Methods:
1. **index()** - Shows two tabs:
   - Service Requests (pending, approved, rejected)
   - Completed Services

2. **approve($id)** - Approve a service request
3. **reject(Request $request, $id)** - Reject with reason
4. **schedule(Request $request, $id)** - Schedule approved service
5. **complete(Request $request, $id)** - Mark service as completed

### Updated View: service/index.blade.php
**Path:** `resources/views/vehicle_manager/service/index.blade.php`

#### Features:

**Tab 1: Service Requests**
- List of all service requests from drivers
- Each request card shows:
  - Service type
  - Driver name
  - Vehicle number
  - Request date
  - Current KM
  - KM since last service (color-coded warning)
  - Urgency level (High/Medium/Low with colors)
  - Status badge (Pending/Approved/Rejected/Completed)
  - Reason for request
  - Additional notes

**Request Status Colors:**
- **Pending:** Yellow border and badge
- **Approved:** Green border and badge
- **Rejected:** Red border and badge
- **Completed:** Blue badge

**KM Warning System:**
- **Yellow badge:** 300-499 km since service
- **Red badge:** 500+ km since service (service overdue)

**Action Buttons (for Pending requests):**
1. **Approve Request** - Approve the service request
2. **Reject** - Opens modal to enter rejection reason
3. **Schedule Service** - Opens modal to:
   - Set scheduled date
   - Assign mechanic

**Approved Request Display:**
- Green banner showing approval date
- Scheduled service date (if scheduled)

**Tab 2: Completed Services**
- List of all completed services
- Shows:
  - Service type
  - Vehicle number
  - Mechanic name
  - Service date
  - Vehicle KM at service time
  - Cost (highlighted in green)
  - Work done/notes
  - Completed badge

**Modals:**
1. **Reject Modal:**
   - Textarea for rejection reason (required)
   - Submit button to reject request

2. **Schedule Modal:**
   - Date picker for scheduled service date
   - Text field for mechanic assignment
   - Submit button to schedule

### Updated Routes
**File:** `routes/web.php`

Added new routes:
```php
Route::post('/service/{id}/approve', 'approve')->name('service.approve');
Route::post('/service/{id}/reject', 'reject')->name('service.reject');
Route::post('/service/{id}/schedule', 'schedule')->name('service.schedule');
Route::post('/service/{id}/complete', 'complete')->name('service.complete');
```

### Updated Sidebar
**File:** `resources/views/layouts/partials/vehicle_manager/_sidebar.blade.php`

Menu item now reads: "Service Records" (can be changed to "Service Requests" if preferred)

## Workflow

### Driver Side (Mobile App):
1. Driver sees alert when vehicle reaches 500km since last service
2. Driver clicks "Request Service" or alert banner
3. Fills out service request form:
   - Service type
   - Urgency (auto-set to High if ≥500km)
   - Reason
   - Notes
4. Submits request
5. Request appears in "My Requests" tab as "Pending"
6. Driver receives notification when approved
7. Driver sees scheduled date in request details

### Vehicle Manager Side (Web):
1. Manager sees service requests in "Service Requests" tab
2. Requests with ≥500km show red warning badge
3. Manager reviews request details:
   - Driver name
   - Vehicle info
   - KM readings
   - Urgency
   - Reason
4. Manager can:
   - **Approve** - Marks as approved
   - **Reject** - Enters reason and rejects
   - **Schedule** - Approves and schedules (sets date + mechanic)
5. Approved/scheduled requests show green banner
6. After service completion, manager marks as "Completed"
7. Completed services move to "Completed Services" tab

## Service Rules

### Automatic Service Alert Triggers:
- Vehicle has driven ≥500km since last service
- Shows red alert banner in mobile app
- Request form auto-sets urgency to "High"
- KM counter shows in red on both mobile and web

### Manual Service Request:
- Driver can request service anytime
- Can set urgency level manually
- Must provide reason

### Manager Approval Required:
- All service requests must be approved by vehicle manager
- Manager can reject with reason
- Manager can schedule with date and mechanic assignment

## Sample Data Structure

### Service Request Object:
```json
{
  "id": "1",
  "driver_id": "123",
  "driver_name": "Ahmed Ali",
  "vehicle_id": "456",
  "vehicle_number": "ABC-1234",
  "service_type": "Oil Change",
  "request_date": "2024-01-20",
  "current_km": "12500",
  "last_service_km": "12000",
  "km_since_service": 500,
  "urgency": "High",
  "reason": "Service due after 500km",
  "status": "Pending",
  "notes": "Engine oil change needed",
  "approved_by": null,
  "approved_date": null,
  "scheduled_date": null,
  "mechanic": null,
  "rejection_reason": null
}
```

### Completed Service Object:
```json
{
  "id": "1",
  "vehicle_id": "456",
  "vehicle_number": "ABC-1234",
  "service_type": "General Maintenance",
  "service_date": "2024-01-05",
  "km_at_service": "12000",
  "cost": "5000",
  "mechanic": "John Doe",
  "status": "Completed",
  "work_done": "Full service completed",
  "parts_replaced": ["Oil Filter", "Air Filter"],
  "next_service_km": "12500"
}
```

## UI/UX Features

### Mobile App:
- Material Design with consistent colors
- Smooth animations and transitions
- Empty states with helpful messages
- Modal bottom sheets for details
- Color-coded status and urgency indicators
- Floating action button for quick request
- Tab navigation for organization
- Alert banner for urgent attention

### Web Application:
- Modern card-based layout
- Bootstrap tabs for organization
- Hover effects on cards
- Color-coded borders for status
- Badge system for status and urgency
- Action buttons with icons
- Modal dialogs for actions
- Responsive design
- FontAwesome icons

## Color Scheme

### Status Colors:
- **Pending:** #f59e0b (Orange/Yellow)
- **Approved:** #10b981 (Green)
- **Rejected:** #ef4444 (Red)
- **Completed:** #3b82f6 (Blue)

### Urgency Colors:
- **Low:** #10b981 (Green)
- **Medium:** #f59e0b (Orange)
- **High:** #ef4444 (Red)

### KM Warning Colors:
- **Normal:** Default text color
- **Warning (300-499km):** #f59e0b (Orange)
- **Danger (≥500km):** #ef4444 (Red)

## Next Steps (TODO):

### Database:
1. Create `service_requests` table
2. Create `completed_services` table
3. Create migration files

### API:
1. POST /api/driver/service/request - Submit service request
2. GET /api/driver/service/requests - Get driver's requests
3. GET /api/driver/service/history - Get service history
4. POST /api/vehicle-manager/service/{id}/approve
5. POST /api/vehicle-manager/service/{id}/reject
6. POST /api/vehicle-manager/service/{id}/schedule
7. POST /api/vehicle-manager/service/{id}/complete

### Notifications:
1. Push notification to driver when request approved
2. Push notification to driver when request rejected
3. SMS notification for scheduled service
4. Email summary of service completion

### Additional Features:
1. Service cost estimation
2. Part inventory integration
3. Mechanic assignment system
4. Service reports/analytics
5. Service history PDF export
6. Photo upload for service documentation
7. Service reminders based on KM or time
8. Multiple vehicle support per driver
9. Service categories and templates
10. Approval workflow (multi-level if needed)
