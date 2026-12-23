import 'package:flutter/material.dart';
import '../models/dashboard_model.dart';
import '../models/job_model.dart';
import '../services/api_service.dart';
import '../utils/constants.dart';

class DashboardProvider with ChangeNotifier {
  final ApiService _apiService;
  
  DashboardData? _dashboardData;
  bool _isLoading = false;
  bool _isRefreshing = false;
  String? _errorMessage;
  DateTime? _lastUpdated;

  DashboardProvider({required ApiService apiService}) : _apiService = apiService;

  // Getters
  DashboardData? get dashboardData => _dashboardData;
  bool get isLoading => _isLoading;
  bool get isRefreshing => _isRefreshing;
  String? get errorMessage => _errorMessage;
  bool get hasError => _errorMessage != null;
  bool get hasData => _dashboardData != null;
  DateTime? get lastUpdated => _lastUpdated;

  // Quick access getters
  int get assignedTrips => _dashboardData?.assignedTrips ?? 0;
  int get completedTrips => _dashboardData?.completedTrips ?? 0;
  int get pendingFuel => _dashboardData?.pendingFuel ?? 0;
  int get safetyScore => _dashboardData?.safetyScore ?? 0;
  List<Job> get pendingJobs => _dashboardData?.pendingJobs ?? [];
  List<Vehicle> get availableCars => _dashboardData?.cars ?? [];

  // Load dashboard data
  Future<void> loadDashboardData({bool showLoading = true}) async {
    if (showLoading) {
      _setLoading(true);
    } else {
      _setRefreshing(true);
    }
    
    _clearError();

    try {
      final response = await _apiService.getDashboardData();
      
      if (response.isSuccess) {
        _dashboardData = response.data!;
        _lastUpdated = DateTime.now();
      } else {
        _setError(response.error ?? 'Failed to load dashboard data');
      }
    } catch (e) {
      _setError('Failed to load dashboard: $e');
    } finally {
      if (showLoading) {
        _setLoading(false);
      } else {
        _setRefreshing(false);
      }
    }
  }

  // Refresh dashboard data
  Future<void> refreshDashboard() async {
    await loadDashboardData(showLoading: false);
  }

  // Start a job
  Future<bool> startJob(String jobId) async {
    _clearError();

    try {
      final response = await _apiService.startJob(jobId);
      
      if (response.isSuccess) {
        // Update the job status locally
        _updateJobStatus(jobId, 'started');
        
        // Refresh dashboard to get latest data
        await refreshDashboard();
        
        return true;
      } else {
        _setError(response.error ?? 'Failed to start job');
        return false;
      }
    } catch (e) {
      _setError('Failed to start job: $e');
      return false;
    }
  }

  // Stop a job
  Future<bool> stopJob(String jobId) async {
    _clearError();

    try {
      final response = await _apiService.stopJob(jobId);
      
      if (response.isSuccess) {
        // Update the job status locally
        _updateJobStatus(jobId, 'finished');
        
        // Refresh dashboard to get latest data
        await refreshDashboard();
        
        return true;
      } else {
        _setError(response.error ?? 'Failed to stop job');
        return false;
      }
    } catch (e) {
      _setError('Failed to stop job: $e');
      return false;
    }
  }

  // Update job status locally
  void _updateJobStatus(String jobId, String newTripStatus) {
    if (_dashboardData == null) return;

    final jobIndex = _dashboardData!.pendingJobs.indexWhere(
      (job) => job.uniqueJobId == jobId,
    );

    if (jobIndex != -1) {
      // Create a new job with updated status
      final updatedJob = Job(
        id: _dashboardData!.pendingJobs[jobIndex].id,
        uniqueJobId: _dashboardData!.pendingJobs[jobIndex].uniqueJobId,
        jobType: _dashboardData!.pendingJobs[jobIndex].jobType,
        purpose: _dashboardData!.pendingJobs[jobIndex].purpose,
        destination: _dashboardData!.pendingJobs[jobIndex].destination,
        passengerName: _dashboardData!.pendingJobs[jobIndex].passengerName,
        employeeId: _dashboardData!.pendingJobs[jobIndex].employeeId,
        vehicleId: _dashboardData!.pendingJobs[jobIndex].vehicleId,
        driverId: _dashboardData!.pendingJobs[jobIndex].driverId,
        status: _dashboardData!.pendingJobs[jobIndex].status,
        tripStatus: newTripStatus,
        startAt: _dashboardData!.pendingJobs[jobIndex].startAt,
        endAt: _dashboardData!.pendingJobs[jobIndex].endAt,
        tripStartTime: newTripStatus == 'started' 
            ? DateTime.now() 
            : _dashboardData!.pendingJobs[jobIndex].tripStartTime,
        tripEndTime: newTripStatus == 'finished' 
            ? DateTime.now() 
            : _dashboardData!.pendingJobs[jobIndex].tripEndTime,
        createdAt: _dashboardData!.pendingJobs[jobIndex].createdAt,
        updatedAt: DateTime.now(),
        vehicle: _dashboardData!.pendingJobs[jobIndex].vehicle,
        employee: _dashboardData!.pendingJobs[jobIndex].employee,
        departmentHead: _dashboardData!.pendingJobs[jobIndex].departmentHead,
      );

      // Update the jobs list
      final updatedJobs = List<Job>.from(_dashboardData!.pendingJobs);
      updatedJobs[jobIndex] = updatedJob;

      // Create updated dashboard data
      _dashboardData = DashboardData(
        assignedTrips: _dashboardData!.assignedTrips,
        completedTrips: newTripStatus == 'finished' 
            ? _dashboardData!.completedTrips + 1 
            : _dashboardData!.completedTrips,
        pendingFuel: _dashboardData!.pendingFuel,
        totalTrips: _dashboardData!.totalTrips,
        safetyScore: _dashboardData!.safetyScore,
        pendingJobs: updatedJobs,
        cars: _dashboardData!.cars,
      );

      notifyListeners();
    }
  }

  // Get job by ID
  Job? getJobById(String jobId) {
    return _dashboardData?.pendingJobs.firstWhere(
      (job) => job.uniqueJobId == jobId,
      orElse: () => throw Exception('Job not found'),
    );
  }

  // Get active jobs (in progress)
  List<Job> get activeJobs {
    return pendingJobs.where((job) => job.isInProgress).toList();
  }

  // Get ready to start jobs
  List<Job> get readyJobs {
    return pendingJobs.where((job) => job.canStart).toList();
  }

  // Get completion percentage for UI
  double get completionPercentage {
    if (assignedTrips == 0) return 0.0;
    return (completedTrips / assignedTrips).clamp(0.0, 1.0);
  }

  // Get safety score color
  Color get safetyScoreColor {
    if (safetyScore >= 90) return Colors.green;
    if (safetyScore >= 70) return Colors.orange;
    return Colors.red;
  }

  // Helper methods
  void _setLoading(bool loading) {
    _isLoading = loading;
    notifyListeners();
  }

  void _setRefreshing(bool refreshing) {
    _isRefreshing = refreshing;
    notifyListeners();
  }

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

  // Force refresh
  Future<void> forceRefresh() async {
    await loadDashboardData(showLoading: true);
  }

  // Check if data needs refresh (older than 5 minutes)
  bool get needsRefresh {
    if (_lastUpdated == null) return true;
    return DateTime.now().difference(_lastUpdated!).inMinutes > 5;
  }

  // Auto refresh if needed
  Future<void> autoRefreshIfNeeded() async {
    if (needsRefresh) {
      await refreshDashboard();
    }
  }
}