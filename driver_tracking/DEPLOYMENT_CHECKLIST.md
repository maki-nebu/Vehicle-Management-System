# Data Sync Fix - Deployment Checklist

## Pre-Deployment

- [ ] **Backup database**
  ```bash
  mysqldump -u root -h 127.0.0.1 -P 3307 final1 > final1_backup_$(date +%Y%m%d_%H%M%S).sql
  ```

- [ ] **Verify files are in place**
  - [ ] Laravel app in: `c:\Users\user\Desktop\Vehicle Management System\...`
  - [ ] Flutter app in: `d:\projects\driver_tracking\`

---

## Step 1: Run Migrations

```bash
cd "c:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"
php artisan migrate
```

**Expected Output:**
```
INFO  Running migrations.
  2026_02_15_add_mobile_app_fields_to_fuel_requests ..................... completed
  2026_02_15_create_trip_history_table ................................. completed
  [any others that were pending]
```

- [ ] Migrations ran without errors

---

## Step 2: Clear Caches

```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
php artisan optimize:clear
```

- [ ] All caches cleared

---

## Step 3: Restart Web Server

**Option A: XAMPP Apache**
```bash
# Stop Apache
Net Stop Apache2.4

# Start Apache
Net Start Apache2.4
```

**Option B: PHP Dev Server**
```bash
cd "c:\Users\user\Desktop\Vehicle Management System\..."
php -S 127.0.0.1:8000 -t public
```

- [ ] Web server restarted

---

## Step 4: Verify Tables Exist

Run this PHP script:

```bash
cd "c:\Users\user\Desktop\Vehicle Management System\..."
php test_sync.php
```

**Expected:**
```
✓ driver_locations EXISTS
  Columns: 12
✓ fuel_requests EXISTS
  Columns: 31
✓ trip_history EXISTS
  Columns: 14

driver_locations records: 494
fuel_requests records: 7
trip_history records: 3
```

- [ ] driver_locations table exists with correct columns
- [ ] fuel_requests table exists with correct columns
- [ ] trip_history table exists with correct columns
- [ ] All tables have data

---

## Step 5: Test API Endpoints

### Test 5a: Health Check
```bash
curl http://127.0.0.1:8000/api/mobile/health
```

**Expected Response:**
```json
{
  "status": "ok",
  "message": "VMS Mobile API is running",
  "database": "final1"
}
```

- [ ] Health check returns 200 OK

### Test 5b: Location Endpoint
```bash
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
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Location saved successfully"
}
```

**HTTP Status:** 201 Created

- [ ] Location endpoint returns 201
- [ ] New location appears in database

### Test 5c: Fuel Request Endpoint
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
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Fuel request submitted successfully",
  "data": {"id": XX}
}
```

**HTTP Status:** 201 Created

- [ ] Fuel endpoint returns 201
- [ ] New fuel request appears in database
- [ ] `liters_requested` column populated (not `liters`)

### Test 5d: Get Locations
```bash
curl http://127.0.0.1:8000/api/mobile/drivers/1/locations
```

**Expected:** Array of location objects with:
- [ ] latitude, longitude, speed, heading, accuracy present
- [ ] recorded_at timestamp populated
- [ ] 100+ records returned (depending on limit)

### Test 5e: Get Fuel Requests
```bash
curl http://127.0.0.1:8000/api/mobile/drivers/1/fuel-requests
```

**Expected:** Array of fuel request objects with:
- [ ] driver_id, car_name, car_code present
- [ ] current_fuel_level, current_mileage present  
- [ ] price_per_liter, total_price present
- [ ] requested_at timestamp populated

---

## Step 6: Test Mobile App

1. **Build Flutter app**
   ```bash
   cd d:\projects\driver_tracking
   flutter build apk
   ```

2. **Install on device/emulator**

3. **Test location tracking**
   - [ ] Start trip
   - [ ] Drive/move location
   - [ ] Check website - should see live location update
   - [ ] Verify in `driver_locations` table

4. **Test fuel request**
   - [ ] Submit fuel request from app
   - [ ] Check website - should see pending fuel request
   - [ ] Verify in `fuel_requests` table

5. **Test trip completion**
   - [ ] End trip
   - [ ] Check trip history on app
   - [ ] Check website dashboard
   - [ ] Verify in `trip_history` table

---

## Step 7: Test Website Dashboard

1. **Navigate to Live Tracking**
   - [ ] Shows active drivers
   - [ ] Locations update in real-time
   - [ ] Location data matches database

2. **Navigate to Fuel Requests**
   - [ ] Shows pending fuel requests
   - [ ] Data matches app submission
   - [ ] Fuel amounts, prices, mileage display correctly

3. **Navigate to Trip History**
   - [ ] Shows completed trips
   - [ ] Distance, duration, route visible
   - [ ] Data matches mobile app

---

## Post-Deployment

- [ ] Document any issues encountered
- [ ] Create backup after successful deployment
- [ ] Monitor API logs for errors
- [ ] Verify data continues to sync in next 24 hours
- [ ] Share deployment summary with team

---

## Troubleshooting

| Issue | Solution |
|-------|----------|
| "Table not found" error | Run `php artisan migrate` again |
| Column doesn't exist | Clear caches: `php artisan cache:clear` |
| 500 errors on POST | Check Laravel logs in `storage/logs/laravel.log` |
| Old responses still returning | Restart web server completely |
| Data not appearing in DB | Verify API endpoint is being hit (add logging) |
| Fuel endpoint returns 500 | Verify `liters_requested` column exists in fuel_requests |

---

## Rollback Plan (If Needed)

```bash
# Restore database from backup
mysql -u root -h 127.0.0.1 -P 3307 final1 < final1_backup_YYYYMMDD_HHMMSS.sql

# Revert migrations (delete the three migration files):
# - 2026_02_15_add_mobile_app_fields_to_fuel_requests.php
# - 2026_02_15_create_trip_history_table.php
# - 2026_07_31_102514_create_driver_locations_table.php (restore original)

# Revert api.php changes
php artisan migrate:rollback
```

---

## Sign-Off

- [ ] All tests passed
- [ ] No errors in logs
- [ ] Data syncing working correctly
- [ ] Website dashboard displaying data
- [ ] Mobile app working correctly
- [ ] Deployment approved by: _________________ Date: _______

---

## Contact

For issues during deployment, refer to:
- `DATA_SYNC_FIX_COMPLETE.md` - Full technical details
- `SYNC_DIAGNOSIS.md` - Root cause analysis
- `SYNC_FIX_STEPS.md` - Step-by-step implementation
