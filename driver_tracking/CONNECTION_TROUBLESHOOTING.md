# 🔧 Connection Troubleshooting Guide

## Problem: "Unable to reach server at http://..."

This means your phone cannot connect to your computer's backend server.

---

## Step-by-Step Fix

### ✅ Step 1: Check Backend Server is Running

Open terminal/command prompt on your computer:

```bash
cd /path/to/your/laravel/project

# Start server with network access
php artisan serve --host=0.0.0.0 --port=8000
```

You should see:
```
Laravel development server started: http://0.0.0.0:8000
```

**Keep this terminal window open!** Don't close it.

---

### ✅ Step 2: Find Your Computer's IP Address

#### On Windows:
1. Open Command Prompt (cmd)
2. Run:
```bash
ipconfig
```
3. Look for **"IPv4 Address"** under your WiFi adapter
4. Example: `192.168.1.105` or `10.0.0.15`

#### On Mac:
1. Open Terminal
2. Run:
```bash
ifconfig | grep "inet "
```
3. Look for IP starting with `192.168.x.x` or `10.0.x.x`

#### On Linux:
```bash
ip addr show
```
Look for `inet 192.168.x.x`

**Write down this IP address!** Example: `192.168.1.105`

---

### ✅ Step 3: Check Phone and Computer on Same WiFi

**CRITICAL:** Your phone and computer MUST be on the same WiFi network!

On your phone:
1. Go to Settings → WiFi
2. Check WiFi name (SSID)

On your computer:
1. Check WiFi connection
2. Make sure it's the **SAME** network name

❌ **Won't work:**
- Phone on mobile data, computer on WiFi
- Phone on WiFi A, computer on WiFi B
- Phone on guest WiFi, computer on main WiFi

✅ **Will work:**
- Both on same home WiFi
- Both on same office WiFi

---

### ✅ Step 4: Test Connection from Phone Browser

Before using the app, test with your phone's browser:

1. Open **Chrome** or **Safari** on your phone
2. Type in address bar:
```
http://YOUR_IP_ADDRESS:8000
```
Example: `http://192.168.1.105:8000`

3. Press Enter

**Expected Results:**

✅ **SUCCESS:** You see Laravel welcome page or your website
❌ **FAIL:** "Can't reach this page" or timeout

If it fails, continue to Step 5...

---

### ✅ Step 5: Check Windows Firewall (Windows Users)

Windows Firewall often blocks incoming connections on port 8000.

#### Option A: Temporarily Disable Firewall (Testing Only)
1. Open Windows Security
2. Go to "Firewall & network protection"
3. Click your active network (Private/Public)
4. Turn **OFF** "Windows Defender Firewall"
5. Try connecting from phone again
6. **Remember to turn it back ON after testing!**

#### Option B: Add Firewall Rule (Recommended)
1. Press Windows key + R
2. Type: `wf.msc` and press Enter
3. Click "Inbound Rules" → "New Rule"
4. Select "Port" → Next
5. Select "TCP", enter port: `8000` → Next
6. Select "Allow the connection" → Next
7. Check all profiles → Next
8. Name: "Laravel Server" → Finish

---

### ✅ Step 6: Verify Backend Routes Exist

In your Laravel project, check `routes/api.php`:

```bash
cat routes/api.php
```

Should contain:
```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/health', function() {
    return response()->json(['status' => 'ok']);
});

Route::post('/login', [AuthController::class, 'login']);
```

If missing, add them!

---

### ✅ Step 7: Test API Endpoint

From your computer's browser, test:

```
http://localhost:8000/api/health
```

Should show:
```json
{"status":"ok"}
```

If you get 404, your routes are wrong!

---

### ✅ Step 8: Configure App with Correct URL

In the Flutter app on your phone:

1. Tap **Settings icon** (⚙️) in top right
2. Enter EXACTLY:
```
http://YOUR_IP_ADDRESS:8000/api
```

