# Quick Setup Guide - Connect Phone to Backend 📱

## Step-by-Step Setup for Physical Phone

### 1️⃣ Start Your Backend Server

Make sure your Laravel backend is accessible from network:

```bash
# Navigate to your backend project
cd /path/to/your/backend

# Start server with network access
php artisan serve --host=0.0.0.0 --port=8000
```

You should see:
```
Laravel development server started: http://0.0.0.0:8000
```

### 2️⃣ Find Your Computer's IP Address

#### Windows:
```bash
ipconfig
```
Look for: **IPv4 Address** (e.g., `192.168.1.105`)

#### Mac:
```bash
ifconfig | grep "inet "
```
Look for IP starting with `192.168.x.x` or `10.0.x.x`

#### Linux:
```bash
ip addr show
```
Look for IP starting with `192.168.x.x`

### 3️⃣ Test Backend from Browser

On your phone's browser, visit:
```
http://YOUR_IP_ADDRESS:8000
```

Example: `http://192.168.1.105:8000`

✅ If you see your Laravel welcome page, connection works!
❌ If it doesn't load, check Step 4

### 4️⃣ Common Issues & Fixes

#### Issue: Phone can't reach PC
**Solution:**
- Ensure phone and PC on same WiFi network
- Check Windows Firewall settings
- Temporarily disable firewall to test

#### Issue: Port 8000 blocked
**Solution:**
Windows Firewall:
1. Open Windows Defender Firewall
2. Click "Advanced settings"
3. Add Inbound Rule for port 8000
4. Allow TCP connections

#### Issue: Backend returns 404
**Solution:**
- Make sure you're using `/api` at the end
- Example: `http://192.168.1.105:8000/api`

### 5️⃣ Configure App

1. Open the Driver Tracking app on your phone
2. Tap the **Settings icon** (⚙️) in top right
3. Enter your server URL:
   ```
   http://YOUR_IP:8000/api
   ```
4. Tap **"Save & Test"**
5. Wait for connection test result

### 6️⃣ Test Connection

1. On login screen, tap **"Test Server Connection"**
2. Check result:
   - ✅ **Connection OK** - You're ready to login!
   - ❌ **Connection Failed** - Review troubleshooting below

### 7️⃣ Login

Use your backend credentials:
- Email: `your-driver@email.com`
- Password: `your-password`

Or use **Demo Mode** for offline testing.

---

## Network Configuration Examples

### Home WiFi Setup
```
PC: 192.168.1.105:8000
Phone: Connected to same WiFi
App URL: http://192.168.1.105:8000/api
```

### Office Network
```
PC: 10.0.1.50:8000
Phone: Connected to office WiFi
App URL: http://10.0.1.50:8000/api
```

### Android Emulator
```
App URL: http://10.0.2.2:8000/api
```
(Emulator's special localhost address)

---

## Troubleshooting Checklist ✓

- [ ] Backend server is running (`php artisan serve --host=0.0.0.0`)
- [ ] Found correct PC IP address (192.168.x.x)
- [ ] Phone connected to same WiFi as PC
- [ ] Can access backend from phone browser
- [ ] Used correct URL format: `http://IP:8000/api`
- [ ] Firewall allows port 8000
- [ ] Database has user records
- [ ] Used `/api` at the end of URL

---

## Still Having Issues?

### Test with CURL (Advanced)

From another computer on same network:
```bash
curl http://YOUR_IP:8000/api/health
```

Should return response without timeout.

### Check Laravel Logs

```bash
tail -f storage/logs/laravel.log
```

Watch for errors when app tries to connect.

### Enable Laravel Debug Mode

In `.env`:
```
APP_DEBUG=true
```

This will show detailed error messages.

---

## Success! 🎉

Once connection test passes:
1. Login with your credentials
2. You should see the Driver Dashboard
3. Start using the app!

Need more features? The app is ready for GPS tracking, trip management, and more!
