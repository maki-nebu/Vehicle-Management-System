# VMS Driver App - Login Troubleshooting Guide

## 🔍 Common Login Issues & Solutions

### Issue 1: "Settings Button Not Opening"

**Location**: Top-right corner of login screen (⚙️ icon)

**Expected Behavior**:
- Click settings icon
- Dialog appears with dark blue background
- Shows "Server Configuration" title
- Has input field with current server URL
- Has Cancel and Save buttons

**If Dialog Not Opening**:

1. **Check if button exists**:
   - Look for gear icon (⚙️) in top-right corner
   - It should be white colored
   - Size: 28px

2. **Verify implementation**:
   ```dart
   // Settings button (line 242-251 in login_screen.dart)
   IconButton(
     icon: const Icon(Icons.settings_rounded, color: Colors.white, size: 28),
     onPressed: _showServerSettingsDialog,
   )
   ```

3. **Test the dialog function**:
   - Function `_showServerSettingsDialog()` starts at line 83
   - It should display a dark-themed AlertDialog
   - Background color: `#0A1628` (dark navy)
   - Yellow accents: `#FFB300`

**Quick Fix**:
If settings not working, you can manually change server URL by:
1. Enable demo mode (see below)
2. Test offline first
3. Then contact support for server configuration

---

### Issue 2: "Can't Login" - Detailed Solutions

#### ✅ Solution A: Use Demo Mode
**Best for testing without backend**

1. Scroll to bottom of login screen
2. Find "Demo Mode" toggle box
3. Turn ON the switch
4. Login credentials auto-fill:
   - Email: `driver@example.com`
   - Password: `password`
5. Click yellow LOGIN button
6. Should successfully reach dashboard

**What Demo Mode Does**:
- Works without backend server
- Uses mock/fake data
- Tests app functionality
- No real database connection

---

#### ✅ Solution B: Test Backend Connection
**Before attempting real login**

1. **Make sure backend server is running**:
   ```bash
   # Option 1: Use batch file
   START_BACKEND_SERVER.bat
   
   # Option 2: Manual command
   cd "C:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"
   php artisan serve --host=192.168.173.201 --port=8000
   ```

2. **Verify server is accessible**:
   - Open browser
   - Go to: `http://192.168.173.201:8000/api/health`
   - Should see response (any response is good)
   - If browser shows error → server not running

3. **Test from app**:
   - On login screen, click "Test Server Connection" button
   - Wait for result:
     - ✅ Green "Connected ✓" → Server working
     - ❌ Red "Connection Failed" → Server issue

---

#### ✅ Solution C: Configure Correct Server URL

**If using different IP or server**:

1. Click settings icon (⚙️) top-right
2. Dialog opens with current URL
3. Update URL format:
   ```
   http://YOUR_IP_ADDRESS:8000/api
   ```
   Examples:
   - `http://192.168.173.201:8000/api` (current)
   - `http://192.168.1.100:8000/api` (different network)
   - `http://10.0.2.2:8000/api` (Android emulator)

4. Click "Save"
5. Click "Test Server Connection"
6. If green checkmark → try login

---

#### ✅ Solution D: Verify Network Connection

**Phone/Device Requirements**:

1. **WiFi Connection**:
   - Phone must be on SAME WiFi as computer running backend
   - Check WiFi name matches
   - Try toggling WiFi off/on

2. **Firewall Check**:
   - Windows Firewall might block port 8000
   - Allow PHP through firewall temporarily
   - Or disable firewall for testing

3. **IP Address Verification**:
   ```bash
   # On Windows PC, check IP:
   ipconfig
   
   # Look for:
   # IPv4 Address: 192.168.173.201
   ```

---

#### ✅ Solution E: Check Credentials

**Real Backend Login**:

1. **Verify user exists in database**:
   - Open database: `final1`
   - Table: `drivers`
   - Check `email` column

2. **Password must match**:
   - Laravel uses hashed passwords
   - Ensure password is correct
   - Case-sensitive

3. **Test with known user**:
   ```
   Email: admin@vms.com (example)
   Password: your_actual_password
   ```