Examples:
- ✅ `http://192.168.1.105:8000/api`
- ✅ `http://10.0.0.50:8000/api`
- ❌ `http://localhost:8000/api` (Won't work!)
- ❌ `http://127.0.0.1:8000/api` (Won't work!)
- ❌ `http://192.168.1.105:8000` (Missing /api!)

3. Tap "Save & Test"

---

### ✅ Step 9: Test Connection in App

1. On login screen, tap **"Test Server Connection"**
2. Wait 5 seconds
3. Check result

**If SUCCESSFUL:** ✅
- Shows "Connection OK"
- Green checkmark
- You can now login!

**If FAILED:** ❌
- Shows error message
- Read the error carefully
- Continue to advanced troubleshooting...

---

## 🔍 Advanced Troubleshooting

### Issue: Connection Timeout

**Cause:** Server not reachable

**Solutions:**
1. Verify IP address is correct
2. Check firewall (Step 5)
3. Ensure server is running (Step 1)
4. Try different port:
```bash
php artisan serve --host=0.0.0.0 --port=8080
```
Then use: `http://YOUR_IP:8080/api`

---

### Issue: 404 Not Found

**Cause:** Routes not configured

**Solution:**
Create health check route in `routes/api.php`:
```php
Route::get('/health', fn() => response()->json(['status' => 'ok']));
```

Clear route cache:
```bash
php artisan route:clear
php artisan config:clear
```

---

### Issue: CORS Error

**Cause:** Cross-Origin Request Blocked

**Solution:**
In Laravel, install and configure CORS:

```bash
composer require fruitcake/laravel-cors
```

In `config/cors.php`:
```php
return [
    'paths' => ['api/*'],
    'allowed_origins' => ['*'],
    'allowed_methods' => ['*'],
    'allowed_headers' => ['*'],
];
```

---

### Issue: "Network unreachable"

**Cause:** Different networks or VPN

**Solutions:**
1. Disconnect VPN on computer
2. Make sure both on 2.4GHz or 5GHz (not mixed)
3. Restart WiFi router
4. Check router settings for "AP Isolation" (should be OFF)

---

### Issue: Works in browser but not in app

**Cause:** App configuration incorrect

**Solutions:**
1. Make sure URL ends with `/api`
2. Check for typos in IP address
3. Try lowercase `http://` not `HTTP://`
4. No trailing slash: `http://192.168.1.105:8000/api` ✅
5. Not: `http://192.168.1.105:8000/api/` ❌

---

## 🧪 Quick Test Commands

### From your computer:
```bash
# Check server is running
curl http://localhost:8000/api/health

# Check from network IP
curl http://192.168.1.105:8000/api/health
```

### From another computer on same network:
```bash
curl http://YOUR_COMPUTER_IP:8000/api/health
```

Should return: `{"status":"ok"}`

---

## 📱 Alternative: Use ngrok (Internet Tunnel)

If local network doesn't work, use ngrok to expose your server:

1. Download ngrok: https://ngrok.com/download
2. Run:
```bash
ngrok http 8000
```
3. Copy the HTTPS URL (e.g., `https://abc123.ngrok.io`)
4. In app, use: `https://abc123.ngrok.io/api`

**Note:** Free ngrok URLs change each time you restart!

---

## 🎯 Common Scenarios

### Scenario 1: Testing on Physical Android Phone
```
Computer IP: 192.168.1.105
Backend: php artisan serve --host=0.0.0.0 --port=8000
App URL: http://192.168.1.105:8000/api
```

### Scenario 2: Testing on Android Emulator
```
Backend: php artisan serve (default localhost)
App URL: http://10.0.2.2:8000/api
```
Note: `10.0.2.2` is emulator's special localhost

### Scenario 3: Testing on iPhone
```
Same as Scenario 1
Computer IP: 192.168.1.105
App URL: http://192.168.1.105:8000/api
```

---

## ✅ Success Checklist

Go through this checklist:

- [ ] Backend server is running (`php artisan serve --host=0.0.0.0`)
- [ ] Found computer's IP address (not 127.0.0.1!)
- [ ] Phone and computer on same WiFi network
- [ ] Can access Laravel page from phone browser
- [ ] Windows Firewall allows port 8000
- [ ] API routes exist in `routes/api.php`
- [ ] `/api/health` endpoint returns JSON
- [ ] App configured with correct URL format
- [ ] URL ends with `/api`
- [ ] No VPN blocking connection
- [ ] Tried "Test Connection" in app

---

## 🆘 Still Not Working?

### Share these details:

1. **Computer IP address:** _____________
2. **URL you're using in app:** _____________
3. **Server output:** (copy from terminal)
4. **Phone browser test result:** (works/fails)
5. **Error message in app:** (exact text)
6. **Operating System:** Windows/Mac/Linux
7. **Phone type:** Android/iPhone

---

## 💡 Pro Tips

1. **Use static IP:** Configure router to give your computer a static IP so it doesn't change
2. **Test often:** Check connection before making changes
3. **Check logs:** Look at Laravel logs: `tail -f storage/logs/laravel.log`
4. **Use Postman:** Test API endpoints before trying in app
5. **Restart often:** Restart Laravel server after route changes

---

**Need more help? Let me know your exact error message!** 🚀
