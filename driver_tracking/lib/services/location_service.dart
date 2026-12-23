import 'dart:async';
import 'package:geolocator/geolocator.dart';
import 'package:permission_handler/permission_handler.dart';
import 'api_service.dart';

class LocationService {
  static StreamSubscription<Position>? _positionStream;
  static StreamSubscription<Position>? _positionStreamSubscription;
  static Position? _lastPosition;
  static bool _isTracking = false;
  
  // Expose position stream for real-time updates
  static Stream<Position>? get positionStream {
    if (!_isTracking) return null;
    
    return Geolocator.getPositionStream(
      locationSettings: const LocationSettings(
        accuracy: LocationAccuracy.high,
        distanceFilter: 10,
      ),
    );
  }

  // Get current location (alias for getCurrentPosition)
  static Future<Position> getCurrentLocation() async {
    final position = await getCurrentPosition();
    if (position == null) {
      throw Exception('Unable to get current location');
    }
    return position;
  }

  // Check if location services are enabled
  static Future<bool> isLocationServiceEnabled() async {
    return await Geolocator.isLocationServiceEnabled();
  }

  // Check location permission status
  static Future<LocationPermission> checkPermission() async {
    return await Geolocator.checkPermission();
  }

  // Request location permission
  static Future<LocationPermission> requestPermission() async {
    LocationPermission permission = await Geolocator.checkPermission();
    
    if (permission == LocationPermission.denied) {
      permission = await Geolocator.requestPermission();
    }
    
    if (permission == LocationPermission.deniedForever) {
      // Open app settings if permission is permanently denied
      await openAppSettings();
    }
    
    return permission;
  }

  // Get current position once
  static Future<Position?> getCurrentPosition() async {
    try {
      // Check if location service is enabled
      bool serviceEnabled = await Geolocator.isLocationServiceEnabled();
      if (!serviceEnabled) {
        throw Exception('Location services are disabled');
      }

      // Check permission
      LocationPermission permission = await checkPermission();
      if (permission == LocationPermission.denied) {
        permission = await requestPermission();
      }

      if (permission == LocationPermission.deniedForever ||
          permission == LocationPermission.denied) {
        throw Exception('Location permission denied');
      }

      // Get current position
      Position position = await Geolocator.getCurrentPosition(
        desiredAccuracy: LocationAccuracy.high,
      );

      _lastPosition = position;
      return position;
    } catch (e) {
      print('Error getting current position: $e');
      return null;
    }
  }

  // Start tracking location continuously
  static Future<bool> startTracking({
    required int driverId,
    int? tripId,
    Duration updateInterval = const Duration(seconds: 30),
  }) async {
    if (_isTracking) {
      print('Tracking is already running');
      return false;
    }

    try {
      // Check permissions first
      bool serviceEnabled = await isLocationServiceEnabled();
      if (!serviceEnabled) {
        throw Exception('Please enable location services');
      }

      LocationPermission permission = await checkPermission();
      if (permission == LocationPermission.denied) {
        permission = await requestPermission();
      }

      if (permission == LocationPermission.deniedForever ||
          permission == LocationPermission.denied) {
        throw Exception('Location permission is required for tracking');
      }

      // Configure location settings
      const LocationSettings locationSettings = LocationSettings(
        accuracy: LocationAccuracy.high,
        distanceFilter: 10, // Update every 10 meters
      );

      // Start listening to position updates
      _positionStream = Geolocator.getPositionStream(
        locationSettings: locationSettings,
      ).listen(
        (Position position) async {
          _lastPosition = position;
          
          // Send location to backend
          await _sendLocationToBackend(
            driverId: driverId,
            position: position,
            tripId: tripId,
          );
        },
        onError: (error) {
          print('Error in position stream: $error');
        },
      );

      _isTracking = true;
      print('Location tracking started');
      return true;
    } catch (e) {
      print('Error starting tracking: $e');
      return false;
    }
  }

  // Send location data to backend
  static Future<void> _sendLocationToBackend({
    required int driverId,
    required Position position,
    int? tripId,
  }) async {
    try {
      await ApiService.sendLocationUpdate(
        driverId: driverId,
        latitude: position.latitude,
        longitude: position.longitude,
        speed: position.speed,
        heading: position.heading,
        accuracy: position.accuracy,
        tripId: tripId,
      );

      print('Location sent: ${position.latitude}, ${position.longitude}');
    } catch (e) {
      print('Error sending location to backend: $e');
    }
  }

  // Stop tracking
  static Future<void> stopTracking() async {
    await _positionStream?.cancel();
    _positionStream = null;
    _isTracking = false;
    print('Location tracking stopped');
  }

  // Get current tracking status
  static bool get isTracking => _isTracking;

  // Get last known position
  static Position? get lastPosition => _lastPosition;

  // Calculate distance between two points (in meters)
  static double calculateDistance({
    required double startLatitude,
    required double startLongitude,
    required double endLatitude,
    required double endLongitude,
  }) {
    return Geolocator.distanceBetween(
      startLatitude,
      startLongitude,
      endLatitude,
      endLongitude,
    );
  }

  // Format coordinates for display
  static String formatCoordinates(Position position) {
    return '${position.latitude.toStringAsFixed(6)}, ${position.longitude.toStringAsFixed(6)}';
  }

  // Get location accuracy status
  static String getAccuracyStatus(double accuracy) {
    if (accuracy < 10) return 'Excellent';
    if (accuracy < 30) return 'Good';
    if (accuracy < 50) return 'Fair';
    return 'Poor';
  }
}
