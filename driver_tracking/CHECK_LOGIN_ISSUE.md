# 🔍 Login Issue Troubleshooting

## Quick Checks:

### 1. Is Backend Server Running?

**Start the backend server:**
```bash
cd "C:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"
php artisan serve --host=192.168.173.201 --port=8000
```

Or use the batch file:
```bash
START_BACKEND_SERVER.bat
```

**Check if server is accessible:**
- Open browser
- Go to: `http://192.168.173.201:8000`
- Should see Laravel page

### 2. Test Connection in App

1. Open app
2. Click **Settings** icon (top-right)
3. Check server URL: `http://192.168.173.201:8000/api`
4. Click "Test Connection"

### 3. Try Demo Mode (if backend is down)

On login screen:
- Look for "Demo Mode" toggle
- Turn it ON
- Credentials will auto-fill
- Click Login

### 4. Check Credentials

**Valid test credentials:**
- Email: (your driver email from database)
- Password: (your driver password)

Or use demo:
- Email: `driver@example.com`
- Password: `password`

---

## What error do you see?

- Connection timeout?
- Invalid credentials?
- Nothing happens?
- App crashes?

Tell me the exact error!
