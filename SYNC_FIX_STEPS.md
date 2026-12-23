# Data Synchronization Fix - Step by Step

## What We Fixed

1. **Updated `driver_locations` migration** to include fields Flutter sends:
   - Added: `trip_id`, `speed`, `heading`, `accuracy`, `recorded_at`
   - Added indexes for faster queries

2. **Created new migration** `2026_02_15_add_mobile_app_fields_to_fuel_requests.php`:
   - Adds `driver_id` column
   - Adds mobile-specific fields: `car_name`, `car_code`, `current_fuel_level`, `current_mileage`, `price_per_liter`, `total_price`, `requested_at`

3. **Created new migration** `2026_02_15_create_trip_history_table.php`:
   - Proper table creation instead of dynamic table creation in routes

4. **Updated API routes**:
   - Location endpoint now validates table exists before inserting
   - Fuel requests endpoint properly maps Flutter fields to database columns
   - Trip history endpoint requires proper schema

## How to Apply the Fix

### Step 1: Run Laravel Migrations

```bash
cd "c:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"

php artisan migrate
```

This will:
- Execute `2026_07_31_102514_create_driver_locations_table.php` (updated)
- Execute `2026_02_15_add_mobile_app_fields_to_fuel_requests.php`
- Execute `2026_02_15_create_trip_history_table.php`

### Step 2: Verify Tables Exist

Run this Laravel Tinker command:

```bash
php artisan tinker
> DB::select('SHOW TABLES FROM final1')
```

You should see:
- `driver_locations` ✓
- `fuel_requests` ✓
- `trip_history` ✓

### Step 3: Verify Schema

```bash
php artisan tinker
> DB::select('DESCRIBE driver_locations')
> DB::select('DESCRIBE fuel_requests')
> DB::select('DESCRIBE trip_history')
```

Verify all expected columns are present.

### Step 4: Test Data Flow

Using curl or Postman, POST test data:

```bash
# Test Location Endpoint
curl -X POST http://127.0.0.1:8000/api/mobile/driver-locations \
  -H "Content-Type: application/json" \
  -d '{
    "driver_id": 1,
    "latitude": 24.8607,
    "longitude": 67.0011,
    "speed": 45.5,
    "heading": 180,
    "accuracy": 10.5,
    "trip_id": 1
  }'

# Expected response: 
# {"success": true, "message": "Location saved successfully"}

# Then verify in database:
mysql -u root -h 127.0.0.1 -P 3307 final1
> SELECT * FROM driver_locations WHERE driver_id = 1 ORDER BY recorded_at DESC LIMIT 1;
```

### Step 5: Test Fuel Request Endpoint

```bash
curl -X POST http://127.0.0.1:8000/api/mobile/fuel-requests \
  -H "Content-Type: application/json" \
  -d '{
    "driver_id": 1,
    "car_id": 1,
    "car_name": "Toyota Corolla",
    "car_code": "ABC-123",
    "current_fuel_level": 50,
    "current_mileage": 1000,
    "liters": 30,
    "price_per_liter": 100,
    "total_price": 3000,
    "reason": "Weekly refuel"
  }'

# Then verify:
> SELECT * FROM fuel_requests WHERE driver_id = 1 ORDER BY requested_at DESC LIMIT 1;
```

### Step 6: Test Trip History Endpoint

```bash
curl -X POST http://127.0.0.1:8000/api/mobile/trip-history \
  -H "Content-Type: application/json" \
  -d '{
    "trip_id": 1,
    "driver_id": 1,
    "driver_name": "Driver Name",
    "total_distance": 50.5,
    "duration": "2h 30m",
    "route_points": [
      {"latitude": 24.8607, "longitude": 67.0011},
      {"latitude": 24.8610, "longitude": 67.0015}
    ],
    "average_speed": 45,
    "max_speed": 60,
    "initial_fuel": 50,
    "final_fuel": 30
  }'

# Then verify:
> SELECT id, trip_id, driver_id, total_distance, completed_at FROM trip_history ORDER BY completed_at DESC LIMIT 1;
```

## Troubleshooting

**Issue**: "table not found" error after running migrations

**Solution**: Ensure Laravel is pointing to the correct database:
```bash
# Check .env file
cat .env | grep DB_
# Should show:
# DB_HOST=127.0.0.1
# DB_PORT=3307
# DB_DATABASE=final1
# DB_USERNAME=root
```

**Issue**: Migration fails with "Column already exists"

**Solution**: This is safe - the migration uses `if (!Schema::hasColumn(...))` checks. Just run:
```bash
php artisan migrate --force
```

**Issue**: API still returns 404 for tables

**Solution**: Clear Laravel config cache:
```bash
php artisan config:cache
php artisan route:clear
php artisan cache:clear
```

## Verify Complete Sync

After all migrations run and tables exist, the data flow should be:

```
Flutter Mobile App
    ↓ (HTTP POST to /api/mobile/driver-locations)
Laravel API Routes (api.php)
    ↓ (validate + insert into DB)
MySQL Database (final1)
    ├─ driver_locations table
    ├─ fuel_requests table
    └─ trip_history table
    ↓ (web queries these tables)
Website Dashboard
    └─ Shows live tracking, fuel requests, trip history
```

## Next Steps

1. Apply the migrations
2. Run test data through the endpoints
3. Verify data appears in database with correct schema
4. Test the Flutter app with actual location/fuel/trip data
5. Verify website dashboard displays the data correctly
