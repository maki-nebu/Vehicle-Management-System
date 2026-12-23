# 🚀 How to Start Your Backend Server

## Quick Steps:

### Method 1: Use the Batch File (Easiest)

1. **Find the file** `START_BACKEND_SERVER.bat` in your Flutter project folder
2. **Double-click** it
3. A black command window will open
4. You should see: `Laravel development server started: http://0.0.0.0:8000`
5. **Keep this window open!** Don't close it while using the app

---

### Method 2: Manual Command Prompt

1. **Open Command Prompt**
   - Press `Windows + R`
   - Type: `cmd`
   - Press Enter

2. **Navigate to your Laravel project:**
   ```cmd
   cd "C:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"
   ```

3. **Start the server:**
   ```cmd
   php artisan serve --host=0.0.0.0 --port=8000
   ```

4. **You should see:**
   ```
   Laravel development server started: http://0.0.0.0:8000
   ```

5. **Keep this window open!**

---

## ✅ After Server Starts:

### Test in Your Phone's Browser First:

1. Open **Chrome** or **Safari** on your phone
2. Type in address bar: `http://192.168.173.201:8000`
3. Press Enter

**Do you see a webpage?**
- ✅ **YES** → Great! Continue to Flutter app
- ❌ **NO** → Firewall is blocking. See fix below.

---

## 🔥 If Firewall Blocks Connection:

Open **Command Prompt as Administrator**:
1. Press `Windows` key
2. Type: `cmd`
3. **Right-click** "Command Prompt"
4. Select **"Run as administrator"**

Run this command:
```cmd
netsh advfirewall firewall add rule name="Laravel Server Port 8000" dir=in action=allow protocol=TCP localport=8000
```

Then test again in phone browser.

---

## 📱 Configure Flutter App:

1. Open the app on your phone
2. Tap **Settings icon** (⚙️) in top right
3. Enter: `http://192.168.173.201:8000/api`
4. Tap **"Save & Test"**
5. Should show "Connection OK" ✅

---

## 🎯 Login to App:

Use one of your existing drivers:
- Email: `driver@gmail.com` (or any driver email from your database)
- Password: (your password)

---

## ⚠️ Important Notes:

1. **Keep the command window open** while using the app
2. **Same WiFi** - Phone and computer must be on same WiFi
3. **Don't close** - Closing the window stops the server
4. **IP Address** - Use `192.168.173.201` not `localhost`

---

## 🔄 To Stop Server:

- Close the command prompt window
- Or press `Ctrl + C` in the terminal

---

## 🐛 Troubleshooting:

### Error: "php is not recognized"
**Fix:** Install PHP or add PHP to your system PATH

### Error: "Could not open input file: artisan"
**Fix:** Make sure you're in the correct Laravel project folder

### Error: "Address already in use"
**Fix:** Port 8000 is busy. Try a different port:
```cmd
php artisan serve --host=0.0.0.0 --port=8080
```
Then use `http://192.168.173.201:8080/api` in the app

### Connection still times out
**Fix:** 
1. Check firewall settings
2. Make sure server is actually running
3. Verify phone on same WiFi

---

## 💡 Pro Tip:

For now, you can also just use **Demo Mode** in the app:
1. Turn ON "Demo / Offline Mode" toggle
2. Login with `driver@example.com` / `password`
3. Test the app without backend!

Then set up the server connection later when you have more time.

---

**Try double-clicking START_BACKEND_SERVER.bat now!** 🚀
