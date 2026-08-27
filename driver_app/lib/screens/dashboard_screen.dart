import 'dart:async';
import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';
import '../services/api_service.dart';
import 'login_screen.dart';

class DashboardScreen extends StatefulWidget {
  const DashboardScreen({super.key});

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  int _selectedIndex = 0;
  Map<String, dynamic>? _dashboardData;
  List<dynamic> _fuelRequests = [];
  List<dynamic> _trips = [];
  List<dynamic> _complaints = [];
  Map<String, dynamic>? _profileData;
  bool _isLoading = true;
  Timer? _locationTimer;
  Map<String, dynamic>? _activeJob;

  // Fuel Form Controllers
  final _fuelFormKey = GlobalKey<FormState>();
  int? _selectedCarId;
  final _litersController = TextEditingController(text: '20');
  final _priceController = TextEditingController(text: '50');
  final _fuelLevelController = TextEditingController(text: '30');
  final _reasonController = TextEditingController();
  bool _isSubmittingFuel = false;

  // Complaint Controllers
  final _complaintTitleController = TextEditingController();
  final _complaintDescController = TextEditingController();
  bool _isSubmittingComplaint = false;

  // Profile Controllers
  final _profileNameController = TextEditingController();
  final _profilePhoneController = TextEditingController();
  final _profilePassController = TextEditingController();
  bool _isSavingProfile = false;

  @override
  void initState() {
    super.initState();
    _fetchDashboard();
  }

  @override
  void dispose() {
    _locationTimer?.cancel();
    _litersController.dispose();
    _priceController.dispose();
    _fuelLevelController.dispose();
    _reasonController.dispose();
    _complaintTitleController.dispose();
    _complaintDescController.dispose();
    _profileNameController.dispose();
    _profilePhoneController.dispose();
    _profilePassController.dispose();
    super.dispose();
  }

