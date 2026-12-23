# DATABASE CONNECTION SETUP - CRITICAL STEP

## 🎯 What Needs to Connect

```
Mobile App (Flutter)  ←→  Laravel Server  ←→  MySQL Database
  (Sends Data)          (API Endpoints)        (Stores Data)
```

---

## 📊 Your Current Setup

### Database
- **Type:** MySQL
- **Host:** 127.0.0.1 (localhost)
- **Port:** 3307
- **Database:** final1
- **Username:** root
- **Password:** (empty)

### Laravel Server
- **Current URL:** http://192.168.83.201:8000/api/mobile
- **Database:** Configured in .env (MySQL)

### Flutter App
- **Base URL:** http://192.168.83.201:8000/api/mobile
- **Sends to:** Laravel API

---

## ✅ STEP 1: Verify MySQL is Running

### Check MySQL Status

```bash
# Windows: Check if MySQL service is running
net start MySQL57
# or
mysqld --console
```

**OR use XAMPP/WAMP:**
1. Open XAMPP Control Panel
2. Click **Start** next to MySQL
3. Look for **green indicator**

### Verify Connection

```bash
mysql -h 127.0.0.1 -P 3307 -u root -p
# Press Enter (no password)
```

**Expected Output:**
```
Welcome to the MySQL monitor...
mysql>
```

If you see this, MySQL is **WORKING** ✅

---

## ✅ STEP 2: Verify Database Exists

```bash
mysql -h 127.0.0.1 -P 3307 -u root

# Then in MySQL:
SHOW DATABASES;
```

**Look for:** `final1` in the list

If not there, create it:

```sql
CREATE DATABASE final1 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

## ✅ STEP 3: Check Laravel Database Connection

Navigate to your Laravel project:

```bash
cd "C:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"
```

Test connection:

```bash
php artisan tinker
```

Then in Tinker:

```php
DB::connection()->getPdo();
```

**Expected:** No error, just returns connection object

If error: Database connection **FAILED** ❌

---

## ✅ STEP 4: Verify API Tables Exist

Tables needed:
- `drivers` - Driver info
- `cars` - Vehicle info
- `employees` - Employee records
- `employee_requests` - Trip requests

Check if tables exist:

```bash
php artisan tinker
```

Then:

```php
DB::table('drivers')->count();
DB::table('cars')->count();
```

If you get a number → Tables exist ✅

If error → Run migrations:

```bash
php artisan migrate
```

---

## ✅ STEP 5: Verify Laravel Server is Running

Open new terminal:

```bash
cd "C:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"

php artisan serve --host=192.168.83.201 --port=8000
```

**Expected Output:**
```
Laravel development server started: http://192.168.83.201:8000
```

---

## ✅ STEP 6: Test API Endpoints

Open browser and test:

### Test 1: Health Check
```
GET http://192.168.83.201:8000/api/mobile/health
```

**Expected Response:**
```json
{
  "status": "ok",
  "message": "VMS Mobile API is running",
  "timestamp": "2025-01-15 14:30:00",
  "database": "final1"
}
```

### Test 2: Login
```
POST http://192.168.83.201:8000/api/mobile/login
```

**Body (JSON):**
```json
{
  "email": "driver@example.com",
  "password": "password"
}
```

**Expected Response:** Driver data with token

### Test 3: Save Location (This creates the tables)
```
POST http://192.168.83.201:8000/api/mobile/driver-locations
```

**Body (JSON):**
```json
{
  "driver_id": 1,
  "latitude": 9.0320,
  "longitude": 38.7469,
  "speed": 45.5,
  "heading": 180.0,
  "accuracy": 10.0,
  "trip_id": 1
}
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Location saved successfully"
}
```

---

## ✅ STEP 7: Verify Tables Were Created

Check database:

```bash
mysql -h 127.0.0.1 -P 3307 -u root
```

Then:

```sql
USE final1;
SHOW TABLES;
```

**Look for:**
- `driver_locations` ← Created automatically!
- `trip_history` ← Created automatically!

---

## 🔧 COMPLETE CONNECTION CHECKLIST

### Before Running Mobile App

- [ ] **MySQL is running** (service started)
- [ ] **Database `final1` exists** (or created via migration)
- [ ] **Laravel tables exist** (drivers, cars, employees, etc.)
- [ ] **Laravel server is running** (`php artisan serve`)
- [ ] **API health check works** (GET /api/mobile/health returns OK)
- [ ] **Can login via API** (POST /api/mobile/login works)

### Network Connectivity

- [ ] **Mobile phone on same WiFi** as computer
- [ ] **Computer IP is accessible** from phone
- [ ] **Port 8000 is open** (check firewall)
- [ ] **Phone can ping computer**

---

## 🚀 COMPLETE SETUP COMMAND

Run all at once:

```bash
# 1. Navigate to project
cd "C:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"

# 2. Clear cache
php artisan config:cache
php artisan cache:clear

# 3. Run migrations (creates tables)
php artisan migrate

