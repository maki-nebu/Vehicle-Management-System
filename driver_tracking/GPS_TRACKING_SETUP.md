# 📍 GPS Tracking Feature - Complete Guide

## ✅ What's Been Added:

### 1. **GPS Location Service**
- Real-time location tracking
- Permission handling
- Continuous updates every 30 seconds
- Distance calculation
- Speed, accuracy, and heading tracking

### 2. **Tracking Screen**
- Start/Stop tracking button
- Live location display
- Tracking duration timer
- Distance traveled counter
- Speed and accuracy indicators

### 3. **Backend API Integration**
- Sends location to server every 30 seconds
- Stores in `driver_locations` table
- Ready for real-time tracking dashboard

### 4. **Android Permissions**
- Fine location permission
- Coarse location permission
- Background location permission
- Internet permission

---

## 🚀 Setup Instructions:

### Step 1: Install Dependencies

Run this command:
```bash
flutter pub get
```

This installs:
- `geolocator` - GPS location services
- `permission_handler` - Permission management
- `google_maps_flutter` - Map integration (for future features)

---

### Step 2: Setup Backend API

Add this to your Laravel `routes/api.php`:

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
        'trip_id' => 'nullable|integer',
        'recorded_at' => 'required|date',
    ]);

    DB::table('driver_locations')->insert([
        'driver_id' => $request->driver_id,
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
        'speed' => $request->speed ?? 0,
        'heading' => $request->heading ?? 0,
        'accuracy' => $request->accuracy ?? 0,
        'trip_id' => $request->trip_id,
        'recorded_at' => $request->recorded_at,
        'created_at' => now(),
    ]);

    return response()->json(['success' => true], 201);
});
```

**Or copy all routes from:** `backend_location_api.php`

---

### Step 3: Create/Verify Database Table

Make sure your `driver_locations` table has these columns:

```sql
CREATE TABLE IF NOT EXISTS driver_locations (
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
    
    INDEX idx_driver_id (driver_id),
    INDEX idx_recorded_at (recorded_at),
    INDEX idx_trip_id (trip_id),
    
    FOREIGN KEY (driver_id) REFERENCES drivers(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

### Step 4: Run the App

```bash
flutter run
```

---

## 📱 How to Use:

### 1. Login to App
- Use real credentials or Demo Mode
- Navigate to Dashboard

### 2. Open GPS Tracking
- Tap **"GPS Tracking"** button on dashboard
- You'll see the tracking screen

### 3. Grant Permissions
- App will request location permission
- Tap **"Allow"** or **"Allow all the time"**
- For background tracking, select "Allow all the time"

### 4. Get Current Location
- Tap **"Get Location"** button
- Wait for GPS to acquire position
- Location details will appear

### 5. Start Tracking
- Tap **"Start"** button
- Tracking status changes to "TRACKING ACTIVE"
- Timer starts counting
- Location updates sent every 30 seconds

### 6. Monitor Tracking
- See live coordinates
- Check speed (km/h)
- View accuracy status
- Track distance traveled
- Monitor tracking duration

### 7. Stop Tracking
- Tap **"Stop"** button when done
- Tracking stops
- Data saved in database

---

## 🎯 Features Explained:

### **Location Updates:**
- **Frequency:** Every 30 seconds
- **Accuracy:** High accuracy GPS
- **Distance Filter:** Updates when moved 10+ meters
- **Background:** Continues in background

### **Data Captured:**
- ✅ Latitude & Longitude (6 decimal places)
- ✅ Speed (km/h)
- ✅ Heading (compass direction)
- ✅ Accuracy (meters)
- ✅ Altitude
- ✅ Timestamp

### **Tracking Metrics:**
- **Duration:** Real-time timer (HH:MM:SS)
- **Distance:** Cumulative distance traveled
- **Speed:** Current speed from GPS
- **Accuracy Status:** Excellent/Good/Fair/Poor

---

## 🔒 Permission Handling:

### **Android Permissions:**
1. **ACCESS_FINE_LOCATION** - High accuracy GPS
2. **ACCESS_COARSE_LOCATION** - Network-based location
3. **ACCESS_BACKGROUND_LOCATION** - Background tracking
4. **INTERNET** - Send data to server

### **Permission Flow:**
1. App requests permission on first use
2. User grants or denies
3. App shows status message
4. User can change in settings if denied

### **Background Tracking:**
- Android 10+: Requires "Allow all the time"
- iOS: Requires "Always" permission
- Needed for continuous tracking

---

## 🗄️ Database Structure:

### **driver_locations Table:**

| Column | Type | Description |
|--------|------|-------------|
| `id` | BIGINT | Primary key |
| `driver_id` | BIGINT | Foreign key to drivers |
| `trip_id` | BIGINT | Optional trip reference |
| `latitude` | DECIMAL(10,8) | GPS latitude |
| `longitude` | DECIMAL(11,8) | GPS longitude |
| `speed` | DECIMAL(5,2) | Speed in m/s |
| `heading` | DECIMAL(5,2) | Compass direction |
| `accuracy` | DECIMAL(6,2) | GPS accuracy in meters |
| `recorded_at` | TIMESTAMP | When location was captured |
| `created_at` | TIMESTAMP | When saved to database |

---

## 📊 Backend API Endpoints:

### **POST /api/driver-locations**
Store new location

**Request:**
```json
{
  "driver_id": 8,
  "latitude": 9.012345,
  "longitude": 38.756789,
  "speed": 45.5,
  "heading": 180.0,
  "accuracy": 15.3,
  "trip_id": null,
  "recorded_at": "2026-10-08T10:30:00Z"
}
```

**Response:**
```json
{
  "success": true,
  "location_id": 12345
}
```

### **GET /api/driver-locations/{driverId}**
Get driver's location history (last 100)

### **GET /api/driver-locations/{driverId}/latest**
Get driver's most recent location

### **GET /api/active-drivers**
Get all active drivers with latest locations

---

## 🎨 UI Components:

### **Tracking Screen:**
1. **Driver Info Card** - Shows driver name and email
2. **Status Card** - Tracking active/inactive with timer
3. **Location Card** - Live coordinates and metrics
4. **Control Buttons** - Get Location, Start/Stop
5. **Info Banner** - Update interval information

### **Color Scheme:**
- **Active:** Green (#4CAF50)
- **Inactive:** Grey (#9E9E9E)
- **Primary:** Teal (#26A69A)
- **Danger:** Red (#F44336)

---

## 🔧 Troubleshooting:

### **Permission Denied:**
- **Solution:** Open phone settings → Apps → Driver Tracking → Permissions → Allow location

### **GPS Not Accurate:**
- **Cause:** Poor GPS signal
- **Solution:** Go outdoors, wait for better signal

### **Tracking Not Starting:**
- **Check:** Location services enabled
- **Check:** Permission granted
- **Check:** Internet connection

### **Location Not Updating:**
- **Check:** App not killed by battery saver
- **Solution:** Disable battery optimization for app

### **Data Not Saving:**
- **Check:** Backend server running
- **Check:** API endpoint correct
- **Check:** Database table exists
- **Check:** Laravel logs for errors

---

## 🚀 Future Enhancements:

### **Can Be Added:**
1. **Google Maps Integration**
   - Show driver position on map
   - Draw route path
   - Show all active drivers

2. **Geofencing**
   - Alert when entering/leaving zones
   - Delivery location verification

3. **Trip Management**
   - Link tracking to specific trips
   - Calculate trip distance automatically

4. **Route Optimization**
   - Suggest best routes
   - Real-time traffic updates

5. **Analytics**
   - Daily distance reports
   - Speed statistics
   - Time on road analysis

6. **Notifications**
   - Push alerts for location updates
   - Low accuracy warnings

---

## ✅ Testing Checklist:

- [ ] Run `flutter pub get`
- [ ] Backend server running
- [ ] Database table exists
- [ ] API routes added
- [ ] Run app on phone
- [ ] Login successful
- [ ] Open GPS Tracking screen
- [ ] Grant location permission
- [ ] Tap "Get Location"
- [ ] See coordinates appear
- [ ] Tap "Start" tracking
- [ ] Status shows "TRACKING ACTIVE"
- [ ] Timer counting
- [ ] Walk around - distance increases
- [ ] Check database for location records
- [ ] Tap "Stop" tracking
- [ ] Back to dashboard works

---

## 📝 Notes:

- **Battery Usage:** GPS tracking uses battery. Inform drivers.
- **Data Usage:** Location updates use minimal data (~1KB per update)
- **Privacy:** Only track when driver starts tracking manually
- **Accuracy:** Best outdoors with clear sky view
- **Update Interval:** Can be adjusted in `location_service.dart` (line 87)

---

**GPS Tracking is now ready to use!** 📍🚗

Start the server, run the app, and test tracking on your phone!