  Future<void> _fetchDashboard() async {
    try {
      final data = await apiService.getDashboard();
      final fuelData = await apiService.getFuelRequests();
      final tripData = await apiService.getTrips();

      try {
        final complaintData = await apiService.getComplaints();
        _complaints = complaintData['complaints'] ?? [];
      } catch (_) {}

      try {
        final profile = await apiService.getProfile();
        _profileData = profile['driver'];
        if (_profileData != null) {
          _profileNameController.text = _profileData!['name'] ?? '';
          _profilePhoneController.text = _profileData!['phone'] ?? '';
        }
      } catch (_) {}

      if (!mounted) return;
      setState(() {
        _dashboardData = data;
        _fuelRequests = fuelData['fuel_requests'] ?? [];
        _trips = tripData['trips'] ?? [];
        _isLoading = false;
        
        final cars = data['cars'] as List? ?? [];
        if (cars.isNotEmpty && _selectedCarId == null) {
          _selectedCarId = cars.first['id'];
        }

        _activeJob = null;
        if (data['pending_jobs'] != null) {
          for (var job in data['pending_jobs']) {
            if (job['trip_status'] == 'started') {
              _activeJob = job;
              _startTracking(job['unique_job_id'] ?? job['id'].toString());
              break;
            }
          }
        }
      });
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Failed to sync: $e')),
        );
      }
    }
  }

  Future<void> _handleStart(String jobId) async {
    try {
      LocationPermission permission = await Geolocator.checkPermission();
      if (permission == LocationPermission.denied) {
        permission = await Geolocator.requestPermission();
      }
    } catch (_) {}

    try {
      await apiService.startJob(jobId);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(backgroundColor: Colors.green, content: Text('Mission Started! GPS Tracking Enabled.')),
        );
      }
      _fetchDashboard();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  Future<void> _handleStop(String jobId) async {
    try {
      await apiService.stopJob(jobId);
      _locationTimer?.cancel();
      setState(() => _activeJob = null);
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(backgroundColor: Colors.blue, content: Text('Trip Completed!')));
      _fetchDashboard();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  void _startTracking(String jobId) {
    _locationTimer?.cancel();
    _locationTimer = Timer.periodic(const Duration(seconds: 10), (timer) async {
      try {
        Position position = await Geolocator.getCurrentPosition(desiredAccuracy: LocationAccuracy.high);
        await apiService.updateLocation(jobId, position.latitude, position.longitude);
      } catch (e) {
        debugPrint('Location error: $e');
      }
    });
  }

  Future<void> _submitFuelRequest() async {
    if (!_fuelFormKey.currentState!.validate() || _selectedCarId == null) return;
    setState(() => _isSubmittingFuel = true);

    try {
      await apiService.createFuelRequest(
        carId: _selectedCarId!,
        liters: double.parse(_litersController.text),
        pricePerLiter: double.parse(_priceController.text),
        fuelLevel: double.parse(_fuelLevelController.text),
        reason: _reasonController.text.trim(),
      );

      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(backgroundColor: Colors.green, content: Text('Fuel request submitted successfully!')),
        );
        _reasonController.clear();
        setState(() => _selectedIndex = 3);
      }
      _fetchDashboard();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error submitting: $e')));
    } finally {
      if (mounted) setState(() => _isSubmittingFuel = false);
    }
  }

  Future<void> _submitComplaint() async {
    if (_complaintTitleController.text.trim().isEmpty || _complaintDescController.text.trim().isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please fill title and description')));
      return;
    }

    setState(() => _isSubmittingComplaint = true);

    try {
      await apiService.createComplaint(_complaintTitleController.text.trim(), _complaintDescController.text.trim());
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(backgroundColor: Colors.green, content: Text('Complaint submitted successfully!')));
        _complaintTitleController.clear();
        _complaintDescController.clear();
        Navigator.pop(context);
      }
      _fetchDashboard();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    } finally {
      if (mounted) setState(() => _isSubmittingComplaint = false);
    }
  }

  Future<void> _saveProfile() async {
    if (_profileNameController.text.trim().isEmpty) return;
    setState(() => _isSavingProfile = true);

    try {
      await apiService.updateProfile(
        name: _profileNameController.text.trim(),
        phone: _profilePhoneController.text.trim(),
        password: _profilePassController.text.trim(),
      );
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(backgroundColor: Colors.green, content: Text('Profile updated successfully!')));
        _profilePassController.clear();
      }
      _fetchDashboard();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error updating profile: $e')));
    } finally {
      if (mounted) setState(() => _isSavingProfile = false);
    }
  }

  Future<void> _logout() async {
    await apiService.logout();
    if (!mounted) return;
    Navigator.pushReplacement(
      context,
      MaterialPageRoute(builder: (context) => const LoginScreen()),
    );
  }

  @override
  Widget build(BuildContext context) {
    final navItems = [
      {'title': 'Dashboard', 'icon': Icons.home},
      {'title': 'Assigned Work', 'icon': Icons.assignment},
      {'title': 'Request Fuel', 'icon': Icons.local_gas_station},
      {'title': 'My Fuel Requests', 'icon': Icons.history_edu, 'badge': _fuelRequests.length},
      {'title': 'Trip History', 'icon': Icons.directions_car},
      {'title': 'Complaints', 'icon': Icons.report_problem, 'badge': _complaints.length},
      {'title': 'Reports', 'icon': Icons.insert_chart},
      {'title': 'Profile', 'icon': Icons.person},
    ];

    return Scaffold(
      backgroundColor: const Color(0xFF020617),
      drawer: Drawer(
        child: Container(
          color: const Color(0xFF0B0F17),
          child: Column(
            children: [
              DrawerHeader(
                decoration: const BoxDecoration(
                  color: Color(0xFF0B0F17),
                  border: Border(bottom: BorderSide(color: Color(0xFF1E293B))),
                ),
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        Container(
                          padding: const EdgeInsets.all(10),
                          decoration: BoxDecoration(
                            color: const Color(0xFF0F172A),
                            shape: BoxShape.circle,
                            border: Border.all(color: const Color(0xFFFACC15), width: 1.5),
                            boxShadow: [
                              BoxShadow(
                                color: const Color(0xFFFACC15).withOpacity(0.3),
                                blurRadius: 10,
                                spreadRadius: 1,
                              )
                            ],
                          ),
                          child: const Icon(Icons.electric_car, color: Color(0xFFFACC15), size: 22),
                        ),
                        const SizedBox(width: 12),
                        const Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              Text(
                                'INNOVATION TECH',
                                style: TextStyle(
                                  color: Color(0xFF10B981),
                                  fontWeight: FontWeight.w900,
                                  fontSize: 12,
                                  letterSpacing: 1.5,
                                ),
                              ),
                              Text(
                                'Smart Fleet Driver',
                                style: TextStyle(
                                  color: Colors.white,
                                  fontWeight: FontWeight.bold,
                                  fontSize: 16,
                                ),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 16),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                      decoration: BoxDecoration(
                        color: const Color(0xFF1E293B).withOpacity(0.6),
                        borderRadius: BorderRadius.circular(10),
                        border: Border.all(color: Colors.white10),
                      ),
                      child: Row(
                        children: [
                          Container(
                            width: 8,
                            height: 8,
                            decoration: const BoxDecoration(
                              color: Color(0xFF10B981),
                              shape: BoxShape.circle,
                              boxShadow: [BoxShadow(color: Color(0xFF10B981), blurRadius: 6)],
                            ),
                          ),
                          const SizedBox(width: 10),
                          Text(
                            _profileData?['name'] != null ? '${_profileData!['name']} (Online)' : 'Driver Terminal Connected',
                            style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 11, fontWeight: FontWeight.w600),
                            overflow: TextOverflow.ellipsis,
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
              Expanded(
                child: ListView.builder(
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                  itemCount: navItems.length,
                  itemBuilder: (context, index) {
                    final item = navItems[index];
                    final isSelected = _selectedIndex == index;

                    return Container(
                      margin: const EdgeInsets.only(bottom: 6),
                      decoration: BoxDecoration(
                        gradient: isSelected
                            ? const LinearGradient(
                                colors: [Color(0xFF10B981), Color(0xFF059669)],
                                begin: Alignment.centerLeft,
                                end: Alignment.centerRight,
                              )
                            : null,
                        color: isSelected ? null : Colors.transparent,
                        borderRadius: BorderRadius.circular(12),
                        boxShadow: isSelected
                            ? [
                                BoxShadow(
                                  color: const Color(0xFF10B981).withOpacity(0.3),
                                  blurRadius: 8,
                                  offset: const Offset(0, 2),
                                )
                              ]
                            : null,
                      ),
                      child: ListTile(
                        dense: true,
                        leading: Icon(
                          item['icon'] as IconData,
                          color: isSelected ? Colors.white : const Color(0xFF64748B),
                        ),
                        title: Text(
                          item['title'] as String,
                          style: TextStyle(
                            color: isSelected ? Colors.white : const Color(0xFFCBD5E1),
                            fontWeight: isSelected ? FontWeight.bold : FontWeight.w500,
                            fontSize: 14,
                          ),
                        ),
                        trailing: item['badge'] != null && (item['badge'] as int) > 0
                            ? Container(
                                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                                decoration: BoxDecoration(
                                  color: const Color(0xFFEF4444),
                                  borderRadius: BorderRadius.circular(10),
                                ),
                                child: Text(
                                  '${item['badge']}',
                                  style: const TextStyle(color: Colors.white, fontSize: 10, fontWeight: FontWeight.bold),
                                ),
                              )
                            : null,
                        onTap: () {
                          setState(() => _selectedIndex = index);
                          Navigator.pop(context);
                        },
                      ),
                    );
                  },
                ),
              ),
              Padding(
                padding: const EdgeInsets.all(16.0),
                child: Container(
                  decoration: BoxDecoration(
                    color: const Color(0xFF1E1B4B).withOpacity(0.4),
                    borderRadius: BorderRadius.circular(12),
                    border: Border.all(color: const Color(0xFFEF4444).withOpacity(0.5)),
                  ),
                  child: OutlinedButton.icon(
                    style: OutlinedButton.styleFrom(
                      foregroundColor: const Color(0xFFFCA5A5),
                      side: BorderSide.none,
                      minimumSize: const Size(double.infinity, 48),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                    ),
                    icon: const Icon(Icons.power_settings_new, color: Color(0xFFEF4444)),
                    label: const Text('DISCONNECT TERMINAL', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 12, letterSpacing: 0.5)),
                    onPressed: _logout,
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
      appBar: AppBar(
        elevation: 0,
        title: Text(
          navItems[_selectedIndex]['title'] as String,
          style: const TextStyle(fontWeight: FontWeight.bold, color: Colors.white, letterSpacing: 0.5),
        ),
        backgroundColor: const Color(0xFF0F172A),
        iconTheme: const IconThemeData(color: Colors.white),
        actions: [
          Container(
            margin: const EdgeInsets.only(right: 12),
            child: IconButton(
              icon: const Icon(Icons.refresh, color: Color(0xFF10B981)),
              onPressed: _fetchDashboard,
              tooltip: 'Sync Data',
            ),
          ),
        ],
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator(color: Color(0xFF10B981)))
          : _buildCurrentView(),
    );
  }

  Widget _buildCurrentView() {
    switch (_selectedIndex) {
      case 0:
        return _buildDashboardView();
      case 1:
        return _buildAssignedWorkView();
      case 2:
        return _buildRequestFuelView();
      case 3:
        return _buildMyFuelRequestsView();
      case 4:
        return _buildTripHistoryView();
      case 5:
        return _buildComplaintsView();
      case 6:
        return _buildReportsView();
      case 7:
        return _buildProfileView();
      default:
        return _buildDashboardView();
    }
  }

  // --- 1. DASHBOARD VIEW (Matching Website) ---
  Widget _buildDashboardView() {
    final jobs = _dashboardData?['pending_jobs'] as List? ?? [];
    final assignedCount = _dashboardData?['assigned_trips'] ?? jobs.length;
    final completedCount = _dashboardData?['completed_trips'] ?? 0;
    final fuelCount = _dashboardData?['pending_fuel'] ?? _fuelRequests.length;
    final safetyScore = _dashboardData?['safety_score'] ?? 92;

    return SingleChildScrollView(
      padding: const EdgeInsets.all(16),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Smart Fleet Assistant Banner (Matching Screenshot)
          Container(
            width: double.infinity,
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              gradient: const LinearGradient(
                colors: [Color(0xFF1E293B), Color(0xFF334155)],
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
              ),
              borderRadius: BorderRadius.circular(16),
              boxShadow: [
                BoxShadow(color: Colors.black.withOpacity(0.1), blurRadius: 10),
              ],
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: const [
                    Text(
                      'Smart Fleet Assistant 🤖',
                      style: TextStyle(color: Colors.white, fontSize: 22, fontWeight: FontWeight.w800),
                    ),
                  ],
                ),
                const SizedBox(height: 10),
                const Text(
                  '"Your current efficiency is 12% better than last week! Keep maintaining smooth acceleration to improve your Safety Score."',
                  style: TextStyle(color: Color(0xFF94A3B8), fontSize: 13, height: 1.4),
                ),
                const SizedBox(height: 14),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                  decoration: BoxDecoration(
                    color: const Color(0xFFEF4444).withOpacity(0.2),
                    border: Border.all(color: const Color(0xFFEF4444)),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: const Text(
                    'SMART TIP: Ensure tire pressure is optimal for better fuel economy.',
                    style: TextStyle(color: Color(0xFFFCA5A5), fontSize: 11, fontWeight: FontWeight.bold),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 16),

          // AI Safety Score Card
          Container(
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: const Color(0xFF0F172A),
              borderRadius: BorderRadius.circular(16),
            ),
            child: Row(
              children: [
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'AI SAFETY SCORE',
                        style: TextStyle(color: Color(0xFF94A3B8), fontWeight: FontWeight.bold, fontSize: 12, letterSpacing: 1),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        '$safetyScore%',
                        style: const TextStyle(color: Color(0xFF10B981), fontWeight: FontWeight.w800, fontSize: 36),
                      ),
                      const SizedBox(height: 8),
                      ClipRRect(
                        borderRadius: BorderRadius.circular(10),
                        child: LinearProgressIndicator(
                          value: safetyScore / 100.0,
                          backgroundColor: Colors.white12,
                          color: const Color(0xFF10B981),
                          minHeight: 8,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 16),

          // Dark Stat Cards (Matching Screenshot)
          Row(
            children: [
              Expanded(child: _buildDarkStatCard('Assigned Missions', '$assignedCount', Icons.list_alt, 'New', const Color(0xFF10B981))),
              const SizedBox(width: 12),
              Expanded(child: _buildDarkStatCard('Completed Trips', '$completedCount', Icons.check_circle_outline, 'Done', const Color(0xFF3B82F6))),
            ],
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              Expanded(child: _buildDarkStatCard('Fuel Requests', '$fuelCount', Icons.local_gas_station, 'Waiting', const Color(0xFFF59E0B))),
              const SizedBox(width: 12),
              Expanded(child: _buildDarkStatCard('Total Trips', '${_trips.length}', Icons.history, 'All', const Color(0xFF8B5CF6))),
            ],
          ),
          const SizedBox(height: 24),

          // Driving Performance Trends Header
          Container(
            width: double.infinity,
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(16),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Driving Performance Trends',
                  style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Color(0xFF0F172A)),
                ),
                const SizedBox(height: 12),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: const [
                    Text('On-Time Delivery', style: TextStyle(color: Colors.grey)),
                    Text('98%', style: TextStyle(fontWeight: FontWeight.bold, color: Colors.green)),
                  ],
                ),
                const SizedBox(height: 8),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: const [
                    Text('Fuel Efficiency Score', style: TextStyle(color: Colors.grey)),
                    Text('89/100', style: TextStyle(fontWeight: FontWeight.bold, color: Colors.blue)),
                  ],
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildDarkStatCard(String title, String value, IconData icon, String badgeText, Color badgeColor) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: const Color(0xFF0F172A),
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(color: Colors.black.withOpacity(0.15), blurRadius: 10),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            padding: const EdgeInsets.all(8),
            decoration: BoxDecoration(
              color: Colors.white.withOpacity(0.1),
              borderRadius: BorderRadius.circular(8),
            ),
            child: Icon(icon, color: const Color(0xFFFACC15), size: 20),
          ),
          const SizedBox(height: 12),
          Text(title, style: const TextStyle(color: Color(0xFF94A3B8), fontSize: 12, fontWeight: FontWeight.w600)),
          const SizedBox(height: 8),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            crossAxisAlignment: CrossAxisAlignment.end,
            children: [
              Text(value, style: const TextStyle(color: Colors.white, fontSize: 24, fontWeight: FontWeight.bold)),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                decoration: BoxDecoration(
                  color: badgeColor.withOpacity(0.2),
                  borderRadius: BorderRadius.circular(6),
                ),
                child: Text(badgeText, style: TextStyle(color: badgeColor, fontSize: 10, fontWeight: FontWeight.bold)),
              ),
            ],
          ),
        ],
      ),
    );
  }

  // --- 2. ASSIGNED WORK VIEW ---
  Widget _buildAssignedWorkView() {
    final jobs = _dashboardData?['pending_jobs'] as List? ?? [];

    if (jobs.isEmpty) {
      return const Center(child: Text("No assigned missions found today."));
    }

    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: jobs.length,
      itemBuilder: (context, index) {
        final job = jobs[index];
        final isStarted = job['trip_status'] == 'started';
        final uniqueId = job['unique_job_id'] ?? job['id'].toString();
        // Employee Requests might use pickup_location/start_location based on context. Support both.
        final startLoc = job['start_location'] ?? job['pickup_location'] ?? 'HQ Dispatch';
        final endLoc = job['end_location'] ?? job['destination'] ?? 'Target Location';
        final passenger = job['passenger_name'] ?? (job['employee'] != null ? job['employee']['name'] : 'Cargo/Official');

        return Card(
          elevation: 2,
          margin: const EdgeInsets.only(bottom: 16),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text('Mission ${job['job_type'] == 'employee' ? '(Employee)' : '(Vehicle)'}', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                    Chip(
                      label: Text(isStarted ? 'ON MISSION' : 'ASSIGNED'),
                      backgroundColor: isStarted ? Colors.green[100] : Colors.blue[100],
                      labelStyle: TextStyle(color: isStarted ? Colors.green[800] : Colors.blue[800], fontWeight: FontWeight.bold),
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                Text('Vehicle: ${job['vehicle']?['name'] ?? 'Fleet Car'}'),
                Text('Passenger: $passenger'),
                Text('From: $startLoc'),
                Text('To: $endLoc'),
                const SizedBox(height: 16),
                SizedBox(
                  width: double.infinity,
                  height: 44,
                  child: isStarted
                      ? ElevatedButton.icon(
                          icon: const Icon(Icons.stop, color: Colors.white),
                          label: const Text('STOP TRIP', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
                          style: ElevatedButton.styleFrom(backgroundColor: Colors.redAccent),
                          onPressed: () => _handleStop(uniqueId),
                        )
                      : ElevatedButton.icon(
                          icon: const Icon(Icons.play_arrow, color: Colors.white),
                          label: const Text('START TRIP', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
                          style: ElevatedButton.styleFrom(backgroundColor: Colors.green),
                          onPressed: () => _handleStart(uniqueId),
                        ),
                ),
              ],
            ),
          ),
        );
      },
    );
  }

  // --- 3. REQUEST FUEL VIEW ---
  Widget _buildRequestFuelView() {
    final cars = _dashboardData?['cars'] as List? ?? [];

    return SingleChildScrollView(
      padding: const EdgeInsets.all(16),
      child: Card(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        child: Padding(
          padding: const EdgeInsets.all(20),
          child: Form(
            key: _fuelFormKey,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text('New Fuel Request', style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
                const SizedBox(height: 16),

                DropdownButtonFormField<int>(
                  value: _selectedCarId,
                  decoration: const InputDecoration(labelText: 'Select Vehicle', border: OutlineInputBorder()),
                  items: cars.map<DropdownMenuItem<int>>((car) {
                    return DropdownMenuItem<int>(
                      value: car['id'],
                      child: Text('${car['name']} (${car['plate_number'] ?? ''})'),
                    );
                  }).toList(),
                  onChanged: (val) => setState(() => _selectedCarId = val),
                ),
                const SizedBox(height: 16),

                TextFormField(
                  controller: _litersController,
                  keyboardType: TextInputType.number,
                  decoration: const InputDecoration(labelText: 'Liters Requested', border: OutlineInputBorder()),
                  validator: (v) => v == null || v.isEmpty ? 'Required' : null,
                ),
                const SizedBox(height: 16),

                TextFormField(
                  controller: _priceController,
                  keyboardType: TextInputType.number,
                  decoration: const InputDecoration(labelText: 'Price Per Liter (ETB)', border: OutlineInputBorder()),
                  validator: (v) => v == null || v.isEmpty ? 'Required' : null,
                ),
                const SizedBox(height: 16),

                TextFormField(
                  controller: _fuelLevelController,
                  keyboardType: TextInputType.number,
                  decoration: const InputDecoration(labelText: 'Current Fuel Gauge (%)', border: OutlineInputBorder()),
                  validator: (v) => v == null || v.isEmpty ? 'Required' : null,
                ),
                const SizedBox(height: 16),

                TextFormField(
                  controller: _reasonController,
                  decoration: const InputDecoration(labelText: 'Reason / Purpose', border: OutlineInputBorder()),
                  maxLines: 2,
                ),
                const SizedBox(height: 24),

                SizedBox(
                  width: double.infinity,
                  height: 48,
                  child: ElevatedButton(
                    style: ElevatedButton.styleFrom(backgroundColor: const Color(0xFF0F172A)),
                    onPressed: _isSubmittingFuel ? null : _submitFuelRequest,
                    child: _isSubmittingFuel
                        ? const CircularProgressIndicator(color: Colors.white)
                        : const Text('SUBMIT FUEL REQUEST', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  // --- 4. MY FUEL REQUESTS VIEW ---
  Widget _buildMyFuelRequestsView() {
    if (_fuelRequests.isEmpty) {
      return const Center(child: Text("No fuel requests submitted yet."));
    }

    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: _fuelRequests.length,
      itemBuilder: (context, index) {
        final item = _fuelRequests[index];
        final status = (item['status'] ?? 'pending').toString().toUpperCase();

        return Card(
          margin: const EdgeInsets.only(bottom: 12),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          child: ListTile(
            leading: const CircleAvatar(
              backgroundColor: Color(0xFFFACC15),
              child: Icon(Icons.local_gas_station, color: Colors.black),
            ),
            title: Text('${item['liters_requested']} Liters - ${item['car']?['name'] ?? 'Car'}'),
            subtitle: Text('Status: $status | Price: ${item['total_price'] ?? 0} ETB'),
            trailing: Container(
              padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
              decoration: BoxDecoration(
                color: status == 'APPROVED' ? Colors.green[100] : Colors.orange[100],
                borderRadius: BorderRadius.circular(8),
              ),
              child: Text(
                status,
                style: TextStyle(
                  color: status == 'APPROVED' ? Colors.green[900] : Colors.orange[900],
                  fontWeight: FontWeight.bold,
                  fontSize: 11,
                ),
              ),
            ),
          ),
        );
      },
    );
  }

  // --- 5. TRIP HISTORY VIEW ---
  Widget _buildTripHistoryView() {
    if (_trips.isEmpty) {
      return const Center(child: Text("No trip history recorded yet."));
    }

    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: _trips.length,
      itemBuilder: (context, index) {
        final trip = _trips[index];
        return Card(
          margin: const EdgeInsets.only(bottom: 12),
          child: ListTile(
            leading: const Icon(Icons.directions_car, color: Colors.blue),
            title: Text(trip['vehicle']?['name'] ?? 'Fleet Mission'),
            subtitle: Text('Start: ${trip['start_location'] ?? 'HQ'} -> End: ${trip['end_location'] ?? 'Target'}'),
            trailing: Text(trip['trip_status'] ?? 'Completed', style: const TextStyle(fontWeight: FontWeight.bold)),
          ),
        );
      },
    );
  }

  // --- 6. COMPLAINTS VIEW ---
  Widget _buildComplaintsView() {
    return Scaffold(
      backgroundColor: Colors.transparent,
      floatingActionButton: FloatingActionButton.extended(
        backgroundColor: const Color(0xFF0F172A),
        icon: const Icon(Icons.add, color: Color(0xFFFACC15)),
        label: const Text('New Complaint', style: TextStyle(color: Colors.white)),
        onPressed: _showComplaintDialog,
      ),
      body: _complaints.isEmpty
          ? const Center(child: Text("No complaints submitted."))
          : ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: _complaints.length,
              itemBuilder: (context, index) {
                final c = _complaints[index];
                return Card(
                  margin: const EdgeInsets.only(bottom: 12),
                  child: ListTile(
                    leading: const Icon(Icons.report_problem, color: Colors.redAccent),
                    title: Text(c['title'] ?? 'Complaint', style: const TextStyle(fontWeight: FontWeight.bold)),
                    subtitle: Text(c['description'] ?? ''),
                    trailing: Text(c['status'] ?? 'Pending', style: const TextStyle(color: Colors.orange)),
                  ),
                );
              },
            ),
    );
  }

  void _showComplaintDialog() {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Submit Complaint'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(
              controller: _complaintTitleController,
              decoration: const InputDecoration(labelText: 'Title', border: OutlineInputBorder()),
            ),
            const SizedBox(height: 12),
            TextField(
              controller: _complaintDescController,
              maxLines: 3,
              decoration: const InputDecoration(labelText: 'Description', border: OutlineInputBorder()),
            ),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: const Color(0xFF0F172A)),
            onPressed: _isSubmittingComplaint ? null : _submitComplaint,
            child: const Text('SUBMIT', style: TextStyle(color: Colors.white)),
          ),
        ],
      ),
    );
  }

  // --- 7. REPORTS VIEW ---
  Widget _buildReportsView() {
    final jobsCount = _dashboardData?['pending_jobs']?.length ?? 0;
    final tripsCount = _trips.length;
    final fuelCount = _fuelRequests.length;

    return SingleChildScrollView(
      padding: const EdgeInsets.all(16),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text('Driver Activity Reports Summary', style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
          const SizedBox(height: 16),
          Card(
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
            child: Padding(
              padding: const EdgeInsets.all(20),
              child: Column(
                children: [
                  _reportRow('Assigned Missions Today', '$jobsCount'),
                  const Divider(),
                  _reportRow('Completed Trips Record', '$tripsCount'),
                  const Divider(),
                  _reportRow('Fuel Refill Requests', '$fuelCount'),
                  const Divider(),
                  _reportRow('Driving Safety Score', '${_dashboardData?['safety_score'] ?? 92}%'),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _reportRow(String label, String val) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: const TextStyle(fontSize: 16, color: Colors.grey)),
          Text(val, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Color(0xFF0F172A))),
        ],
      ),
    );
  }

  // --- 8. PROFILE VIEW ---
  Widget _buildProfileView() {
    return SingleChildScrollView(
      padding: const EdgeInsets.all(16),
      child: Card(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        child: Padding(
          padding: const EdgeInsets.all(20),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  const CircleAvatar(
                    radius: 30,
                    backgroundColor: Color(0xFF0F172A),
                    child: Icon(Icons.person, size: 36, color: Color(0xFFFACC15)),
                  ),
                  const SizedBox(width: 16),
                  Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(_profileData?['name'] ?? 'Driver Profile', style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
                      Text(_profileData?['email'] ?? 'driver@system.com', style: const TextStyle(color: Colors.grey)),
                    ],
                  ),
                ],
              ),
              const SizedBox(height: 24),
              TextField(
                controller: _profileNameController,
                decoration: const InputDecoration(labelText: 'Full Name', border: OutlineInputBorder()),
              ),
              const SizedBox(height: 16),
              TextField(
                controller: _profilePhoneController,
                decoration: const InputDecoration(labelText: 'Phone Number', border: OutlineInputBorder()),
              ),
              const SizedBox(height: 16),
              TextField(
                controller: _profilePassController,
                obscureText: true,
                decoration: const InputDecoration(labelText: 'New Password (Optional)', border: OutlineInputBorder()),
              ),
              const SizedBox(height: 24),
              SizedBox(
                width: double.infinity,
                height: 48,
                child: ElevatedButton(
                  style: ElevatedButton.styleFrom(backgroundColor: const Color(0xFF0F172A)),
                  onPressed: _isSavingProfile ? null : _saveProfile,
                  child: _isSavingProfile
                      ? const CircularProgressIndicator(color: Colors.white)
                      : const Text('SAVE PROFILE CHANGES', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
