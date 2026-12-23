# 🚀 Run the App with GPS Tracking

## ✅ Packages Installed Successfully!

The GPS tracking packages are now installed:
- ✅ geolocator v12.0.0
- ✅ permission_handler v11.4.0  
- ✅ google_maps_flutter v2.18.1

---

## 📱 Run on Your Phone:

```bash
flutter run
```

Or if you have multiple devices:
```bash
flutter devices
flutter run -d <device-id>
```

---

## 🧪 Test GPS Tracking:

1. **Login to app**
   - Use real credentials or Demo Mode

2. **Open Dashboard**
   - See the new purple **"GPS Tracking"** button

3. **Tap GPS Tracking**
   - Opens tracking screen

4. **Grant Permission**
   - App will ask for location permission
   - Tap "Allow" or "While using the app"
   - For background tracking: "Allow all the time"

5. **Get Current Location**
   - Tap **"Get Location"** button
   - Wait 2-5 seconds for GPS
   - Location appears on screen

6. **Start Tracking**
   - Tap **"Start"** button
   - Status changes to "TRACKING ACTIVE"
   - Timer starts counting
   - Green indicator shows

7. **Walk Around**
   - Move around with your phone
   - Watch distance increase
   - Speed updates live

8. **Check Data**
   - Coordinates update
   - Speed shows in km/h
   - Accuracy displayed
   - Distance累积

9. **Stop Tracking**
   - Tap **"Stop"** button
   - Tracking stops
   - Data saved to database

---

## 🗄️ Backend Setup (Important!):

### Add API Route to Laravel:

Edit: `routes/api.php` in your Laravel project

Add this code:

```php
// Store driver location
Route::post('/driver-locations', function(Request $request) {
    $request->validate([
        'driver_id' => 'required|integer',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
        'speed' => 'nullable|numeric',
        'heading' => 'nullable|numeric',
        'accuracy' => 'nullable|numeric',
        'recorded_at' => 'required|date',
    ]);

    DB::table('driver_locations')->insert([
        'driver_id' => $request->driver_id,
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
        'speed' => $request->speed ?? 0,
        'heading' => $request->heading ?? 0,
        'accuracy' => $request->accuracy ?? 0,
        'trip_id' => $request->trip_id ?? null,
        'recorded_at' => $request->recorded_at,
        'created_at' => now(),
    ]);

    return response()->json(['success' => true], 201);
});
```

### Verify Database Table:

Run this in phpMyAdmin:

```sql
DESCRIBE driver_locations;
```

Should have columns:
- id
- driver_id
- latitude
- longitude
- speed
- heading
- accuracy
- trip_id
- recorded_at
- created_at

If table doesn't exist, create it:

```sql
CREATE TABLE driver_locations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    driver_id BIGINT UNSIGNED NOT NULL,
    trip_id BIGINT UNSIGNED NULL,
    latitude DECIMAL(10,8) NOT NULL,
    longitude DECIMAL(11,8) NOT NULL,
    speed DECIMAL(5,2) NULL DEFAULT 0,
    heading DECIMAL(5,2) NULL DEFAULT 0,
    accuracy DECIMAL(6,2) NULL DEFAULT 0,
    recorded_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (driver_id),
    INDEX (recorded_at)
);
```

---

## 🔥 Quick Start (Complete Steps):

1. **Start Laravel Server:**
   ```bash
   cd "C:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"
   php artisan serve --host=0.0.0.0 --port=8000
   ```

2. **Run Flutter App:**
   ```bash
   flutter run
   ```

3. **Login:**
   - Demo Mode: driver@example.com / password
   - Or use real driver credentials

4. **Test Tracking:**
   - Dashboard → GPS Tracking
   - Grant permission
   - Get Location
   - Start tracking
   - Walk around
   - Check distance increases

5. **Verify Backend:**
   - Check Laravel terminal for incoming requests
   - Query database: `SELECT * FROM driver_locations ORDER BY id DESC LIMIT 10;`

---

## 📊 What Gets Saved:

Every 30 seconds while tracking:
```
Driver ID: 8
Latitude: 9.012345
Longitude: 38.756789
Speed: 0.5 m/s (1.8 km/h)
Heading: 180.0°
Accuracy: 15.3m
Recorded At: 2026-10-08 10:30:00
```

---

## 🐛 Troubleshooting:

### Permission Denied:
```
Settings → Apps → Driver Tracking → Permissions → Location → Allow
```

### GPS Not Working:
- Go outside for better signal
- Make sure Location Services enabled on phone

### No Data in Database:
- Check Laravel server is running
- Check API route is added
- Check Laravel logs: `tail -f storage/logs/laravel.log`
- Test API: `POST http://YOUR_IP:8000/api/driver-locations`

---

## ✅ Success Indicators:

- ✅ Permission granted dialog appears
- ✅ "Get Location" shows coordinates
- ✅ "Start" button changes to "Stop"
- ✅ Timer counting up
- ✅ Distance increases when moving
- ✅ Laravel terminal shows POST requests
- ✅ Database has new records

---

**Ready to test!** 🚀

Run: `flutter run`

Then test the GPS tracking feature!
