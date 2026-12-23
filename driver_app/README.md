# VMS Driver Mobile App

A Flutter mobile application for drivers in the Vehicle Management System.

## 🚗 Features

### Core Functionality
- **Driver Authentication** - Secure login with JWT tokens
- **Dashboard** - Real-time overview of trips and statistics
- **Job Management** - Start/stop trips with location tracking
- **Location Services** - GPS tracking during active trips
- **Fuel Requests** - Submit fuel requests for vehicles
- **Complaints** - Report issues and problems
- **Profile Management** - Update driver information

### User Experience
- Modern, professional UI design
- Real-time data synchronization
- Offline capabilities for basic functions
- Push notifications (planned)
- Multi-language support (planned)

### Technical Features
- RESTful API integration with Laravel backend
- JWT-based authentication
- Secure data storage
- Location tracking with background services
- Error handling and retry mechanisms

## 🛠️ Setup Instructions

### Prerequisites
- Flutter SDK (>=3.0.0)
- Dart SDK (>=3.0.0)
- Android Studio / VS Code
- Android device or emulator (API level 21+)

### Installation

1. **Clone the repository**
```bash
git clone <repository-url>
cd driver_app
```

2. **Install dependencies**
```bash
flutter pub get
```

3. **Configure API endpoints**
Edit `lib/utils/constants.dart` and update the base URL:
```dart
static const String baseUrl = 'http://YOUR-SERVER-IP:8000'; // Change this
```

4. **Android setup**
- Ensure Android SDK is installed
- Enable Developer Options and USB Debugging on your device

5. **Run the app**
```bash
flutter run
```

## 📱 App Structure

### Architecture
- **Provider Pattern** - State management
- **Service Layer** - API calls and data handling
- **Repository Pattern** - Data abstraction
- **Clean Architecture** - Separation of concerns

### Directory Structure
```
lib/
├── main.dart                 # App entry point
├── models/                   # Data models
├── providers/               # State management
├── screens/                # UI screens
│   ├── auth/               # Authentication screens
│   ├── dashboard/          # Dashboard screens
│   └── widgets/            # Reusable widgets
├── services/               # API and storage services
└── utils/                  # Constants and utilities
```

### Key Components

#### Models
- `Driver` - Driver information
- `Job` - Trip/job details
- `DashboardData` - Dashboard statistics
- `FuelRequest` - Fuel request data
- `Complaint` - Issue reporting

#### Providers
- `AuthProvider` - Authentication state
- `DashboardProvider` - Dashboard data
- `LocationProvider` - GPS and location services

#### Services
- `ApiService` - REST API communication
- `AuthService` - Authentication and storage

## 🔧 Configuration

### API Endpoints
The app connects to the Laravel backend via these endpoints:
- `POST /api/driver/login` - Authentication
- `GET /api/driver/dashboard` - Dashboard data
- `POST /api/driver/jobs/{id}/start` - Start job
- `POST /api/driver/jobs/{id}/stop` - Stop job
- `POST /api/driver/location` - Update location
- `GET /api/driver/fuel-requests` - Fuel requests
- `POST /api/driver/complaints` - Submit complaint

### Permissions
The app requires these permissions:
- **Internet** - API communication
- **Location** - GPS tracking
- **Background Location** - Continue tracking when app is backgrounded

## 🚀 Building for Production

### Android Release Build
1. **Generate signing key**
```bash
keytool -genkey -v -keystore ~/upload-keystore.jks -keyalg RSA -keysize 2048 -validity 10000 -alias upload
```

2. **Configure signing**
Create `android/key.properties`:
```properties
storePassword=<your-password>
keyPassword=<your-password>
keyAlias=upload
storeFile=<path-to-keystore>/upload-keystore.jks
```

3. **Build APK**
```bash
flutter build apk --release
```

4. **Build App Bundle**
```bash
flutter build appbundle --release
```

## 📋 Testing

### Unit Tests
```bash
flutter test
```

### Integration Tests
```bash
flutter drive --target=test_driver/app.dart
```

### Manual Testing Checklist
- [ ] Login with valid credentials
- [ ] Dashboard loads correctly
- [ ] Start/stop jobs function
- [ ] Location tracking works
- [ ] Fuel requests submit
- [ ] Complaints submit
- [ ] Logout works properly

## 🔍 Troubleshooting

### Common Issues

#### Network Connection Errors
- Check if the Laravel API server is running
- Verify the base URL in constants.dart
- Ensure device has internet connection

#### Location Permission Denied
- Grant location permissions in app settings
- Enable high accuracy mode in device settings

#### Build Errors
- Run `flutter clean` and `flutter pub get`
- Check Flutter and Dart SDK versions
- Verify Android SDK setup

### Debug Mode
Enable debug logging by setting:
```dart
static const bool isDebugMode = true;
```

## 🔐 Security

### Authentication
- JWT tokens stored securely using FlutterSecureStorage
- Automatic token refresh
- Secure logout clears all stored data

### API Communication
- HTTPS recommended for production
- Request/response validation
- Error handling for security failures

### Location Privacy
- Location data only sent during active jobs
- No location tracking when offline
- User can view and control location sharing

## 📈 Performance

### Optimization
- Image caching for better performance
- Lazy loading of data
- Background sync for offline capabilities
- Battery optimization for location services

### Monitoring
- Error tracking and reporting
- Performance metrics collection
- User analytics (privacy-compliant)

## 🔄 Updates

### Over-the-Air Updates
- Plan to implement CodePush or similar
- Update notifications in-app
- Gradual rollout capabilities

## 👥 Support

For technical support:
1. Check the troubleshooting section
2. Review API documentation
3. Contact the development team

## 📄 License

This project is licensed under the MIT License.

## 🎯 Roadmap

### Version 1.1
- [ ] Push notifications
- [ ] Offline mode improvements
- [ ] Trip history with maps
- [ ] Photo attachments for complaints

### Version 1.2
- [ ] Multi-language support
- [ ] Dark theme
- [ ] Voice commands
- [ ] Advanced reporting

### Version 2.0
- [ ] Driver chat system
- [ ] Advanced analytics
- [ ] Route optimization
- [ ] Maintenance reminders