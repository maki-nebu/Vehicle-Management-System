import 'package:flutter/material.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import 'dart:async';
import '../models/user_model.dart';
import '../services/location_service.dart';
import '../services/api_service.dart';

const Color _kDarkBg = Color(0xFF0F172A);
const Color _kGreen = Color(0xFF10B981);
const Color _kGold = Color(0xFFFACC15);

class LiveTrackingScreen extends StatefulWidget {
  final UserModel driver;
  final Map<String, dynamic> trip;

  const LiveTrackingScreen({
    super.key,
    required this.driver,
    required this.trip,
  });

  @override
  State<LiveTrackingScreen> createState() => _LiveTrackingScreenState();
}

class _LiveTrackingScreenState extends State<LiveTrackingScreen> {
  GoogleMapController? _mapController;
  int _countdown = 3;
  bool _countdownComplete = false;
  Timer? _countdownTimer;
  Timer? _durationTimer;
  LatLng _currentPosition = const LatLng(9.0320, 38.7469); // Default: Addis Ababa
  Set<Marker> _markers = {};
  String _tripDuration = '00:00:00';
  DateTime? _tripStartTime;

  @override
  void initState() {
    super.initState();
    _startCountdown();
  }

  @override
  void dispose() {
    _countdownTimer?.cancel();
    _durationTimer?.cancel();
    _mapController?.dispose();
    super.dispose();
  }

  void _startCountdown() {
    _countdownTimer = Timer.periodic(const Duration(seconds: 1), (timer) {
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
        // Continue anyway - we can still track location
      }

      _tripStartTime = DateTime.now();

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

      // Get current location
      try {
        print('Getting current location...');
        final position = await LocationService.getCurrentLocation();
        print('Location received: ${position.latitude}, ${position.longitude}');
        
        if (mounted) {
          setState(() {
            _currentPosition = LatLng(position.latitude, position.longitude);
            _markers = {
              Marker(
                markerId: const MarkerId('current_location'),
                position: _currentPosition,
                icon: BitmapDescriptor.defaultMarkerWithHue(BitmapDescriptor.hueGreen),
                infoWindow: InfoWindow(
                  title: widget.driver.name,
                  snippet: 'Current Location',
                ),
              ),
            };
          });

          // Move camera to current location
          _mapController?.animateCamera(
            CameraUpdate.newLatLngZoom(_currentPosition, 15),
          );
        }
      } catch (e) {
        print('Error getting initial location: $e');
        // Continue with default location if GPS fails
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text('Using default location. GPS: ${e.toString()}'),
              backgroundColor: Colors.orange,
              duration: const Duration(seconds: 3),
            ),
          );
        }
      }

      // Start GPS tracking
      try {
        print('Starting GPS tracking...');
        await LocationService.startTracking(
          driverId: widget.driver.id,
          tripId: widget.trip['id'],
          updateInterval: const Duration(seconds: 5),
        );
        print('GPS tracking started');

        // Listen to location updates
        LocationService.positionStream?.listen((position) {
          print('Position update: ${position.latitude}, ${position.longitude}');
          if (mounted) {
            setState(() {
              _currentPosition = LatLng(position.latitude, position.longitude);
              _markers = {
                Marker(
                  markerId: const MarkerId('current_location'),
                  position: _currentPosition,
                  icon: BitmapDescriptor.defaultMarkerWithHue(BitmapDescriptor.hueGreen),
                  infoWindow: InfoWindow(
                    title: widget.driver.name,
                    snippet: 'Moving...',
                  ),
                ),
              };
            });

            // Animate camera to follow car
            _mapController?.animateCamera(
              CameraUpdate.newLatLng(_currentPosition),
            );
          }
        });
      } catch (e) {
        print('Error starting GPS tracking: $e');
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text('GPS tracking error: ${e.toString()}'),
              backgroundColor: Colors.red,
              duration: const Duration(seconds: 5),
            ),
          );
        }
      }
    } catch (e) {
      print('Fatal error in _startTracking: $e');
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Error: ${e.toString()}'),
            backgroundColor: Colors.red,
            duration: const Duration(seconds: 5),
          ),
        );
      }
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
        await ApiService.endTrip(tripId: widget.trip['id']);
        await LocationService.stopTracking();

        if (!mounted) return;

        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Trip ended successfully!'),
            backgroundColor: Colors.green,
          ),
        );

        // Go back to assigned work screen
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
          // Map view - always show
          GoogleMap(
            initialCameraPosition: CameraPosition(
              target: _currentPosition,
              zoom: 15,
            ),
            markers: _markers,
            myLocationEnabled: true,
            myLocationButtonEnabled: true,
            mapType: MapType.normal,
            onMapCreated: (controller) {
              _mapController = controller;
            },
          ),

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

          // Top info bar
          if (_countdownComplete)
            SafeArea(
              child: Container(
                margin: const EdgeInsets.all(16),
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: _kDarkBg,
                  borderRadius: BorderRadius.circular(16),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.black.withOpacity(0.3),
                      blurRadius: 10,
                      offset: const Offset(0, 2),
                    ),
                  ],
                ),
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Row(
                      children: [
                        const Icon(Icons.local_shipping, color: _kGreen, size: 24),
                        const SizedBox(width: 12),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                widget.trip['requester_name'] ?? 'N/A',
                                style: const TextStyle(
                                  color: Colors.white,
                                  fontSize: 16,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                              Text(
                                widget.trip['vehicle_name'] ?? 'Vehicle',
                                style: TextStyle(
                                  color: Colors.white.withOpacity(0.7),
                                  fontSize: 12,
                                ),
                              ),
                            ],
                          ),
                        ),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                          decoration: BoxDecoration(
                            color: _kGold.withOpacity(0.2),
                            borderRadius: BorderRadius.circular(8),
                            border: Border.all(color: _kGold),
                          ),
                          child: Text(
                            _tripDuration,
                            style: const TextStyle(
                              color: _kGold,
                              fontSize: 16,
                              fontWeight: FontWeight.bold,
                              fontFamily: 'monospace',
                            ),
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ),

          // End trip button
          if (_countdownComplete)
            Positioned(
              bottom: 30,
              left: 20,
              right: 20,
              child: SafeArea(
                child: ElevatedButton(
                  onPressed: _endTrip,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.red,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(vertical: 16),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(14),
                    ),
                    elevation: 8,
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
    );
  }
}