---

### Issue 3: "Error Messages"

#### Error: "Connection timeout - Server not responding"
**Meaning**: App can't reach backend server

**Fix**:
1. Start backend server (see Solution B)
2. Verify IP address is correct
3. Check phone on same network
4. Try demo mode instead

---

#### Error: "Invalid credentials"
**Meaning**: Email/password wrong

**Fix**:
1. Double-check email spelling
2. Verify password (use eye icon to show)
3. Check database has this user
4. Try demo mode to test app works

---

#### Error: "Cannot reach server at [URL]"
**Meaning**: Network connectivity issue

**Fix**:
1. Verify URL format correct
2. Check server is running
3. Ensure phone on correct WiFi
4. Test connection button
5. Use demo mode

---

## 🔄 Complete Login Flow

### **Recommended Testing Steps**:

1. **First Time Setup**:
   ```
   a) Enable demo mode
   b) Test login with demo credentials
   c) Verify app works (reach dashboard)
   d) Logout
   ```

2. **Configure Backend**:
   ```
   a) Turn OFF demo mode
   b) Start backend server on PC
   c) Click "Test Server Connection"
   d) Wait for green checkmark
   ```

3. **Real Login**:
   ```
   a) Enter your real email
   b) Enter your real password
   c) Check "Remember me" (optional)
   d) Click LOGIN button
   e) Wait for dashboard
   ```

---

## 📱 Visual Guide

### **Login Screen Elements**:

```
┌─────────────────────────────────┐
│  [⚙️]                    ← Settings icon (top-right)
│                                  
│     [VMS Logo Image]            
│                                  
│   Welcome Back                  
│   Sign in to your account       
│                                  
│   ┌──────────────────────┐     
│   │ 👤 Email/Username    │     
│   └──────────────────────┘     
│                                  
│   ┌──────────────────────┐     
│   │ 🔒 Password    👁️    │     
│   └──────────────────────┘     
│                                  
│   ☑️ Remember me    Forgot?     
│                                  
│   ┌──────────────────────┐     
│   │   LOGIN  →            │ ← Yellow button
│   └──────────────────────┘     
│                                  
│   ────────  OR  ────────       
│                                  
│   Don't have account? Register  
│                                  
│   ┌──────────────────────┐     
│   │ ⚡ Demo Mode          │     
│   │ Test without backend │     
│   │              [Switch]│ ← Toggle ON for demo
│   └──────────────────────┘     
│                                  
│   [📡 Test Server Connection]   
│   Server: http://192.168...     
└─────────────────────────────────┘
```

---

## 🛠️ Developer Debug Steps

### **If still having issues**:

1. **Check Flutter logs**:
   ```bash
   flutter run
   # Watch console for error messages
   ```

2. **Test API manually**:
   ```bash
   # Using curl or Postman
   POST http://192.168.173.201:8000/api/login
   Body: {
     "email": "driver@example.com",
     "password": "password"
   }
   ```

3. **Verify backend routes**:
   ```bash
   php artisan route:list | grep login
   # Should show: POST /api/login
   ```

4. **Check Laravel logs**:
   ```
   storage/logs/laravel.log
   # Look for authentication errors
   ```

---

## 📞 Quick Reference

### **Demo Mode Credentials**
- Email: `driver@example.com`
- Password: `password`

### **Default Server URL**
- `http://192.168.173.201:8000/api`

### **Backend Server Path**
```
C:\Users\user\Desktop\Vehicle Management System\
Vehicle Management System\Vehicle Management System\
Vehicle Management System
```

### **Test Connection Endpoint**
- `http://192.168.173.201:8000/api/health`

---

## ✅ Success Indicators

### **You know it's working when**:
1. ✅ Settings dialog opens with dark blue background
2. ✅ Test connection shows green checkmark
3. ✅ Login button shows loading spinner
4. ✅ Success message: "Welcome back, [Name]!"
5. ✅ Dashboard appears with driver info

---

**Last Updated**: Query #27  
**App Version**: 1.0.0+1  
**Status**: Production Ready
