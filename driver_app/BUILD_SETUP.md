# Flutter Driver App - Build Setup Guide

## Current Issue: Gradle Download Timeout

The app is experiencing Gradle download timeouts due to network connectivity issues. Here are several solutions to try:

### Solution 1: Use a VPN or Different Network
The most effective solution is often to use a VPN or switch to a different network connection (mobile hotspot, different WiFi) to download Gradle.

### Solution 2: Manual Gradle Installation
1. Download Gradle 7.4.2 manually from: https://services.gradle.org/distributions/gradle-7.4.2-all.zip
2. Extract it to: `C:\Users\user\.gradle\wrapper\dists\gradle-7.4.2-all\[hash-folder]\`
3. Run `flutter clean` and `flutter run`

### Solution 3: Use Android Studio
1. Open the `driver_app/android` folder in Android Studio
2. Let Android Studio download and configure Gradle automatically
3. Once successful, return to VS Code and run `flutter run`

### Solution 4: Offline Build (if Gradle is eventually downloaded)
Once Gradle downloads successfully once, subsequent builds will be much faster.

## API Configuration

The app is configured to connect to your Laravel backend. Update the API URL in `lib/utils/constants.dart`:

- **For Android Emulator**: `http://10.0.2.2:8000` (already configured)
- **For Physical Device**: `http://YOUR_COMPUTER_IP:8000`
- **For Production**: `https://your-domain.com`

## App Features Implemented

✅ **Authentication System**
- JWT token-based login
- Secure storage for tokens
- Auto-logout on token expiry

✅ **Driver Dashboard**
- Real-time statistics display
- Trip counters and fuel status
- Safety score tracking

✅ **Job Management**
- View assigned trips
- Start/Stop trip functionality
- GPS location tracking during trips
- Trip status updates

✅ **Fuel Request System**
- Submit fuel requests with current level
- Calculate required liters and cost
- View request history and status

✅ **Complaint System**
- Submit complaints with title and description
- View complaint history
- Status tracking

✅ **Profile Management**
- View and edit driver profile
- Update contact information
- Change password functionality

✅ **Location Services**
- Real-time GPS tracking
- Location updates during active trips
- Permission handling

## Next Steps (once build works)

1. **Test on Emulator/Device**: Verify all screens load correctly
2. **API Integration**: Test with your Laravel backend
3. **GPS Testing**: Test location services on physical device
4. **Performance**: Check app performance and memory usage
5. **UI Polish**: Fine-tune any visual elements

## Troubleshooting

### Common Issues:
1. **Location Permission**: Grant location permissions when prompted
2. **Network Connectivity**: Ensure device can reach your Laravel server
3. **Token Expiry**: App will redirect to login when tokens expire

### Debug Commands:
```bash
flutter clean
flutter pub get
flutter doctor -v
flutter run --verbose
```

The app architecture is solid and ready for testing once the Gradle build issue is resolved.