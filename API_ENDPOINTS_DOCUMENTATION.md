# API Endpoints Documentation

## Mobile App API Endpoints

All mobile app endpoints use the `/api/mobile` prefix.

### Base URL
```
http://your-domain.com/api/mobile
```

---

## Service Request Endpoints

### 1. Submit Service Request
**POST** `/api/mobile/service-requests`

Submit a new vehicle service request from driver.

**Headers:**
```json
{
  "Content-Type": "application/json",
  "Accept": "application/json",
  "Authorization": "Bearer {token}"
}
```

**Request Body:**
```json
{
  "driver_id": 1,
  "driver_name": "John Doe",
  "vehicle_id": 5,
  "vehicle_plate_number": "ABC-1234",
  "vehicle_model": "Toyota Corolla 2020",
  "service_category": "Engine Problem",
  "problem_description": "Engine makes strange noise when accelerating",
  "request_date": "2024-01-15",
  "priority": "High",
  "current_mileage": 12500,
  "additional_comments": "Started 2 days ago"
}
```

**Validation Rules:**
- `driver_id`: required, integer
- `driver_name`: required, string
- `vehicle_id`: nullable, integer
- `vehicle_plate_number`: required, string
- `vehicle_model`: required, string
- `service_category`: required, string
- `problem_description`: required, string
- `request_date`: required, date format (YYYY-MM-DD)
- `priority`: required, enum (Low, Medium, High, Critical)
- `current_mileage`: nullable, integer
- `additional_comments`: nullable, string

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Service request submitted successfully",
  "data": {
    "id": 123
  }
}
```

**Error Response (404 Not Found):**
```json
{
  "success": false,
  "message": "Driver not found"
}
```

**Error Response (500 Internal Server Error):**
```json
{
  "success": false,
  "message": "vehicle_service_requests table not found. Please run migrations."
}
```

---

### 2. Get Service Requests by Driver
**GET** `/api/mobile/drivers/{driver_id}/service-requests`

Get all service requests submitted by a specific driver.

**Headers:**
```json
{
  "Content-Type": "application/json",
  "Accept": "application/json",
  "Authorization": "Bearer {token}"
}
```

**Response (200 OK):**
```json
[
  {
    "id": 1,
    "driver_id": 1,
    "driver_name": "John Doe",
    "vehicle_id": 5,
    "vehicle_plate_number": "ABC-1234",
    "vehicle_model": "Toyota Corolla 2020",
    "service_category": "Engine Problem",
    "problem_description": "Engine makes strange noise",
    "request_date": "2024-01-15T00:00:00.000000Z",
    "priority": "High",
    "current_mileage": 12500,
    "additional_comments": "Started 2 days ago",
    "status": "Pending",
    "approved_by": null,
    "approved_at": null,
    "rejection_reason": null,
    "scheduled_date": null,
    "completion_date": null,
    "created_at": "2024-01-15T10:30:00.000000Z",
    "updated_at": "2024-01-15T10:30:00.000000Z"
  }
]
```

---

### 3. Get Maintenance History
**GET** `/api/mobile/drivers/{driver_id}/maintenance-history`

Get maintenance history for the driver's assigned vehicle.

**Headers:**
```json
{
  "Content-Type": "application/json",
  "Accept": "application/json",
  "Authorization": "Bearer {token}"
}
```

**Response (200 OK):**
```json
[
  {
    "id": 1,
    "vehicle_id": 5,
    "vehicle_plate_number": "ABC-1234",
    "vehicle_model": "Toyota Corolla 2020",
    "maintenance_type": "Preventive",
    "maintenance_category": "Oil Change",
    "service_provider": "Toyota Service Center",
    "maintenance_date": "2024-01-10T00:00:00.000000Z",
    "mileage_at_service": 12000,
    "description": "Regular oil change and filter replacement",
    "parts_cost": "50.00",
    "labor_cost": "30.00",
    "total_cost": "80.00",
    "next_service_date": "2024-04-10T00:00:00.000000Z",
    "next_service_mileage": 15000,
    "document_paths": null,
    "performed_by": "Admin User",
    "status": "Completed",
    "created_at": "2024-01-10T14:20:00.000000Z",
    "updated_at": "2024-01-10T14:20:00.000000Z"
  }
]
```

---

## Accident Report Endpoints

### 4. Submit Accident Report
**POST** `/api/mobile/accident-reports`

Submit a new accident report from driver.

**Headers:**
```json
{
  "Content-Type": "application/json",
  "Accept": "application/json",
  "Authorization": "Bearer {token}"
}
```

**Request Body:**
```json
{
  "driver_id": 1,
  "driver_name": "John Doe",
  "vehicle_id": 5,
  "vehicle_plate_number": "ABC-1234",
  "vehicle_model": "Toyota Corolla 2020",
  "trip_reference_number": "TRIP-2024-001",
  "accident_date": "2024-01-15",
  "accident_time": "14:30",
  "accident_location": "Main Street & 5th Avenue",
  "accident_type": "Collision with another vehicle",
  "accident_description": "Vehicle ran red light and hit our car on the driver side",
  "vehicle_damage_level": "Moderate damage",
  "vehicle_safe_to_drive": "No",
  "other_vehicles_involved": "Yes",
  "other_vehicle_details": "Honda Civic, Plate: XYZ-5678",
  "injuries_reported": "No",
  "injury_details": null,
  "witnesses": "Yes",
  "witness_details": "Jane Smith, 555-1234",
  "police_report_filed": "Yes",
  "police_report_number": "PR-2024-001",
  "additional_notes": "Traffic light camera footage available"
}
```

**Validation Rules:**
- `driver_id`: required, integer
- `driver_name`: required, string
- `vehicle_id`: nullable, integer
- `vehicle_plate_number`: required, string
- `vehicle_model`: required, string
- `trip_reference_number`: nullable, string
- `accident_date`: required, date format (YYYY-MM-DD)
- `accident_time`: required, string (HH:MM)
- `accident_location`: required, string
- `accident_type`: required, string
- `accident_description`: required, string
- `vehicle_damage_level`: required, string
- `vehicle_safe_to_drive`: required, enum (Yes, No)
- `other_vehicles_involved`: required, enum (Yes, No)
- `other_vehicle_details`: nullable, string
- `injuries_reported`: nullable, enum (Yes, No)
- `injury_details`: nullable, string
- `witnesses`: nullable, enum (Yes, No)
- `witness_details`: nullable, string
- `police_report_filed`: nullable, enum (Yes, No)
- `police_report_number`: nullable, string
- `additional_notes`: nullable, string

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Accident report submitted successfully",
  "data": {
    "id": 456
  }
}
```

