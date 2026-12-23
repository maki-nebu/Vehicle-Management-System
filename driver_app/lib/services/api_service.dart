import 'dart:convert';
import 'dart:async';
import 'package:http/http.dart' as http;
import 'package:connectivity_plus/connectivity_plus.dart';
import '../models/driver_model.dart';
import '../models/dashboard_model.dart';
import '../utils/constants.dart';
import 'auth_service.dart';

class ApiService {
  final AuthService _authService = AuthService();
  
  // Login driver
  Future<ApiResponse<LoginResponse>> login(String email, String password) async {
    try {
      // Check internet connectivity
      final connectivityResult = await Connectivity().checkConnectivity();
      if (connectivityResult == ConnectivityResult.none) {
        return ApiResponse.error(AppStrings.noInternetConnection);
      }

      final response = await http.post(
        Uri.parse(AppConstants.loginEndpoint),
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode({
          'email': email,
          'password': password,
        }),
      ).timeout(AppConstants.apiTimeout);

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        final loginResponse = LoginResponse.fromJson(data);
        return ApiResponse.success(loginResponse);
      } else if (response.statusCode == 401) {
        return ApiResponse.error(AppStrings.invalidCredentials);
      } else {
        final errorData = jsonDecode(response.body);
        return ApiResponse.error(errorData['message'] ?? AppStrings.serverError);
      }
    } on TimeoutException {
      return ApiResponse.error(AppStrings.requestTimeout);
    } catch (e) {
      return ApiResponse.error('${AppStrings.networkError}: $e');
    }
  }

  // Get dashboard data
  Future<ApiResponse<DashboardData>> getDashboardData() async {
    try {
      final connectivityResult = await Connectivity().checkConnectivity();
      if (connectivityResult == ConnectivityResult.none) {
        return ApiResponse.error(AppStrings.noInternetConnection);
      }

      final headers = await _authService.getAuthHeaders();
      final response = await http.get(
        Uri.parse(AppConstants.dashboardEndpoint),
        headers: headers,
      ).timeout(AppConstants.apiTimeout);

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        final dashboardData = DashboardData.fromJson(data);
        return ApiResponse.success(dashboardData);
      } else if (response.statusCode == 401) {
        return ApiResponse.error('Authentication failed');
      } else {
        return ApiResponse.error('Failed to load dashboard data');
      }
    } on TimeoutException {
      return ApiResponse.error(AppStrings.requestTimeout);
    } catch (e) {
      return ApiResponse.error('${AppStrings.networkError}: $e');
    }
  }

  // Start a job
  Future<ApiResponse<String>> startJob(String jobId) async {
    try {
      final headers = await _authService.getAuthHeaders();
      final response = await http.post(
        Uri.parse('${AppConstants.apiUrl}/driver/jobs/$jobId/start'),
        headers: headers,
      ).timeout(AppConstants.apiTimeout);

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        return ApiResponse.success(data['message'] ?? AppStrings.jobStarted);
      } else if (response.statusCode == 403) {
        return ApiResponse.error('Unauthorized to start this job');
      } else {
        final errorData = jsonDecode(response.body);
        return ApiResponse.error(errorData['message'] ?? 'Failed to start job');
      }
    } on TimeoutException {
      return ApiResponse.error(AppStrings.requestTimeout);
    } catch (e) {
      return ApiResponse.error('${AppStrings.networkError}: $e');
    }
  }

  // Stop a job
  Future<ApiResponse<String>> stopJob(String jobId) async {
    try {
      final headers = await _authService.getAuthHeaders();
      final response = await http.post(
        Uri.parse('${AppConstants.apiUrl}/driver/jobs/$jobId/stop'),
        headers: headers,
      ).timeout(AppConstants.apiTimeout);

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        return ApiResponse.success(data['message'] ?? AppStrings.jobStopped);
      } else if (response.statusCode == 403) {
        return ApiResponse.error('Unauthorized to stop this job');
      } else {
        final errorData = jsonDecode(response.body);
        return ApiResponse.error(errorData['message'] ?? 'Failed to stop job');
      }
    } on TimeoutException {
      return ApiResponse.error(AppStrings.requestTimeout);
    } catch (e) {
      return ApiResponse.error('${AppStrings.networkError}: $e');
    }
  }

  // Update driver location
  Future<ApiResponse<String>> updateLocation(String jobId, double latitude, double longitude) async {
    try {
      final headers = await _authService.getAuthHeaders();
      final response = await http.post(
        Uri.parse(AppConstants.updateLocationEndpoint),
        headers: headers,
        body: jsonEncode({
          'vehicle_request_id': jobId,
          'latitude': latitude,
          'longitude': longitude,
        }),
      ).timeout(AppConstants.apiTimeout);

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        return ApiResponse.success(data['message'] ?? 'Location updated');
      } else {
        final errorData = jsonDecode(response.body);
        return ApiResponse.error(errorData['message'] ?? 'Failed to update location');
      }
    } on TimeoutException {
      return ApiResponse.error(AppStrings.requestTimeout);
    } catch (e) {
      return ApiResponse.error('${AppStrings.networkError}: $e');
    }
  }

  // Get driver profile
  Future<ApiResponse<Driver>> getProfile() async {
    try {
      final headers = await _authService.getAuthHeaders();
      final response = await http.get(
        Uri.parse(AppConstants.profileEndpoint),
        headers: headers,
      ).timeout(AppConstants.apiTimeout);

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        final driver = Driver.fromJson(data['driver']);
        return ApiResponse.success(driver);
      } else if (response.statusCode == 401) {
        return ApiResponse.error('Authentication failed');
      } else {
        return ApiResponse.error('Failed to load profile');
      }
    } on TimeoutException {
      return ApiResponse.error(AppStrings.requestTimeout);
    } catch (e) {
      return ApiResponse.error('${AppStrings.networkError}: $e');
    }
  }

  // Update driver profile
  Future<ApiResponse<Driver>> updateProfile(String name, String? phone, String? password) async {
    try {
      final headers = await _authService.getAuthHeaders();
      final body = <String, dynamic>{
        'name': name,
      };
      
      if (phone != null && phone.isNotEmpty) {
        body['phone'] = phone;
      }
      
      if (password != null && password.isNotEmpty) {
        body['password'] = password;
      }

      final response = await http.put(
        Uri.parse(AppConstants.profileEndpoint),
        headers: headers,
        body: jsonEncode(body),
      ).timeout(AppConstants.apiTimeout);

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        final driver = Driver.fromJson(data['driver']);
        return ApiResponse.success(driver);
      } else {
        final errorData = jsonDecode(response.body);
        return ApiResponse.error(errorData['message'] ?? 'Failed to update profile');
      }
    } on TimeoutException {
      return ApiResponse.error(AppStrings.requestTimeout);
    } catch (e) {
      return ApiResponse.error('${AppStrings.networkError}: $e');
    }
  }

  // Submit fuel request
  Future<ApiResponse<String>> submitFuelRequest({
    required int carId,
    required double litersRequested,
    required double pricePerLiter,
    required double currentFuelLevel,
    String? reason,
  }) async {
    try {
      final headers = await _authService.getAuthHeaders();
      final response = await http.post(
        Uri.parse(AppConstants.fuelRequestsEndpoint),
        headers: headers,
        body: jsonEncode({
          'car_id': carId,
          'liters_requested': litersRequested,
          'price_per_liter': pricePerLiter,
          'current_fuel_level': currentFuelLevel,
          'reason': reason ?? 'Fuel refill request from mobile app',
        }),
      ).timeout(AppConstants.apiTimeout);

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        return ApiResponse.success(data['message'] ?? AppStrings.fuelRequestSubmitted);
      } else {
        final errorData = jsonDecode(response.body);
        return ApiResponse.error(errorData['message'] ?? 'Failed to submit fuel request');
      }
    } on TimeoutException {
      return ApiResponse.error(AppStrings.requestTimeout);
    } catch (e) {
      return ApiResponse.error('${AppStrings.networkError}: $e');
    }
  }

  // Submit complaint
  Future<ApiResponse<String>> submitComplaint(String title, String description) async {
    try {
      final headers = await _authService.getAuthHeaders();
      final response = await http.post(
        Uri.parse(AppConstants.complaintsEndpoint),
        headers: headers,
        body: jsonEncode({
          'title': title,
          'description': description,
        }),
      ).timeout(AppConstants.apiTimeout);

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        return ApiResponse.success(data['message'] ?? AppStrings.complaintSubmitted);
      } else {
        final errorData = jsonDecode(response.body);
        return ApiResponse.error(errorData['message'] ?? 'Failed to submit complaint');
      }
    } on TimeoutException {
      return ApiResponse.error(AppStrings.requestTimeout);
    } catch (e) {
      return ApiResponse.error('${AppStrings.networkError}: $e');
    }
  }

  // Logout
  Future<ApiResponse<String>> logout() async {
    try {
      final headers = await _authService.getAuthHeaders();
      final response = await http.post(
        Uri.parse(AppConstants.logoutEndpoint),
        headers: headers,
      ).timeout(AppConstants.apiTimeout);

      if (response.statusCode == 200) {
        await _authService.clearAuthData();
        return ApiResponse.success('Logged out successfully');
      } else {
        // Even if server logout fails, clear local data
        await _authService.clearAuthData();
        return ApiResponse.success('Logged out locally');
      }
    } on TimeoutException {
      await _authService.clearAuthData();
      return ApiResponse.success('Logged out locally');
    } catch (e) {
      await _authService.clearAuthData();
      return ApiResponse.success('Logged out locally');
    }
  }

  // Check internet connectivity
  Future<bool> isConnected() async {
    try {
      final connectivityResult = await Connectivity().checkConnectivity();
      return connectivityResult != ConnectivityResult.none;
    } catch (e) {
      return false;
    }
  }
}

// Generic API Response class
class ApiResponse<T> {
  final bool success;
  final T? data;
  final String? error;

  ApiResponse.success(this.data) : success = true, error = null;
  ApiResponse.error(this.error) : success = false, data = null;

  bool get isSuccess => success;
  bool get isError => !success;
}

// Login response model
class LoginResponse {
  final String token;
  final Driver driver;

  LoginResponse({
    required this.token,
    required this.driver,
  });

  factory LoginResponse.fromJson(Map<String, dynamic> json) {
    return LoginResponse(
      token: json['token'] ?? '',
      driver: Driver.fromJson(json['driver'] ?? {}),
    );
  }
}