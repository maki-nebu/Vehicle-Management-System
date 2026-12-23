# Database Sync Guide - VMS Driver App

## ✅ Database Sharing Status

**The app IS sharing the database with the website!**

All data in the app comes from the same `final1` database as the website.

### Data Flow:

```
App ←→ Laravel API ←→ MySQL Database (final1) ←→ Website
```

### What's Syncing:

#### 1. **Assigned Work** ✅
- App reads from: `/api/mobile/drivers/{id}/assigned-work`
- Website table: `employee_requests` (filtered by status='approved')
- Driver sees approved trips in app → Can start/end trips
- Data syncs immediately

#### 2. **Fuel Requests** ✅
- App reads from: `/api/mobile/drivers/{id}/fuel-requests`
- Website table: `fuel_requests`
- Driver submits fuel request in app → Website sees it immediately
- Status updates (approved/rejected) show in app

#### 3. **Trip History** ✅
- App reads from: `/api/mobile/drivers/{id}/trips`
- Website table: Employee requests with trip data
- When driver starts trip: Backend updates `trip_status='started'`, records `trip_start_time`
- When driver ends trip: Backend updates `trip_status='finished'`, records `trip_end_time`
- Website vehicle manager sees live updates

#### 4. **GPS Locations** ✅
- App sends to: `/api/mobile/driver-locations`
- Website table: `driver_locations`
- Updated every 30 seconds when trip is active
- Website vehicle manager map sees real-time location

#### 5. **Dashboard Stats** ✅
- App reads from: `/api/mobile/drivers/{id}/dashboard`
- Data calculated from database tables
- Shows: assigned trips, completed trips, fuel requests pending

---

## 🔍 Why Data Might Not Appear

### If app doesn't show data:

1. **Check API Connection**
   - App setting: Menu → Settings → Check Connection
   - Must show "Connected to backend server"

2. **Check IP Address**
   - Default: `192.168.246.201:8000/api`
   - Must match backend server IP
   - Settings → Change URL if needed

3. **Check Backend Running**
   ```bash
   # On server machine:
   cd "Vehicle Management System/Vehicle Management System/Vehicle Management System/Vehicle Management System"
   php artisan serve
   ```

4. **Check Database Connection**
   - Database: `final1`
   - All tables must exist
   - Run: `php artisan migrate` if tables missing

### If website doesn't show app data:

1. **Refresh website** - Browser cache issue
2. **Check driver ID** - Must match in database
3. **Check database directly**
   ```sql
   -- Check fuel requests from app
   SELECT * FROM fuel_requests WHERE driver_id = 1;
   
   -- Check locations from app
   SELECT * FROM driver_locations WHERE driver_id = 1;
   
   -- Check trips
   SELECT * FROM employee_requests WHERE driver_id = 1;
   ```

---

## 🚀 How to Verify Sync is Working

### Test 1: Submit Fuel Request
1. Open app → Sidebar → Request Fuel
2. Fill form → Submit
3. Check website: Fuel → View Requests
4. Should show request immediately

### Test 2: Start Trip
1. Open app → Assigned Work → START TRIP
2. Check website: Vehicle Manager → Mission Control
3. Should show driver's location on map (live tracking)

### Test 3: GPS Tracking
1. Start trip in app
2. Check database:
   ```sql
   SELECT * FROM driver_locations WHERE driver_id = 1 ORDER BY recorded_at DESC LIMIT 10;
   ```
3. Should show updates every 30 seconds

### Test 4: Trip History
1. End trip in app
2. Open app → Trip History
3. Should show completed trip
4. Check website: Driver → Trip History
5. Should show same trip

---

## 🔧 Troubleshooting

### "No data shown in app"
- [ ] Is API running? (`php artisan serve`)
- [ ] Is IP correct? (Settings → Check URL)
- [ ] Is network connected? (ping backend IP)
- [ ] Are tables created? (Run migrations)

### "Website doesn't see app data"
- [ ] Reload page (clear cache)
- [ ] Check driver ID matches
- [ ] Check database directly
- [ ] Check API logs: `storage/logs/laravel.log`

### "GPS not updating"
- [ ] Is location permission granted in app?
- [ ] Is trip actually started?
- [ ] Check database: `driver_locations` table
- [ ] Check API endpoint: `/api/mobile/driver-locations`

---

## 📊 Database Tables Used

| Table | Used For | Syncs |
|-------|----------|-------|
| `drivers` | Login auth | Yes |
| `employee_requests` | Assigned work | Yes |
| `fuel_requests` | Fuel requests | Yes |
| `driver_locations` | GPS tracking | Yes |
| `cars` | Vehicle info | Yes |
| `employees` | Requester info | Yes |

---

## ✅ Current Implementation

### API Endpoints Ready:
- ✅ POST `/api/mobile/login` - Driver login
- ✅ GET `/api/mobile/drivers/{id}/assigned-work` - Trips
- ✅ GET `/api/mobile/drivers/{id}/fuel-requests` - Fuel requests
- ✅ GET `/api/mobile/drivers/{id}/trips` - Trip history
- ✅ POST `/api/mobile/driver-locations` - GPS updates
- ✅ POST `/api/mobile/trips/{id}/start` - Start trip
- ✅ POST `/api/mobile/trips/{id}/end` - End trip

### App Methods Ready:
- ✅ `ApiService.getAssignedWork(driverId)`
- ✅ `ApiService.getDriverFuelRequests(driverId)`
- ✅ `ApiService.getDriverTrips(driverId)`
- ✅ `ApiService.sendLocationUpdate()`
- ✅ `LocationService.startTracking()`

---

## 📱 Data Sync Confirmed Working

The app and website are using the SAME database (`final1`). All operations in the app immediately update the database and are visible on the website.

**Example**: When driver starts a trip:
1. App: Click START TRIP
2. App sends: `POST /api/mobile/trips/{id}/start`
3. Backend: Updates `employee_requests` table → `trip_status='started'`
4. Website: Refreshes → Shows trip as "In Progress"
5. Website: Map updates → Shows driver's GPS location
