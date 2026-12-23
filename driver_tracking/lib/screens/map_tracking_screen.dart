import 'package:flutter/material.dart';
import 'dart:async';
import 'package:geolocator/geolocator.dart';
import 'package:flutter_map/flutter_map.dart';
import 'package:latlong2/latlong.dart';
import '../models/user_model.dart';
import '../services/location_service.dart';
import '../services/api_service.dart';
import '../services/notification_service.dart';

const Color _kDarkBg = Color(0xFF0F172A);
const Color _kGreen = Color(0xFF10B981);
const Color _kGold = Color(0xFFFACC15);
const Color _kRed = Color(0xFFEF4444);

class MapTrackingScreen extends StatefulWidget {
  final UserModel driver;
  final Map<String, dynamic> trip;

  const MapTrackingScreen({
    super.key,
    required this.driver,
    required this.trip,
  });

  @override
  State<MapTrackingScreen> createState() => _MapTrackingScreenState();
}

class _MapTrackingScreenState extends State<MapTrackingScreen> with WidgetsBindingObserver {
  int _countdown = 3;
  bool _countdownComplete = false;
  Timer? _countdownTimer;
  Timer? _durationTimer;
  Timer? _locationTimer;
  Position? _currentPosition;
  String _tripDuration = '00:00:00';
  DateTime? _tripStartTime;
  bool _isTracking = false;
  
  final MapController _mapController = MapController();
  final List<LatLng> _routePoints = [];
  LatLng? _startPoint;
  