**Error Response (404 Not Found):**
```json
{
  "success": false,
  "message": "Driver not found"
}
```

**Error Response (500 Internal Server Error):**
```json
{
  "success": false,
  "message": "vehicle_accident_reports table not found. Please run migrations."
}
```

---

### 5. Get Accident Reports by Driver
**GET** `/api/mobile/drivers/{driver_id}/accident-reports`

Get all accident reports submitted by a specific driver.

**Headers:**
```json
{
  "Content-Type": "application/json",
  "Accept": "application/json",
  "Authorization": "Bearer {token}"
}
```

**Response (200 OK):**
```json
[
  {
    "id": 1,
    "driver_id": 1,
    "driver_name": "John Doe",
    "vehicle_id": 5,
    "vehicle_plate_number": "ABC-1234",
    "vehicle_model": "Toyota Corolla 2020",
    "trip_reference_number": "TRIP-2024-001",
    "accident_date": "2024-01-15T00:00:00.000000Z",
    "accident_time": "14:30",
    "accident_location": "Main Street & 5th Avenue",
    "accident_type": "Collision with another vehicle",
    "accident_description": "Vehicle ran red light and hit our car",
    "vehicle_damage_level": "Moderate damage",
    "vehicle_safe_to_drive": "No",
    "other_vehicles_involved": "Yes",
    "other_vehicle_details": "Honda Civic, Plate: XYZ-5678",
    "injuries_reported": "No",
    "injury_details": null,
    "witnesses": "Yes",
    "witness_details": "Jane Smith, 555-1234",
    "police_report_filed": "Yes",
    "police_report_number": "PR-2024-001",
    "additional_notes": "Traffic light camera footage available",
    "investigation_status": "Reported",
    "investigation_notes": null,
    "investigator_name": null,
    "investigation_started_at": null,
    "investigation_completed_at": null,
    "insurance_claim_filed": "No",
    "insurance_claim_number": null,
    "estimated_repair_cost": null,
    "actual_repair_cost": null,
    "repair_status": null,
    "photos": null,
    "resolution_notes": null,
    "resolved_at": null,
    "created_at": "2024-01-15T14:45:00.000000Z",
    "updated_at": "2024-01-15T14:45:00.000000Z"
  }
]
```

