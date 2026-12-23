import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';
import 'package:permission_handler/permission_handler.dart';
import '../services/api_service.dart';
import '../utils/constants.dart';

class LocationProvider with ChangeNotifier {
  Position? _currentPosition;
  bool _isLocationEnabled = false;
  bool _isTracking = false;
  String? _currentJobId;
  String? _errorMessage;
  
  final ApiService _apiService = ApiService();

  // Getters
  Position? get currentPosition => _currentPosition;
  bool get isLocationEnabled => _isLocationEnabled;
  bool get isTracking => _isTracking;
  String? get currentJobId => _currentJobId;
  String? get errorMessage => _errorMessage;
  bool get hasError => _errorMessage != null;

  double? get latitude => _currentPosition?.latitude;
  double? get longitude => _currentPosition?.longitude;
  double? get accuracy => _currentPosition?.accuracy;
  double? get altitude => _currentPosition?.altitude;
  double? get speed => _currentPosition?.speed;

  // Initialize location services
  Future<bool> initializeLocation() async {
    try {
      // Check if location services are enabled
      bool serviceEnabled = await Geolocator.isLocationServiceEnabled();
      if (!serviceEnabled) {
        _setError('Location services are disabled');
        return false;
      }

      // Check location permissions
      LocationPermission permission = await Geolocator.checkPermission();
      if (permission == LocationPermission.denied) {
        permission = await Geolocator.requestPermission();
        if (permission == LocationPermission.denied) {
          _setError('Location permissions are denied');
          return false;
        }
      }

      if (permission == LocationPermission.deniedForever) {
        _setError('Location permissions are permanently denied');
        return false;
      }

      _isLocationEnabled = true;
      _clearError();
      
      // Get initial position
      await getCurrentPosition();
      
      return true;
    } catch (e) {
      _setError('Failed to initialize location: $e');
      return false;
    }
  }

  // Get current position
  Future<Position?> getCurrentPosition() async {
    try {
      if (!_isLocationEnabled) {
        final initialized = await initializeLocation();
        if (!initialized) return null;
      }

      final position = await Geolocator.getCurrentPosition(
        desiredAccuracy: LocationAccuracy.high,
        timeLimit: const Duration(seconds: 10),
      );

      _currentPosition = position;
      _clearError();
      notifyListeners();
      
      return position;
    } catch (e) {
      _setError('Failed to get location: $e');
      return null;
    }
  }

  // Start location tracking for a job
  Future<bool> startTracking(String jobId) async {
    if (_isTracking) {
      await stopTracking();
    }

    try {
      final initialized = await initializeLocation();
      if (!initialized) return false;

      _currentJobId = jobId;
      _isTracking = true;
      _clearError();
      notifyListeners();

      // Start periodic location updates
      _startLocationUpdates();
      
      return true;
    } catch (e) {
      _setError('Failed to start tracking: $e');
      return false;
    }
  }

  // Stop location tracking
  Future<void> stopTracking() async {
    _isTracking = false;
    _currentJobId = null;
    notifyListeners();
  }

  // Start periodic location updates
  void _startLocationUpdates() {
    if (!_isTracking) return;

    // Update location immediately
    _updateLocation();

    // Set up periodic updates
    Stream.periodic(AppConstants.locationUpdateInterval).listen((_) async {
      if (_isTracking && _currentJobId != null) {
        await _updateLocation();
      }
    });
  }

  // Update location and send to server
  Future<void> _updateLocation() async {
    if (!_isTracking || _currentJobId == null) return;

    try {
      final position = await getCurrentPosition();
      if (position != null) {
        // Send location to server
        final response = await _apiService.updateLocation(
          _currentJobId!,
          position.latitude,
          position.longitude,
        );

        if (!response.isSuccess) {
          print('Failed to update location on server: ${response.error}');
        }
      }
    } catch (e) {
      print('Error updating location: $e');
    }
  }

  // Calculate distance between two points
  double calculateDistance(double lat1, double lon1, double lat2, double lon2) {
    return Geolocator.distanceBetween(lat1, lon1, lat2, lon2);
  }

  // Calculate bearing between two points
  double calculateBearing(double lat1, double lon1, double lat2, double lon2) {
    return Geolocator.bearingBetween(lat1, lon1, lat2, lon2);
  }

  // Get location permission status
  Future<LocationPermission> getPermissionStatus() async {
    return await Geolocator.checkPermission();
  }

  // Open location settings
  Future<bool> openLocationSettings() async {
    return await Geolocator.openLocationSettings();
  }

  // Open app settings for permissions
  Future<bool> openAppSettings() async {
    return await openAppSettings();
  }

  // Get formatted location string
  String get formattedLocation {
    if (_currentPosition == null) return 'Location unavailable';
    
    return '${_currentPosition!.latitude.toStringAsFixed(6)}, '
           '${_currentPosition!.longitude.toStringAsFixed(6)}';
  }

  // Get location accuracy string
  String get accuracyString {
    if (_currentPosition?.accuracy == null) return 'Unknown accuracy';
    
    final accuracy = _currentPosition!.accuracy;
    if (accuracy < 5) return 'High accuracy (${accuracy.toStringAsFixed(1)}m)';
    if (accuracy < 20) return 'Good accuracy (${accuracy.toStringAsFixed(1)}m)';
    if (accuracy < 100) return 'Fair accuracy (${accuracy.toStringAsFixed(1)}m)';
    return 'Low accuracy (${accuracy.toStringAsFixed(1)}m)';
  }

  // Get location age string
  String get locationAge {
    if (_currentPosition?.timestamp == null) return 'Never updated';
    
    final now = DateTime.now();
    final diff = now.difference(_currentPosition!.timestamp);
    
    if (diff.inSeconds < 60) return '${diff.inSeconds}s ago';
    if (diff.inMinutes < 60) return '${diff.inMinutes}m ago';
    if (diff.inHours < 24) return '${diff.inHours}h ago';
    return '${diff.inDays}d ago';
  }

  // Helper methods
  void _setError(String error) {
    _errorMessage = error;
    notifyListeners();
  }

  void _clearError() {
    _errorMessage = null;
    notifyListeners();
  }

  // Clear error manually
  void clearError() {
    _clearError();
  }

  // Check if location is recent (within 5 minutes)
  bool get isLocationRecent {
    if (_currentPosition?.timestamp == null) return false;
    
    final now = DateTime.now();
    final diff = now.difference(_currentPosition!.timestamp);
    return diff.inMinutes < 5;
  }

  // Get location status for UI
  LocationStatus get locationStatus {
    if (!_isLocationEnabled) {
      return LocationStatus(
        'Location Disabled',
        'Location services are not enabled',
        'error',
        Icons.location_disabled,
      );
    }

    if (_isTracking) {
      return LocationStatus(
        'Tracking Active',
        'Location is being tracked for job $_currentJobId',
        'success',
        Icons.my_location,
      );
    }

    if (_currentPosition != null && isLocationRecent) {
      return LocationStatus(
        'Location Ready',
        'GPS signal is good and ready for tracking',
        'success',
        Icons.location_on,
      );
    }

    return LocationStatus(
      'Location Unknown',
      'Tap to get current location',
      'warning',
      Icons.location_searching,
    );
  }
}

class LocationStatus {
  final String title;
  final String description;
  final String type;
  final IconData icon;

  LocationStatus(this.title, this.description, this.type, this.icon);
}