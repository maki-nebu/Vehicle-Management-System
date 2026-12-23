# Enable API Integration - Quick Guide

## Current Status
Your submit buttons are working in **DEMO MODE** with simulated delays. To connect them to your Laravel backend:

---

## Step 1: Run Database Migrations

Open PowerShell/Terminal and run:

```bash
cd "c:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"
php artisan migrate
```

This creates 3 tables:
- `vehicle_service_requests`
- `vehicle_maintenance_records`
- `vehicle_accident_reports`

---

## Step 2: Configure Storage for Photo Uploads

Run this command to enable file uploads:

```bash
php artisan storage:link
```

This creates a symbolic link from `public/storage` to `storage/app/public`.

---

## Step 3: Enable Real API Calls in Flutter

You need to uncomment 2 lines in your Flutter code.

### File 1: `vehicle_service_request_screen.dart`

**Location:** Line ~335 (inside `_submitForm()` method)

**Find this:**
```dart
// TODO: Uncomment when backend is ready
// final response = await ServiceRequestApi.submitServiceRequest(requestData);
// if (!response['success']) {
//   throw Exception(response['message'] ?? 'Failed to submit');
// }
```

**Change to:**
```dart
// Connect to real backend API
final response = await ServiceRequestApi.submitServiceRequest(requestData);
if (!response['success']) {
  throw Exception(response['message'] ?? 'Failed to submit');
}
```

---

### File 2: `accident_report_form_screen.dart`

**Location:** Line ~456 (inside `_submitForm()` method)

**Find this:**
```dart
// TODO: Uncomment when backend is ready
// final response = await ServiceRequestApi.submitAccidentReport(reportData);
// if (!response['success']) {
//   throw Exception(response['message'] ?? 'Failed to submit');
// }
```

**Change to:**
```dart
// Connect to real backend API
final response = await ServiceRequestApi.submitAccidentReport(reportData);
if (!response['success']) {
  throw Exception(response['message'] ?? 'Failed to submit');
}
```

---

## Step 4: Verify API Base URL

Check that your API URL is correct in `lib/services/api_service.dart`:

```dart
class ApiService {
  static const String baseUrl = 'http://your-actual-domain.com';
  // or for local testing: 'http://10.0.2.2:8000' (Android emulator)
  // or for local testing: 'http://localhost:8000' (iOS simulator)
```

---

## Step 5: Restart Flutter App

```bash
cd d:\projects\driver_tracking
flutter clean
flutter pub get
flutter run
```

---

## Testing Your Integration

### Test Service Request Submit:
1. Open mobile app
2. Go to "Vehicle Service Request" from menu
3. Fill out the form
4. Click "Submit Request"
5. Should see success dialog → check Laravel database table

### Test Accident Report Submit:
1. Open mobile app
2. Go to "Accident Information" from menu
3. Click "Report New Accident"
4. Fill out the form
5. Click "Submit Report"
6. Should see success dialog → check Laravel database table

---

## Verify Database Records

Check if data was saved:

```bash
# Connect to MySQL
mysql -u root -p

# Select database
USE your_database_name;

# Check service requests
SELECT * FROM vehicle_service_requests ORDER BY created_at DESC LIMIT 5;

# Check accident reports
SELECT * FROM vehicle_accident_reports ORDER BY created_at DESC LIMIT 5;
```

---

## Troubleshooting

### "Connection refused" error
- Backend server not running
- Run: `php artisan serve` in Laravel directory
- Update API base URL in Flutter

### "404 Not Found" error
- Routes not found
- Verify: `c:\Users\user\Desktop\...\routes\api.php` has the new routes
- Check: Endpoints start with `/api/mobile/`

### "Table doesn't exist" error
- Migrations not run
- Run: `php artisan migrate`
- Check: `php artisan migrate:status`

### Validation errors
- Check request data format
- See: `API_ENDPOINTS_DOCUMENTATION.md` for required fields
- Check Laravel logs: `storage/logs/laravel.log`

### Photo upload fails
- Storage link not created
- Run: `php artisan storage:link`
- Check folder permissions: `storage/app/public/uploads/`

---

## API Endpoints Created

✅ **POST** `/api/mobile/service-requests` - Submit service request  
✅ **GET** `/api/mobile/drivers/{id}/service-requests` - Get driver's requests  
✅ **GET** `/api/mobile/drivers/{id}/maintenance-history` - Get maintenance records  
✅ **POST** `/api/mobile/accident-reports` - Submit accident report  
✅ **GET** `/api/mobile/drivers/{id}/accident-reports` - Get driver's reports  
✅ **POST** `/api/mobile/upload-photo` - Upload photo/document  

See complete API documentation: `API_ENDPOINTS_DOCUMENTATION.md`

---

## What Happens After Submit?

### Service Request Flow:
1. Driver submits request → Status: **Pending**
2. Vehicle manager sees request in web dashboard
3. Manager approves → Status: **Approved**
4. Manager schedules service → Status: **Scheduled**
5. Service in progress → Status: **In Progress**
6. Service completed → Status: **Completed**

### Accident Report Flow:
1. Driver submits report → Status: **Reported**
2. Vehicle manager starts investigation → Status: **Under Investigation**
3. Investigation finishes → Status: **Investigation Completed**
4. Matter resolved → Status: **Resolved**

---

## Summary

**To enable API integration:**

```bash
# 1. Run migrations
cd "c:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"
php artisan migrate

# 2. Enable storage
php artisan storage:link

# 3. Edit 2 Flutter files (uncomment API calls):
#    - lib/screens/vehicle_service_request_screen.dart (line ~335)
#    - lib/screens/accident_report_form_screen.dart (line ~456)

# 4. Restart Flutter app
cd d:\projects\driver_tracking
flutter clean && flutter pub get && flutter run
```

**Done!** Your submit buttons now save data to the backend database. 🎉
