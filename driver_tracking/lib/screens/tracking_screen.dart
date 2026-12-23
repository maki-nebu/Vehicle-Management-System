import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import '../models/user_model.dart';
import '../services/location_service.dart';

class TrackingScreen extends StatefulWidget {
  final UserModel driver;

  const TrackingScreen({super.key, required this.driver});

  @override
  State<TrackingScreen> createState() => _TrackingScreenState();
}

class _TrackingScreenState extends State<TrackingScreen> {
  bool _isTracking = false;
  Position? _currentPosition;
  String _statusMessage = 'Not tracking';
  double _totalDistance = 0.0;
  DateTime? _trackingStartTime;
  Position? _lastPosition;
  GoogleMapController? _mapController;
  Set<Marker> _markers = {};
  Set<Polyline> _polylines = {};
  List<LatLng> _routePoints = [];

  @override
  void initState() {
    super.initState();
    _checkLocationPermission();
  }

  Future<void> _checkLocationPermission() async {
    final permission = await LocationService.checkPermission();
    if (permission == LocationPermission.denied || 
        permission == LocationPermission.deniedForever) {
      setState(() {
        _statusMessage = 'Location permission required';
      });
    }
  }

  Future<void> _getCurrentLocation() async {
    setState(() {
      _statusMessage = 'Getting current location...';
    });

    final position = await LocationService.getCurrentPosition();
    
    if (position != null) {
      setState(() {
        _currentPosition = position;
        _statusMessage = 'Location updated';
      });

      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Location updated successfully'),
          backgroundColor: Colors.green,
          behavior: SnackBarBehavior.floating,
        ),
      );
    } else {
      setState(() {
        _statusMessage = 'Failed to get location';
      });

      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Failed to get location. Check permissions.'),
          backgroundColor: Colors.red,
          behavior: SnackBarBehavior.floating,
        ),
      );
    }
  }

  Future<void> _toggleTracking() async {
    if (_isTracking) {
      // Stop tracking
      await LocationService.stopTracking();
      setState(() {
        _isTracking = false;
        _statusMessage = 'Tracking stopped';
        _trackingStartTime = null;
      });

      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Location tracking stopped'),
          backgroundColor: Colors.orange,
          behavior: SnackBarBehavior.floating,
        ),
      );
    } else {
      // Start tracking
      setState(() {
        _statusMessage = 'Starting tracking...';
      });

      final started = await LocationService.startTracking(
        driverId: widget.driver.id,
        updateInterval: const Duration(seconds: 30),
      );

      if (started) {
        setState(() {
          _isTracking = true;
          _trackingStartTime = DateTime.now();
          _statusMessage = 'Tracking active';
          _totalDistance = 0.0;
          _lastPosition = null;
          _routePoints = []; // Reset route
        });

        // Start periodic updates
        _startPeriodicLocationUpdates();

        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Location tracking started'),
            backgroundColor: Colors.green,
            behavior: SnackBarBehavior.floating,
          ),
        );
      } else {
        setState(() {
          _statusMessage = 'Failed to start tracking';
        });

        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Failed to start tracking. Check permissions.'),
            backgroundColor: Colors.red,
            behavior: SnackBarBehavior.floating,
          ),
        );
      }
    }
  }

  void _startPeriodicLocationUpdates() {
    // Update UI every 5 seconds with latest position
    Future.doWhile(() async {
      if (!_isTracking || !mounted) return false;

      await Future.delayed(const Duration(seconds: 5));

      if (LocationService.lastPosition != null) {
        final newPosition = LocationService.lastPosition!;

        // Calculate distance if we have a previous position
        if (_lastPosition != null) {
          final distance = LocationService.calculateDistance(
            startLatitude: _lastPosition!.latitude,
            startLongitude: _lastPosition!.longitude,
            endLatitude: newPosition.latitude,
            endLongitude: newPosition.longitude,
          );
          _totalDistance += distance;
        }

        setState(() {
          _currentPosition = newPosition;
          _lastPosition = newPosition;
          _updateMapLocation(); // Update map with new position
        });
      }

      return _isTracking && mounted;
    });
  }

  void _updateMapLocation() {
    if (_currentPosition == null) return;

    final currentLatLng = LatLng(
      _currentPosition!.latitude,
      _currentPosition!.longitude,
    );

    // Add to route points for polyline
    _routePoints.add(currentLatLng);

    // Update marker
    _markers = {
      Marker(
        markerId: const MarkerId('current_location'),
        position: currentLatLng,
        infoWindow: const InfoWindow(
          title: 'Current Location',
          snippet: 'Driver is here',
        ),
        icon: BitmapDescriptor.defaultMarkerWithHue(BitmapDescriptor.hueBlue),
      ),
    };

    // Update polyline (route line)
    if (_routePoints.length > 1) {
      _polylines = {
        Polyline(
          polylineId: const PolylineId('route'),
          points: _routePoints,
          color: Colors.blue,
          width: 5,
        ),
      };
    }

    // Move camera to current location
    if (mounted && _mapController != null) {
      _mapController!.animateCamera(
        CameraUpdate.newLatLng(currentLatLng),
      );
    }
  }

  String _getTrackingDuration() {
    if (_trackingStartTime == null) return '00:00:00';

    final duration = DateTime.now().difference(_trackingStartTime!);
    final hours = duration.inHours.toString().padLeft(2, '0');
    final minutes = (duration.inMinutes % 60).toString().padLeft(2, '0');
    final seconds = (duration.inSeconds % 60).toString().padLeft(2, '0');

    return '$hours:$minutes:$seconds';
  }

  @override
  void dispose() {
    if (_isTracking) {
      LocationService.stopTracking();
    }
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('GPS Tracking'),
        backgroundColor: const Color(0xFF26A69A),
        foregroundColor: Colors.white,
        elevation: 0,
      ),
      body: Container(
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topCenter,
            end: Alignment.bottomCenter,
            colors: [
              const Color(0xFF26A69A),
              Colors.teal[50]!,
            ],
          ),
        ),
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(20.0),
          child: Column(
            children: [
              // Driver Info Card
              Card(
                elevation: 4,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(16),
                ),
                child: Padding(
                  padding: const EdgeInsets.all(20.0),
                  child: Row(
                    children: [
                      Container(
                        padding: const EdgeInsets.all(12),
                        decoration: BoxDecoration(
                          color: const Color(0xFF26A69A).withOpacity(0.1),
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: const Icon(
                          Icons.person,
                          size: 32,
                          color: Color(0xFF26A69A),
                        ),
                      ),
                      const SizedBox(width: 16),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              widget.driver.name,
                              style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                            const SizedBox(height: 4),
                            Text(
                              widget.driver.email,
                              style: TextStyle(
                                fontSize: 13,
                                color: Colors.grey[600],
                              ),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
              ),
              const SizedBox(height: 20),

              // Tracking Status Card
              Card(
                elevation: 4,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(16),
                ),
                color: _isTracking ? Colors.green[50] : Colors.grey[50],
                child: Padding(
                  padding: const EdgeInsets.all(20.0),
                  child: Column(
                    children: [
                      Icon(
                        _isTracking ? Icons.radio_button_checked : Icons.radio_button_off,
                        size: 64,
                        color: _isTracking ? Colors.green : Colors.grey,
                      ),
                      const SizedBox(height: 12),
                      Text(
                        _isTracking ? 'TRACKING ACTIVE' : 'TRACKING INACTIVE',
                        style: TextStyle(
                          fontSize: 20,
                          fontWeight: FontWeight.bold,
                          color: _isTracking ? Colors.green[700] : Colors.grey[700],
                        ),
                      ),
                      const SizedBox(height: 8),
                      Text(
                        _statusMessage,
                        style: TextStyle(
                          fontSize: 14,
                          color: Colors.grey[600],
                        ),
                      ),
                      if (_isTracking) ...[
                        const SizedBox(height: 16),
                        Text(
                          _getTrackingDuration(),
                          style: TextStyle(
                            fontSize: 32,
                            fontWeight: FontWeight.bold,
                            color: Colors.green[700],
                            fontFamily: 'monospace',
                          ),
                        ),
                      ],
                    ],
                  ),
                ),
              ),
              const SizedBox(height: 20),

              // GOOGLE MAP ✅
              if (_currentPosition != null)
                Container(
                  height: 300,
                  decoration: BoxDecoration(
                    borderRadius: BorderRadius.circular(16),
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withOpacity(0.1),
                        blurRadius: 10,
                        offset: const Offset(0, 5),
                      ),
                    ],
                  ),
                  child: GoogleMap(
                    onMapCreated: (controller) {
                      _mapController = controller;
                      _updateMapLocation();
                    },
                    initialCameraPosition: CameraPosition(
                      target: LatLng(
                        _currentPosition!.latitude,
                        _currentPosition!.longitude,
                      ),
                      zoom: 15,
                    ),
                    markers: _markers,
                    polylines: _polylines,
                    myLocationEnabled: true,
                    myLocationButtonEnabled: true,
                    compassEnabled: true,
                    trafficEnabled: false,
                    mapToolbarEnabled: true,
                  ),
                ),
              const SizedBox(height: 20),

              // Current Location Card
              if (_currentPosition != null)
                Card(
                  elevation: 4,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(16),
                  ),
                  child: Padding(
                    padding: const EdgeInsets.all(20.0),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          children: [
                            Icon(Icons.location_on, color: Colors.red[700]),
                            const SizedBox(width: 8),
                            const Text(
                              'Current Location',
                              style: TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                          ],
                        ),
                        const Divider(height: 24),
                        _buildInfoRow(
                          'Latitude',
                          _currentPosition!.latitude.toStringAsFixed(6),
                        ),
                        _buildInfoRow(
                          'Longitude',
                          _currentPosition!.longitude.toStringAsFixed(6),
                        ),
                        _buildInfoRow(
                          'Speed',
                          '${(_currentPosition!.speed * 3.6).toStringAsFixed(1)} km/h',
                        ),
                        _buildInfoRow(
                          'Accuracy',
                          '${_currentPosition!.accuracy.toStringAsFixed(1)}m (${LocationService.getAccuracyStatus(_currentPosition!.accuracy)})',
                        ),
                        _buildInfoRow(
                          'Altitude',
                          '${_currentPosition!.altitude.toStringAsFixed(1)}m',
                        ),
                        if (_isTracking)
                          _buildInfoRow(
                            'Distance Traveled',
                            '${(_totalDistance / 1000).toStringAsFixed(2)} km',
                          ),
                      ],
                    ),
                  ),
                ),
              const SizedBox(height: 24),

              // Control Buttons
              Row(
                children: [
                  Expanded(
                    child: ElevatedButton.icon(
                      onPressed: _getCurrentLocation,
                      icon: const Icon(Icons.my_location),
                      label: const Text('Get Location'),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.blue[700],
                        foregroundColor: Colors.white,
                        padding: const EdgeInsets.symmetric(vertical: 16),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12),
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: ElevatedButton.icon(
                      onPressed: _toggleTracking,
                      icon: Icon(_isTracking ? Icons.stop : Icons.play_arrow),
                      label: Text(_isTracking ? 'Stop' : 'Start'),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: _isTracking ? Colors.red[700] : Colors.green[700],
                        foregroundColor: Colors.white,
                        padding: const EdgeInsets.symmetric(vertical: 16),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12),
                        ),
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 16),

              // Info Card
              Card(
                color: Colors.blue[50],
                elevation: 2,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Row(
                    children: [
                      Icon(Icons.info_outline, color: Colors.blue[700]),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Text(
                          'Location updates are sent to the server every 30 seconds when tracking is active.',
                          style: TextStyle(
                            fontSize: 12,
                            color: Colors.blue[900],
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildInfoRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 6.0),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(
            label,
            style: TextStyle(
              fontSize: 14,
              color: Colors.grey[700],
              fontWeight: FontWeight.w500,
            ),
          ),
          Text(
            value,
            style: const TextStyle(
              fontSize: 14,
              fontWeight: FontWeight.bold,
            ),
          ),
        ],
      ),
    );
  }
}
