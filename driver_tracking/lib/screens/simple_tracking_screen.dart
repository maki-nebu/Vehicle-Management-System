import 'package:flutter/material.dart';
import 'dart:async';
import 'package:geolocator/geolocator.dart';
import '../models/user_model.dart';
import '../services/location_service.dart';
import '../services/api_service.dart';

const Color _kDarkBg = Color(0xFF0F172A);
const Color _kGreen = Color(0xFF10B981);
const Color _kGold = Color(0xFFFACC15);

class SimpleTrackingScreen extends StatefulWidget {
  final UserModel driver;
  final Map<String, dynamic> trip;

  const SimpleTrackingScreen({
    super.key,
    required this.driver,
    required this.trip,
  });

  @override
  State<SimpleTrackingScreen> createState() => _SimpleTrackingScreenState();
}

class _SimpleTrackingScreenState extends State<SimpleTrackingScreen> {
  int _countdown = 3;
  bool _countdownComplete = false;
  Timer? _countdownTimer;
  Timer? _durationTimer;
  Timer? _locationTimer;
  Position? _currentPosition;
  String _tripDuration = '00:00:00';
  DateTime? _tripStartTime;
  bool _isTracking = false;

  @override
  void initState() {
    super.initState();
    _startCountdown();
  }

  @override
  void dispose() {
    _countdownTimer?.cancel();
    _durationTimer?.cancel();
    _locationTimer?.cancel();
    LocationService.stopTracking();
    super.dispose();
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

      // Update location every 5 seconds
      _locationTimer = Timer.periodic(const Duration(seconds: 5), (timer) {
        _updateLocation();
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
        setState(() {
          _currentPosition = position;
        });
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
        await ApiService.endTrip(tripId: widget.trip['id']);
        await LocationService.stopTracking();
        _locationTimer?.cancel();
        _isTracking = false;

        if (!mounted) return;

        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Trip ended successfully!'),
            backgroundColor: Colors.green,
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
      backgroundColor: _kDarkBg,
      body: Stack(
        children: [
          // Background gradient
          Container(
            decoration: BoxDecoration(
              gradient: LinearGradient(
                begin: Alignment.topCenter,
                end: Alignment.bottomCenter,
                colors: [
                  _kDarkBg,
                  const Color(0xFF1E293B),
                ],
              ),
            ),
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

          // Main content after countdown
          if (_countdownComplete)
            SafeArea(
              child: Column(
                children: [
                  // Top info bar
                  Container(
                    margin: const EdgeInsets.all(16),
                    padding: const EdgeInsets.all(16),
                    decoration: BoxDecoration(
                      color: Colors.white.withOpacity(0.1),
                      borderRadius: BorderRadius.circular(16),
                      border: Border.all(
                        color: Colors.white.withOpacity(0.2),
                      ),
                    ),
                    child: Column(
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

                  // Location display
                  Expanded(
                    child: Center(
                      child: Container(
                        margin: const EdgeInsets.all(20),
                        padding: const EdgeInsets.all(24),
                        decoration: BoxDecoration(
                          color: Colors.white.withOpacity(0.05),
                          borderRadius: BorderRadius.circular(20),
                          border: Border.all(
                            color: _kGreen.withOpacity(0.3),
                            width: 2,
                          ),
                        ),
                        child: Column(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            // GPS Icon with animation
                            TweenAnimationBuilder<double>(
                              tween: Tween(begin: 0.8, end: 1.0),
                              duration: const Duration(milliseconds: 1000),
                              curve: Curves.easeInOut,
                              builder: (context, value, child) {
                                return Transform.scale(
                                  scale: value,
                                  child: Container(
                                    width: 100,
                                    height: 100,
                                    decoration: BoxDecoration(
                                      shape: BoxShape.circle,
                                      color: _kGreen.withOpacity(0.2),
                                      border: Border.all(color: _kGreen, width: 3),
                                    ),
                                    child: Icon(
                                      _currentPosition != null
                                          ? Icons.gps_fixed
                                          : Icons.gps_not_fixed,
                                      size: 50,
                                      color: _kGreen,
                                    ),
                                  ),
                                );
                              },
                            ),

                            const SizedBox(height: 24),

                            Text(
                              _currentPosition != null ? 'GPS Active' : 'Getting GPS...',
                              style: const TextStyle(
                                color: Colors.white,
                                fontSize: 20,
                                fontWeight: FontWeight.bold,
                              ),
                            ),

                            const SizedBox(height: 16),

                            if (_currentPosition != null) ...[
                              _buildLocationItem(
                                'Latitude',
                                _currentPosition!.latitude.toStringAsFixed(6),
                                Icons.arrow_upward,
                              ),
                              const SizedBox(height: 12),
                              _buildLocationItem(
                                'Longitude',
                                _currentPosition!.longitude.toStringAsFixed(6),
                                Icons.arrow_forward,
                              ),
                              const SizedBox(height: 12),
                              _buildLocationItem(
                                'Speed',
                                '${(_currentPosition!.speed * 3.6).toStringAsFixed(1)} km/h',
                                Icons.speed,
                              ),
                              const SizedBox(height: 12),
                              _buildLocationItem(
                                'Accuracy',
                                '${_currentPosition!.accuracy.toStringAsFixed(1)} m',
                                Icons.my_location,
                              ),
                            ] else
                              const Padding(
                                padding: EdgeInsets.all(20),
                                child: CircularProgressIndicator(color: _kGreen),
                              ),
                          ],
                        ),
                      ),
                    ),
                  ),

                  // End trip button
                  Padding(
                    padding: const EdgeInsets.all(20),
                    child: SizedBox(
                      width: double.infinity,
                      height: 56,
                      child: ElevatedButton(
                        onPressed: _endTrip,
                        style: ElevatedButton.styleFrom(
                          backgroundColor: Colors.red,
                          foregroundColor: Colors.white,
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
            ),
        ],
      ),
    );
  }

  Widget _buildLocationItem(String label, String value, IconData icon) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
      decoration: BoxDecoration(
        color: Colors.white.withOpacity(0.05),
        borderRadius: BorderRadius.circular(10),
      ),
      child: Row(
        children: [
          Icon(icon, color: _kGreen, size: 20),
          const SizedBox(width: 12),
          Text(
            '$label: ',
            style: TextStyle(
              color: Colors.white.withOpacity(0.7),
              fontSize: 14,
            ),
          ),
          Expanded(
            child: Text(
              value,
              style: const TextStyle(
                color: Colors.white,
                fontSize: 16,
                fontWeight: FontWeight.bold,
                fontFamily: 'monospace',
              ),
              textAlign: TextAlign.right,
            ),
          ),
        ],
      ),
    );
  }
}