---

## File Upload Endpoint

### 6. Upload Photo
**POST** `/api/mobile/upload-photo`

Upload a photo for service request or accident report.

**Headers:**
```json
{
  "Authorization": "Bearer {token}"
}
```

**Request Body (multipart/form-data):**
- `photo`: File (required, image, jpeg/png/jpg, max 5MB)
- `type`: String (required, enum: service_request, accident_report)
- `record_id`: Integer (nullable)

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Photo uploaded successfully",
  "data": {
    "path": "public/uploads/service_request/1704567890_photo.jpg",
    "url": "http://your-domain.com/storage/uploads/service_request/1704567890_photo.jpg",
    "filename": "1704567890_photo.jpg"
  }
}
```

**Error Response (400 Bad Request):**
```json
{
  "success": false,
  "message": "No photo file provided"
}
```

**Error Response (500 Internal Server Error):**
```json
{
  "success": false,
  "message": "Error uploading photo: [error message]"
}
```

---

## Status Enums

### Service Request Status
- `Pending` - Initial status when request is submitted
- `Approved` - Vehicle manager approved the request
- `Rejected` - Vehicle manager rejected the request
- `Scheduled` - Service appointment has been scheduled
- `In Progress` - Service work is currently being performed
- `Completed` - Service has been completed

### Service Request Priority
- `Low` - Non-urgent service needed
- `Medium` - Service needed within reasonable timeframe
- `High` - Service needed soon (e.g., 500km alert)
- `Critical` - Urgent service required, vehicle may be unsafe

### Accident Investigation Status
- `Reported` - Initial status when report is submitted
- `Under Investigation` - Investigation is in progress
- `Investigation Completed` - Investigation has been completed
- `Resolved` - Accident matter has been fully resolved

### Vehicle Safety Status
- `Yes` - Vehicle is safe to continue driving
- `No` - Vehicle should not be driven

---

## Error Handling

All endpoints may return the following error responses:

### 401 Unauthorized
```json
{
  "message": "Unauthenticated"
}
```

### 422 Unprocessable Entity (Validation Error)
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "driver_id": ["The driver id field is required."],
    "priority": ["The priority field must be one of: Low, Medium, High, Critical."]
  }
}
```

### 500 Internal Server Error
```json
{
  "success": false,
  "message": "Error message here"
}
```

---

## Authentication

All API requests require a Bearer token in the Authorization header:

```
Authorization: Bearer {token}
```

Tokens are obtained from the login endpoint:
```
POST /api/mobile/login
```

---

## Testing with Postman/cURL

### Example: Submit Service Request
```bash
curl -X POST http://your-domain.com/api/mobile/service-requests \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer your-token-here" \
  -d '{
    "driver_id": 1,
    "driver_name": "John Doe",
    "vehicle_plate_number": "ABC-1234",
    "vehicle_model": "Toyota Corolla 2020",
    "service_category": "Engine Problem",
    "problem_description": "Engine noise",
    "request_date": "2024-01-15",
    "priority": "High"
  }'
```

### Example: Get Service Requests
```bash
curl -X GET http://your-domain.com/api/mobile/drivers/1/service-requests \
  -H "Authorization: Bearer your-token-here"
```

---

## Database Migration Required

Before using these endpoints, you must run the database migrations:

```bash
cd "c:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"
php artisan migrate
```

This will create the following tables:
- `vehicle_service_requests`
- `vehicle_maintenance_records`
- `vehicle_accident_reports`

---

## Next Steps

1. **Run migrations** to create database tables
2. **Update API base URL** in Flutter app (`lib/services/api_service.dart`)
3. **Enable real API calls** in Flutter by uncommenting:
   - `vehicle_service_request_screen.dart` line ~335
   - `accident_report_form_screen.dart` line ~456
4. **Test endpoints** using Postman or cURL
5. **Configure file storage** for photo uploads (Laravel storage link)

---

## Support

For issues or questions, check:
- Database schema: `DATABASE_SCHEMA_DOCUMENTATION.md`
- Setup guide: `SETUP_GUIDE.md`
- Submit button functionality: `SUBMIT_BUTTON_FUNCTIONALITY.md`
