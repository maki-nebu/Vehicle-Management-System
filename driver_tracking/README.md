# Driver Tracking Mobile App 🚛

A Flutter mobile application for driver tracking and trip management, designed to work with your backend vehicle management system.

## Features ✨

- **Driver Authentication** - Login with email/password
- **Connection Testing** - Test backend server connectivity before login
- **Dashboard** - View driver profile, trips, and vehicle information
- **Offline Mode** - Demo mode for testing without backend
- **Session Management** - Automatic login persistence

## Setup Instructions 🛠️

### Prerequisites
- Flutter SDK (3.12.2 or higher)
- Backend API server running (Laravel or similar)
- Android/iOS device or emulator

### Installation

1. **Clone & Install Dependencies**
```bash
flutter pub get
```

2. **Configure Backend Connection**

For testing on different devices:

#### Option A: Android Emulator
- Use: `http://10.0.2.2:8000/api`
- This is the special IP that emulator uses to reach localhost on your PC

#### Option B: Physical Phone (Same WiFi)
1. Find your PC's IP address:
   - **Windows**: Open CMD and run `ipconfig`, look for IPv4 Address
   - **Mac/Linux**: Run `ifconfig` or `ip addr`, look for inet address
   
2. Make sure your backend server is running:
   ```bash
   # For Laravel
   php artisan serve --host=0.0.0.0 --port=8000
   ```

3. Use format: `http://YOUR_IP_ADDRESS:8000/api`
   - Example: `http://192.168.1.105:8000/api`

4. **Important**: Phone and PC must be on the same WiFi network!

### Running the App

```bash
# Run on connected device/emulator
flutter run

# Build APK for Android
flutter build apk

# Build for iOS
flutter build ios
```

## Testing Connection 🔌

1. Open the app
2. Tap the **"Test Server Connection"** button on login screen
3. If connection fails:
   - Check if backend server is running
   - Verify IP address is correct
   - Ensure phone and PC are on same WiFi
   - Check firewall settings (allow port 8000)
   - Tap settings icon to update server URL

## Demo Mode 🎮

For testing without backend:
1. Enable "Demo / Offline Mode" toggle
2. Use credentials:
   - Email: `driver@example.com`
   - Password: `password`

## API Endpoints Expected

The app expects these endpoints on your backend:

- `POST /api/login` - Driver authentication
- `GET /api/health` - Health check (optional)
- `GET /api/user` - Get user profile (with Bearer token)

## Troubleshooting 🔧

### "Cannot reach server" error
- ✅ Backend server is running
- ✅ Using correct IP address
- ✅ Port 8000 is accessible
- ✅ Phone connected to same WiFi
- ✅ Firewall allows connection

### "Connection timeout"
- Backend might not be running
- Wrong IP address
- Network connectivity issues

### Login fails with valid credentials
- Check backend database has user records
- Verify API returns proper JSON response
- Check Laravel logs for errors

## Project Structure 📁

```
lib/
├── models/
│   └── user_model.dart          # User/Driver data model
├── screens/
│   ├── login_screen.dart        # Login & connection testing
│   └── dashboard_screen.dart    # Main driver dashboard
├── services/
│   ├── api_service.dart         # HTTP API calls
│   └── auth_service.dart        # Authentication logic
└── main.dart                     # App entry point
```

## Next Features 🚀

- [ ] GPS tracking & live location
- [ ] Trip management
- [ ] Route navigation
- [ ] Vehicle inspection checklist
- [ ] Push notifications
- [ ] Delivery proof capture

## Technology Stack

- **Framework**: Flutter 3.12.2
- **Language**: Dart
- **HTTP Client**: http package
- **Local Storage**: shared_preferences
- **Backend**: Laravel Sanctum (or compatible REST API)

## Need Help?

1. Check connection using "Test Server Connection" button
2. Review server logs for API errors
3. Verify network connectivity
4. Use Demo Mode to test app without backend
