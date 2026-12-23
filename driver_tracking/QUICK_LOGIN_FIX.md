# Quick Login Fix Guide

## 🚀 Try These Solutions (In Order)

### ✅ Solution 1: Use Demo Mode (Easiest - Test App Works)

1. Open the app
2. Scroll down to bottom
3. Find "Demo Mode" box
4. Turn the switch **ON** (should turn green)
5. Credentials will auto-fill:
   - Email: `driver@example.com`
   - Password: `password`
6. Click **LOGIN** button

**If this works** → App is working fine, issue is with backend connection

---

### ✅ Solution 2: Start Backend Server

The backend server must be running for real login to work.

**Quick Start:**
1. Double-click the file: `START_BACKEND_SERVER.bat`
2. A black window should open and stay open
3. Look for text like: "Laravel development server started"
4. Keep this window open while using the app

**Manual Start (if batch file doesn't work):**
1. Open Command Prompt (CMD)
2. Copy and paste this command:
```bash
cd "C:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System" && php artisan serve --host=192.168.173.201 --port=8000
```
3. Press Enter
4. Keep window open

---

### ✅ Solution 3: Test Server Connection

1. On login screen, click **"Test Server Connection"** button
2. Wait for result:
   - ✅ **Green "Connected ✓"** → Server is working, try login again
   - ❌ **Red "Connection Failed"** → Server not running or wrong IP

---

### ✅ Solution 4: Check Server URL

1. Click the **settings icon (⚙️)** in top-right corner
2. Check the URL shown:
   - Should be: `http://192.168.173.201:8000/api`
3. If different, type the correct URL
4. Click **Save**
5. Click **Test Server Connection**

---

### ✅ Solution 5: Verify Network

**Make sure:**
- Your phone is connected to WiFi
- Your computer is on the SAME WiFi network
- Both devices can see each other

**Test on computer:**
1. Open browser on your PC
2. Go to: `http://192.168.173.201:8000/api/health`
3. Should see some response (any response is good)
4. If error → server not running

---

## 🔍 What Error Do You See?

### Error: "Connection timeout - Server not responding"
**Fix**: Start the backend server (Solution 2)

### Error: "Invalid credentials"
**Fix**: 
1. Try demo mode first
2. Check if user exists in database
3. Verify password is correct

### Error: "Cannot reach server"
**Fix**:
1. Start backend server
2. Check both devices on same WiFi
3. Verify IP address: `192.168.173.201`

### No error, just nothing happens
**Fix**:
1. Check internet/WiFi connection
2. Restart the app
3. Try demo mode

---

## 🎯 Most Common Issue

**95% of login failures = Backend server not running**

**Quick Check:**
```bash
# On your PC, open browser and go to:
http://192.168.173.201:8000

# Should see Laravel welcome page or API response
# If error → start the server!
```

---

## 📞 Need Help? Tell Me:

1. **What error message do you see?**
   - "Connection failed"?
   - "Invalid credentials"?
   - "Timeout"?
   - No message at all?

2. **Did you try demo mode?**
   - Does it work?

3. **Is backend server running?**
   - Did you run START_BACKEND_SERVER.bat?
   - Is the black window still open?

4. **What happens when you click "Test Server Connection"?**
   - Green checkmark?
   - Red error?

---

## ✅ Expected Working Flow

```
1. Start backend server on PC
   ↓
2. Black window stays open with "Laravel development server started"
   ↓
3. Open app on phone
   ↓
4. Click "Test Server Connection"
   ↓
5. See green checkmark "Connected ✓"
   ↓
6. Enter your email and password
   ↓
7. Click LOGIN
   ↓
8. Dashboard appears!
```

---

**Quick Answer**: Try Solution 1 (Demo Mode) first to verify the app works!