# 4. Start Laravel server
php artisan serve --host=192.168.83.201 --port=8000
```

---

## 🔍 TROUBLESHOOTING

### Problem: "Connection refused"

**Solution:**
1. Check MySQL is running
2. Check port 3307 is correct in .env
3. Verify database credentials

### Problem: "SQLSTATE[HY000] [2002]"

**Solution:**
```bash
mysql -h 127.0.0.1 -P 3307 -u root
```

If this works, Laravel connection should work too.

### Problem: "Unknown database 'final1'"

**Solution:**
1. Create database:
```sql
CREATE DATABASE final1;
```

2. Run migrations:
```bash
php artisan migrate
```

### Problem: "Port 3307 already in use"

**Solution:**
```bash
# Find what's using port 3307
netstat -ano | findstr :3307

# Kill the process (replace PID)
taskkill /PID [PID] /F
```

### Problem: Mobile app can't reach server

**Solution:**
1. Check phone is on same WiFi
2. Check server IP (run `ipconfig` on computer)
3. Update Flutter app URL if needed:
   - In app settings → enter correct IP
   - Or edit: `lib/services/api_service.dart` → baseUrl

---

## 📱 Configure Mobile App URL

### Option 1: Runtime (In App)

1. Open app
2. Go to Settings/Debug
3. Enter: `http://192.168.83.201:8000/api/mobile`
4. Save

### Option 2: Edit Code

Edit: `D:\projects\driver_tracking\lib\services\api_service.dart`

```dart
static String baseUrl = 'http://192.168.83.201:8000/api/mobile';
```

Change `192.168.83.201` to your **computer's IP address**

---

## 🌐 Find Your Computer's IP

### Windows

```bash
ipconfig
```

Look for: **IPv4 Address** (e.g., 192.168.1.100)

### Make sure it's the right IP:

1. On phone, connect to WiFi
2. On computer, run: `ipconfig`
3. Match the network prefix (first 3 numbers)

**Example:**
- Computer: 192.168.83.201
- Phone: Should show 192.168.83.x

---

## ✅ FINAL TEST: Connect Everything

### Step 1: Ensure MySQL Running
```bash
mysqld --console
# Keep this terminal open
```

### Step 2: Run Laravel Server (New Terminal)
```bash
cd "your-project-path"
php artisan serve --host=192.168.83.201 --port=8000
```

### Step 3: Test API in Browser (New Tab)
```
http://192.168.83.201:8000/api/mobile/health
```

### Step 4: Start Flutter App
```bash
flutter run -d RF8XB14MEWT
```

### Step 5: On Mobile
- Open app
- If you see error connecting, check:
  1. WiFi connected
  2. API URL correct in app
  3. Laravel server still running

### Step 6: Verify Data Flow
1. Start a trip in app
2. Check Laravel logs (see location data)
3. Check database:
```sql
SELECT * FROM driver_locations ORDER BY created_at DESC LIMIT 1;
```

---

## 📊 Data Flow Diagram

```
Mobile App                 Laravel Server              MySQL Database
   (Flutter)                 (PHP/API)                   (Port 3307)
     |                           |                            |
     |                           |                            |
1.   |--- POST login ----------->|                            |
     |                           |--- SELECT from drivers --->|
     |<--- token ----------------<--- return user ----------|
     |                           |                            |
     |                           |                            |
2.   |--- POST location -------->|                            |
     |  (10m intervals)          |--- INSERT location ------->|
     |                           |                            |
     |<--- success ---------------<--- return ID ------------|
     |                           |                            |
     |                           |                            |
3.   |--- GET locations -------->|                            |
     |  (every 1 second)         |--- SELECT locations ----->|
     |                           |                            |
     |<--- route data -----------<--- return points ---------|
     |                           |                            |
```

---

## 🎯 SUCCESS INDICATORS

### When Everything is Connected:

✅ **Laravel Server**
- Shows: "Laravel development server started"
- No errors in console

✅ **API Health Check**
- Returns: `{"status": "ok", "database": "final1"}`

✅ **Mobile App**
- Logs in successfully
- Starts trip without errors
- Shows "GPS Active" on tracking screen

✅ **Website**
- Shows live tracking page
- Displays active drivers
- Map shows location updates

✅ **Database**
- `driver_locations` table has data
- `trip_history` table has data
- Timestamps are current

---

## 📋 Before You Run Mobile App

**Verify Checklist:**

```
MySQL Status:
☐ MySQL service running
☐ Port 3307 accessible
☐ Database "final1" exists

Laravel Status:
☐ `php artisan serve` running
☐ Server accessible at http://192.168.83.201:8000
☐ API health check returns OK
☐ Migrations completed

Network Status:
☐ Phone on same WiFi as computer
☐ Phone can ping computer IP
☐ No firewall blocking port 8000

Database Tables:
☐ drivers table exists (with test driver)
☐ cars table exists
☐ employees table exists
☐ employee_requests table exists
```

**Only start mobile app when ALL checkboxes are done! ✅**

---

## 🚀 QUICK START

For fast setup:

```bash
# Terminal 1: Start MySQL
mysqld --console

# Terminal 2: Start Laravel
cd "your-project"
php artisan serve --host=YOUR_IP --port=8000

# Terminal 3: Run mobile app
cd "driver_tracking"
flutter run -d RF8XB14MEWT
```

Now everything should be connected! ✨
