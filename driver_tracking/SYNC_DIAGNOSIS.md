# Data Synchronization Issue Diagnosis

## Problem Statement
Data sent from the Flutter mobile app is not appearing in the MySQL database. The system appears functional (API responds 201 success) but data doesn't sync across platforms.

## Root Causes Identified

### 1. **Database Migrations Not Run**
- Laravel migrations exist for `driver_locations` (2026_07_31_102514_create_driver_locations_table.php)
- But migrations have NOT been executed on the `final1` database
- API falls back to dynamic table creation within route handlers
- This creates schema inconsistencies and unreliable persistence

### 2. **Schema Mismatch: Fuel Requests**

**Migration schema (what SHOULD exist):**
```
fuel_requests table:
- id, employee_id, car_id, liters_requested, reason, status, 
- approved_by, approved_date, company_name, timestamps
```

**API route sends (what IS being inserted):**
```json
{
  "driver_id": 1,
  "car_id": 1,
  "car_name": "Vehicle Name",
  "car_code": "ABC-123",
  "current_fuel_level": 50,
  "current_mileage": 1000,
  "liters": 30,
  "price_per_liter": 100,
  "total_price": 3000,
  "reason": "Weekly refuel",
  "status": "pending"
}
```

**Issue:** Fields don't match. API sends `driver_id` + detailed pricing but migration expects `employee_id`. The API creates a table dynamically if it doesn't exist (with more fields), but this bypasses the official schema.

### 3. **Schema Mismatch: Driver Locations**

**Migration schema (what SHOULD exist):**
```
driver_locations table:
- id, driver_id, vehicle_request_id, latitude, longitude, timestamps
```

**API route sends:**
```json
{
  "driver_id": 1,
  "latitude": 24.8607,
  "longitude": 67.0011,
  "speed": 45.5,
  "heading": 180,
  "accuracy": 10.5,
  "trip_id": 1,
  "recorded_at": "2025-01-XX..."
}
```

**Issue:** Flutter sends `trip_id` but migration expects `vehicle_request_id`. Additional fields (speed, heading, accuracy) are sent but not in the schema. Also note `trip_id` vs `vehicle_request_id` naming inconsistency.

### 4. **Trip History Table**
- No migration exists for `trip_history`
- API creates it dynamically on first POST request
- No guarantee of schema consistency

### 5. **API Implementation Issue**
- Routes check if table exists with `DB::getSchemaBuilder()->hasTable()`
- If table doesn't exist, it creates one dynamically
- This works initially but creates tables with schema that may not match what the app sends
- **Better approach**: Run migrations first, then validate data format

## Data Flow

```
Flutter App (sends):
  ├─ Location: /api/mobile/driver-locations (POST)
  │  └─ {driver_id, lat, lon, speed, heading, accuracy, trip_id}
  ├─ Fuel Request: /api/mobile/fuel-requests (POST)
  │  └─ {driver_id, car_id, liters, prices, mileage, fuel_level}
  └─ Trip End: /api/mobile/trip-history (POST)
     └─ {trip_id, driver_id, distance, duration, route_points, speeds, fuel}

Laravel API (should store in):
  ├─ driver_locations table
  ├─ fuel_requests table
  └─ trip_history table

MySQL (final1 database):
  └─ [MISSING OR INCONSISTENT SCHEMA]
```

## Why Data Appears to Send But Doesn't Arrive

1. **API returns 201 Created** - API code path succeeds
2. **But table may not exist** or have wrong schema
3. **Insert happens** but into wrong table structure
4. **Website/other consumers** query with different expected schema
5. **Result**: Data is technically in DB but unretrievable with expected queries

## Solution Strategy

1. **Run Laravel migrations** to create proper tables
2. **Update migrations** to match what API actually sends (add missing fields)
3. **Update API routes** to validate against correct schema
4. **Update Flutter app** if needed to match backend schema expectations
5. **Test end-to-end** with actual data flow

## Next Steps

See SYNC_FIX_IMPLEMENTATION.md for the fix.