  // Trip statistics
  double _maxSpeed = 0.0;
  double _totalSpeed = 0.0;
  int _speedReadings = 0;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addObserver(this);
    NotificationService.initialize();
    _startCountdown();
  }

  @override
  void dispose() {
    WidgetsBinding.instance.removeObserver(this);
    _countdownTimer?.cancel();
    _durationTimer?.cancel();
    _locationTimer?.cancel();
    _mapController.dispose();
    if (_isTracking) {
      LocationService.stopTracking();
      NotificationService.cancelAll();
    }
    super.dispose();
  }

  @override
  void didChangeAppLifecycleState(AppLifecycleState state) {
    // Handle app lifecycle changes
    if (state == AppLifecycleState.paused && _isTracking) {
      // App went to background - show notification
      print('App went to background - tracking continues');
    } else if (state == AppLifecycleState.resumed && _isTracking) {
      // App came back to foreground
      print('App resumed - tracking active');
      NotificationService.cancelAll();
    }
  }

  void _startCountdown() {
    _countdownTimer = Timer.periodic(const Duration(seconds: 1), (timer) {
      if (mounted) {
        setState(() {
          if (_countdown > 1) {
            _countdown--;
          } else {
            _countdown = 0;
            _countdownComplete = true;
            timer.cancel();
            _startTracking();
          }
        });
      }
    });
  }

  void _startTracking() async {
    if (!mounted) return;

    try {
      print('Starting trip tracking...');

      // Start the trip via API
      try {
        await ApiService.startTrip(
          tripId: widget.trip['id'],
          initialFuel: 0,
        );
        print('Trip started via API');
      } catch (e) {
        print('Error starting trip via API: $e');
      }

      _tripStartTime = DateTime.now();
      _isTracking = true;

      // Start duration timer
      _durationTimer = Timer.periodic(const Duration(seconds: 1), (timer) {
        if (_tripStartTime != null && mounted) {
          final diff = DateTime.now().difference(_tripStartTime!);
          if (mounted) {
            setState(() {
              final hours = diff.inHours.toString().padLeft(2, '0');
              final minutes = (diff.inMinutes % 60).toString().padLeft(2, '0');
              final seconds = (diff.inSeconds % 60).toString().padLeft(2, '0');
              _tripDuration = '$hours:$minutes:$seconds';
            });
          }
        }
      });

      // Request location permission
      final permission = await LocationService.requestPermission();
      if (permission == LocationPermission.denied ||
          permission == LocationPermission.deniedForever) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text('Location permission is required for tracking'),
              backgroundColor: Colors.red,
            ),
          );
        }
        return;
      }

      // Get initial location
      _updateLocation();

      // Start GPS tracking
      await LocationService.startTracking(
        driverId: widget.driver.id,
        tripId: widget.trip['id'],
        updateInterval: const Duration(seconds: 5),
      );

      // Update location CONTINUOUSLY (as soon as available) - TRUE LIVE TRACKING
      _locationTimer = Timer.periodic(const Duration(seconds: 1), (timer) {
        _updateLocation();
        
        // Update notification in background
        if (_currentPosition != null) {
          NotificationService.showTrackingNotification(
            driverName: widget.driver.name,
            duration: _tripDuration,
            distance: _calculateDistance(),
            speed: _currentPosition!.speed * 3.6,
          );
        }
      });

      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('GPS tracking started'),
            backgroundColor: Colors.green,
            duration: Duration(seconds: 2),
          ),
        );
      }
    } catch (e) {
      print('Error starting tracking: $e');
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Error: ${e.toString()}'),
            backgroundColor: Colors.red,
          ),
        );
      }
    }
  }

  void _updateLocation() async {
    try {
      final position = await LocationService.getCurrentPosition();
      if (position != null && mounted) {
        final newLatLng = LatLng(position.latitude, position.longitude);
        
        setState(() {
          _currentPosition = position;
          _routePoints.add(newLatLng);
          
          // Update speed statistics
          final currentSpeed = position.speed * 3.6; // Convert to km/h
          if (currentSpeed > _maxSpeed) {
            _maxSpeed = currentSpeed;
          }
          _totalSpeed += currentSpeed;
          _speedReadings++;
          
          // Set start point if this is the first location
          if (_startPoint == null) {
            _startPoint = newLatLng;
          }
        });
        
        // Move map to current position with zoom
        _mapController.move(newLatLng, 18.0);  // Higher zoom level
        
        print('Location updated: ${position.latitude}, ${position.longitude}');
      }
    } catch (e) {
      print('Error getting location: $e');
    }
  }

  void _endTrip() async {
    final confirmed = await showDialog<bool>(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('End Trip'),
        content: const Text('Are you sure you want to end this trip?'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context, false),
            child: const Text('Cancel'),
          ),
          ElevatedButton(
            onPressed: () => Navigator.pop(context, true),
            style: ElevatedButton.styleFrom(backgroundColor: Colors.red),
            child: const Text('End Trip'),
          ),
        ],
      ),
    );

    if (confirmed == true) {
      try {
        // Calculate trip statistics
        final totalDistance = _calculateDistance();
        final averageSpeed = _speedReadings > 0 ? _totalSpeed / _speedReadings : 0.0;
        
        // Prepare route points for saving
        final routePoints = _routePoints.map((point) => {
          'latitude': point.latitude,
          'longitude': point.longitude,
        }).toList();
        
        // Stop tracking first
        await LocationService.stopTracking();
        _locationTimer?.cancel();
        _isTracking = false;
        
        // Cancel notification
        await NotificationService.cancelAll();

        // Save trip history with detailed information
        try {
          await ApiService.saveTripHistory(
            tripId: widget.trip['id'],
            driverId: widget.driver.id,
            driverName: widget.driver.name,
            totalDistance: totalDistance,
            duration: _tripDuration,
            routePoints: routePoints,
            averageSpeed: averageSpeed,
            maxSpeed: _maxSpeed,
          );
          print('Trip history saved successfully');
        } catch (e) {
          print('Error saving trip history: $e');
        }

        // End trip via API
        await ApiService.endTrip(tripId: widget.trip['id']);

        if (!mounted) return;

        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text('Trip ended successfully!', style: TextStyle(fontWeight: FontWeight.bold)),
                const SizedBox(height: 4),
                Text('Distance: ${totalDistance.toStringAsFixed(2)} km'),
                Text('Duration: $_tripDuration'),
                Text('Avg Speed: ${averageSpeed.toStringAsFixed(1)} km/h'),
              ],
            ),
            backgroundColor: Colors.green,
            duration: const Duration(seconds: 4),
          ),
        );

        Navigator.pop(context, true);
      } catch (e) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text('Error: ${e.toString()}'),
              backgroundColor: Colors.red,
            ),
          );
        }
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Stack(
        children: [
          // Countdown overlay
          if (!_countdownComplete)
            Container(
              color: _kDarkBg,
              child: Center(
                child: TweenAnimationBuilder<double>(
                  key: ValueKey(_countdown),
                  tween: Tween(begin: 0.0, end: 1.0),
                  duration: const Duration(milliseconds: 800),
                  curve: Curves.elasticOut,
                  builder: (context, value, child) {
                    return Transform.scale(
                      scale: value,
                      child: Container(
                        width: 200,
                        height: 200,
                        decoration: BoxDecoration(
                          shape: BoxShape.circle,
                          color: _kGreen.withOpacity(0.2),
                          border: Border.all(
                            color: _kGreen,
                            width: 4,
                          ),
                        ),
                        child: Center(
                          child: Text(
                            _countdown == 0 ? 'GO!' : '$_countdown',
                            style: const TextStyle(
                              fontSize: 80,
                              fontWeight: FontWeight.bold,
                              color: Colors.white,
                            ),
                          ),
                        ),
                      ),
                    );
                  },
                ),
              ),
            ),

          // OpenStreetMap view after countdown
          if (_countdownComplete)
            FlutterMap(
              mapController: _mapController,
              options: MapOptions(
                initialCenter: _currentPosition != null
                    ? LatLng(_currentPosition!.latitude, _currentPosition!.longitude)
                    : const LatLng(0, 0),
                initialZoom: 18.0,  // Zoomed in more (was 16)
                minZoom: 5,
                maxZoom: 19,
              ),
              children: [
                // OpenStreetMap Tile Layer
                TileLayer(
                  urlTemplate: 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
                  userAgentPackageName: 'com.example.driver_tracking',
                  maxZoom: 19,
                ),
                
                // Route polyline
                if (_routePoints.length > 1)
                  PolylineLayer(
                    polylines: [
                      Polyline(
                        points: _routePoints,
                        strokeWidth: 4,
                        color: _kGreen,
                        borderStrokeWidth: 8,
                        borderColor: _kGreen.withOpacity(0.3),
                      ),
                    ],
                  ),
                
                // Accuracy circle
                if (_currentPosition != null)
                  CircleLayer(
                    circles: [
                      CircleMarker(
                        point: LatLng(_currentPosition!.latitude, _currentPosition!.longitude),
                        radius: _currentPosition!.accuracy,
                        color: _kGreen.withOpacity(0.1),
                        borderColor: _kGreen.withOpacity(0.3),
                        borderStrokeWidth: 2,
                        useRadiusInMeter: true,
                      ),
                    ],
                  ),
                
                // Markers
                MarkerLayer(
                  markers: [
                    // Start marker
                    if (_startPoint != null)
                      Marker(
                        point: _startPoint!,
                        width: 80,
                        height: 80,
                        child: Column(
                          children: [
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                              decoration: BoxDecoration(
                                color: _kRed,
                                borderRadius: BorderRadius.circular(12),
                                boxShadow: [
                                  BoxShadow(
                                    color: Colors.black.withOpacity(0.3),
                                    blurRadius: 4,
                                    offset: const Offset(0, 2),
                                  ),
                                ],
                              ),
                              child: const Text(
                                'Start',
                                style: TextStyle(
                                  color: Colors.white,
                                  fontSize: 11,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                            ),
                            const SizedBox(height: 4),
                            Container(
                              width: 40,
                              height: 40,
                              decoration: BoxDecoration(
                                color: _kRed,
                                shape: BoxShape.circle,
                                border: Border.all(color: Colors.white, width: 3),
                                boxShadow: [
                                  BoxShadow(
                                    color: Colors.black.withOpacity(0.3),
                                    blurRadius: 6,
                                    offset: const Offset(0, 3),
                                  ),
                                ],
                              ),
                              child: const Icon(
                                Icons.location_on,
                                color: Colors.white,
                                size: 24,
                              ),
                            ),
                          ],
                        ),
                      ),
                    
                    // Current location marker
                    if (_currentPosition != null)
                      Marker(
                        point: LatLng(_currentPosition!.latitude, _currentPosition!.longitude),
                        width: 100,
                        height: 100,
                        child: Column(
                          children: [
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                              decoration: BoxDecoration(
                                color: _kGreen,
                                borderRadius: BorderRadius.circular(12),
                                boxShadow: [
                                  BoxShadow(
                                    color: Colors.black.withOpacity(0.3),
                                    blurRadius: 4,
                                    offset: const Offset(0, 2),
                                  ),
                                ],
                              ),
                              child: Text(
                                '${(_currentPosition!.speed * 3.6).toStringAsFixed(0)} km/h',
                                style: const TextStyle(
                                  color: Colors.white,
                                  fontSize: 11,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                            ),
                            const SizedBox(height: 4),
                            Container(
                              width: 50,
                              height: 50,
                              decoration: BoxDecoration(
                                color: _kGreen,
                                shape: BoxShape.circle,
                                border: Border.all(color: Colors.white, width: 4),
                                boxShadow: [
                                  BoxShadow(
                                    color: _kGreen.withOpacity(0.5),
                                    blurRadius: 12,
                                    spreadRadius: 2,
                                  ),
                                ],
                              ),
                              child: const Icon(
                                Icons.navigation,
                                color: Colors.white,
                                size: 28,
                              ),
                            ),
                          ],
                        ),
                      ),
                  ],
                ),
              ],
            ),

          // Top info bar overlay
          if (_countdownComplete)
            SafeArea(
              child: Column(
                children: [
                  Container(
                    margin: const EdgeInsets.all(16),
                    padding: const EdgeInsets.all(16),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(16),
                      boxShadow: [
                        BoxShadow(
                          color: Colors.black.withOpacity(0.15),
                          blurRadius: 12,
                          offset: const Offset(0, 4),
                        ),
                      ],
                    ),
                    child: Row(
                      children: [
                        Container(
                          padding: const EdgeInsets.all(8),
                          decoration: BoxDecoration(
                            color: _kGreen.withOpacity(0.1),
                            borderRadius: BorderRadius.circular(8),
                          ),
                          child: const Icon(Icons.local_shipping, color: _kGreen, size: 24),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                widget.trip['requester_name'] ?? 'N/A',
                                style: const TextStyle(
                                  color: _kDarkBg,
                                  fontSize: 16,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                              Text(
                                widget.trip['vehicle_name'] ?? 'Vehicle',
                                style: TextStyle(
                                  color: _kDarkBg.withOpacity(0.6),
                                  fontSize: 12,
                                ),
                              ),
                            ],
                          ),
                        ),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                          decoration: BoxDecoration(
                            color: _kGold,
                            borderRadius: BorderRadius.circular(8),
                          ),
                          child: Text(
                            _tripDuration,
                            style: const TextStyle(
                              color: _kDarkBg,
                              fontSize: 16,
                              fontWeight: FontWeight.bold,
                              fontFamily: 'monospace',
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                  const Spacer(),
                  
                  // Bottom controls
                  Container(
                    margin: const EdgeInsets.all(16),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(16),
                      boxShadow: [
                        BoxShadow(
                          color: Colors.black.withOpacity(0.15),
                          blurRadius: 12,
                          offset: const Offset(0, -4),
                        ),
                      ],
                    ),
                    child: Column(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        // Stats row
                        if (_currentPosition != null)
                          Padding(
                            padding: const EdgeInsets.all(16),
                            child: Row(
                              mainAxisAlignment: MainAxisAlignment.spaceAround,
                              children: [
                                _buildStatItem(
                                  Icons.speed,
                                  '${(_currentPosition!.speed * 3.6).toStringAsFixed(1)} km/h',
                                  'Speed',
                                ),
                                Container(
                                  width: 1,
                                  height: 40,
                                  color: Colors.grey[300],
                                ),
                                _buildStatItem(
                                  Icons.my_location,
                                  '${_currentPosition!.accuracy.toStringAsFixed(0)} m',
                                  'Accuracy',
                                ),
                                Container(
                                  width: 1,
                                  height: 40,
                                  color: Colors.grey[300],
                                ),
                                _buildStatItem(
                                  Icons.route,
                                  '${(_calculateDistance()).toStringAsFixed(1)} km',
                                  'Distance',
                                ),
                              ],
                            ),
                          ),
                        
                        // End trip button
                        Padding(
                          padding: const EdgeInsets.fromLTRB(16, 0, 16, 16),
                          child: SizedBox(
                            width: double.infinity,
                            height: 56,
                            child: ElevatedButton(
                              onPressed: _endTrip,
                              style: ElevatedButton.styleFrom(
                                backgroundColor: _kRed,
                                foregroundColor: Colors.white,
                                shape: RoundedRectangleBorder(
                                  borderRadius: BorderRadius.circular(14),
                                ),
                                elevation: 4,
                              ),
                              child: const Row(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  Icon(Icons.stop_circle, size: 24),
                                  SizedBox(width: 10),
                                  Text(
                                    'END TRIP',
                                    style: TextStyle(
                                      fontSize: 18,
                                      fontWeight: FontWeight.bold,
                                      letterSpacing: 0.5,
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),
        ],
      ),
    );
  }

  double _calculateDistance() {
    if (_routePoints.length < 2) return 0.0;
    
    double totalDistance = 0.0;
    for (int i = 0; i < _routePoints.length - 1; i++) {
      totalDistance += const Distance().as(
        LengthUnit.Kilometer,
        _routePoints[i],
        _routePoints[i + 1],
      );
    }
    return totalDistance;
  }

  Widget _buildStatItem(IconData icon, String value, String label) {
    return Column(
      mainAxisSize: MainAxisSize.min,
      children: [
        Icon(icon, color: _kGreen, size: 20),
        const SizedBox(height: 4),
        Text(
          value,
          style: const TextStyle(
            color: _kDarkBg,
            fontSize: 16,
            fontWeight: FontWeight.bold,
            fontFamily: 'monospace',
          ),
        ),
        Text(
          label,
          style: TextStyle(
            color: _kDarkBg.withOpacity(0.6),
            fontSize: 11,
          ),
        ),
      ],
    );
  }
}
