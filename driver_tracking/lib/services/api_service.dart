import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../models/user_model.dart';

class ApiService {
  // Android emulator reaches this PC through 10.0.2.2.
  // Edge, Chrome, and desktop builds must use localhost.
  static String get platformBaseUrl {
    if (kIsWeb ||
        defaultTargetPlatform == TargetPlatform.windows ||
        defaultTargetPlatform == TargetPlatform.linux ||
        defaultTargetPlatform == TargetPlatform.macOS) {
      return 'http://127.0.0.1:8000/api/mobile';
    }
    if (defaultTargetPlatform == TargetPlatform.android) {
      return 'http://10.0.2.2:8000/api/mobile';
    }
    return 'http://127.0.0.1:8000/api/mobile';
  }

  static String baseUrl = platformBaseUrl;

  // Initialize and load saved URL
  static Future<void> initialize() async {
    try {
      baseUrl = platformBaseUrl;
      final prefs = await SharedPreferences.getInstance();
      final savedUrl = prefs.getString('api_base_url');
      if (savedUrl != null && savedUrl.isNotEmpty) {
        final savedIsEmulatorHost = savedUrl.contains('10.0.2.2');
        final runningOnEmulator =
            !kIsWeb && defaultTargetPlatform == TargetPlatform.android;
        if (savedIsEmulatorHost && !runningOnEmulator) {
          baseUrl = platformBaseUrl;
          await prefs.setString('api_base_url', baseUrl);
        } else {
          baseUrl = savedUrl;
        }
      }
    } catch (e) {
      print('Error loading saved API URL: $e');
    }
  }

  // Update base URL at runtime
  static void updateBaseUrl(String url) {
    baseUrl = url;
  }

  // Save base URL to preferences
  static Future<void> saveBaseUrl(String url) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString('api_base_url', url);
      baseUrl = url;
    } catch (e) {
      print('Error saving API URL: $e');
    }
  }

  // Login request to REST API backend
  static Future<UserModel> login({
    required String email,
    required String password,
  }) async {
    final Uri loginUri = Uri.parse('$baseUrl/login');

    try {
      final response = await http.post(
        loginUri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: jsonEncode({
          'email': email.trim(),
          'password': password,
        }),
      ).timeout(const Duration(seconds: 12));

      final body = jsonDecode(response.body);

      if (response.statusCode == 200 || response.statusCode == 201) {
        if (body is Map<String, dynamic>) {
          return UserModel.fromJson(body);
        } else {
          throw Exception('Invalid response format from server');
        }
      } else if (response.statusCode == 401 || response.statusCode == 422) {
        final message = body['message'] ?? body['error'] ?? 'Invalid credentials. Please try again.';
        throw Exception(message);
      } else {
        final message = body['message'] ?? 'Server error (${response.statusCode})';
        throw Exception(message);
      }
    } catch (e) {
      final text = e.toString();
      if (text.contains('TimeoutException') ||
          text.contains('SocketException') ||
          text.contains('Failed to fetch') ||
          text.contains('ClientException')) {
        throw Exception(
          'Unable to reach the server at $baseUrl. Start the backend, then try again.',
        );
      }
      rethrow;
    }
  }

  // Request password reset email via backend SMTP
  static Future<Map<String, dynamic>> forgotPassword(String email) async {
    final Uri forgotUri = Uri.parse('$baseUrl/forgot-password');

    try {
      final response = await http.post(
        forgotUri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: jsonEncode({
          'email': email.trim(),
        }),
      ).timeout(const Duration(seconds: 40));

      final body = jsonDecode(response.body);

      if (response.statusCode >= 200 && response.statusCode < 300) {
        return {
          'success': true,
          'message': body['message'] ?? 'Password reset instructions sent to your email.',
        };
      } else {
        return {
          'success': false,
          'message': body['message'] ?? body['error'] ?? 'Failed to send reset email. Status: ${response.statusCode}',
        };
      }
    } catch (e) {
      if (e.toString().contains('TimeoutException') || e.toString().contains('SocketException')) {
        return {
          'success': false,
          'message': 'Cannot reach backend server. Please verify your connection.',
        };
      }
      return {
        'success': false,
        'message': 'Error: ${e.toString()}',
      };
    }
  }

  // Reset password using verification code
  static Future<Map<String, dynamic>> resetPassword({
    required String email,
    required String code,
    required String newPassword,
  }) async {
    final Uri resetUri = Uri.parse('$baseUrl/reset-password');

    try {
      final response = await http.post(
        resetUri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: jsonEncode({
          'email': email.trim(),
          'code': code.trim(),
          'password': newPassword,
        }),
      ).timeout(const Duration(seconds: 40));

      final body = jsonDecode(response.body);

      if (response.statusCode >= 200 && response.statusCode < 300) {
        return {
          'success': true,
          'message': body['message'] ?? 'Password has been successfully updated.',
        };
      } else {
        return {
          'success': false,
          'message': body['message'] ?? body['error'] ?? 'Password reset failed.',
        };
      }
    } catch (e) {
      return {
        'success': false,
        'message': 'Error: ${e.toString()}',
      };
    }
  }

  // Get User Profile with Bearer token
  static Future<UserModel> getUserProfile(String token) async {
    final Uri userUri = Uri.parse('$baseUrl/user');

    final response = await http.get(
      userUri,
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': 'Bearer $token',
      },
    ).timeout(const Duration(seconds: 10));

    if (response.statusCode == 200) {
      final body = jsonDecode(response.body);
      return UserModel.fromJson(body, token: token);
    } else {
      throw Exception('Failed to fetch user profile');
    }
  }

  // Send location update to backend
  static Future<bool> sendLocationUpdate({
    required int driverId,
    required double latitude,
    required double longitude,
    double? speed,
    double? heading,
    double? accuracy,
    int? tripId,
  }) async {
    final Uri locationUri = Uri.parse('$baseUrl/driver-locations');

    try {
      final response = await http.post(
        locationUri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: jsonEncode({
          'driver_id': driverId,
          'latitude': latitude,
          'longitude': longitude,
          'speed': speed ?? 0.0,
          'heading': heading ?? 0.0,
          'accuracy': accuracy ?? 0.0,
          'trip_id': tripId,
          'recorded_at': DateTime.now().toIso8601String(),
        }),
      ).timeout(const Duration(seconds: 10));

      return response.statusCode == 200 || response.statusCode == 201;
    } catch (e) {
      print('Error sending location update: $e');
      return false;
    }
  }

  // Get driver's assigned vehicles
  static Future<List<Map<String, dynamic>>> getDriverVehicles(int driverId) async {
    final Uri vehiclesUri = Uri.parse('$baseUrl/drivers/$driverId/vehicles');

    try {
      final response = await http.get(
        vehiclesUri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final List<dynamic> data = jsonDecode(response.body);
        return data.cast<Map<String, dynamic>>();
      } else {
        throw Exception('Failed to load vehicles');
      }
    } catch (e) {
      print('Error fetching vehicles: $e');
      return [];
    }
  }

  // Submit fuel request to backend
  static Future<Map<String, dynamic>> submitFuelRequest({
    required int driverId,
    required String driverName,
    required int carId,
    required String carName,
    required String carCode,
    required int currentFuelLevel,
    required int currentMileage,
    required double liters,
    required double pricePerLiter,
    required double totalPrice,
    String? reason,
  }) async {
    final Uri fuelRequestUri = Uri.parse('$baseUrl/fuel-requests');

    try {
      final response = await http.post(
        fuelRequestUri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: jsonEncode({
          'driver_id': driverId,
          'driver_name': driverName,
          'car_id': carId,
          'car_name': carName,
          'car_code': carCode,
          'current_fuel_level': currentFuelLevel,
          'current_mileage': currentMileage,
          'liters': liters,
          'price_per_liter': pricePerLiter,
          'total_price': totalPrice,
          'reason': reason,
          'status': 'pending',
          'requested_at': DateTime.now().toIso8601String(),
        }),
      ).timeout(const Duration(seconds: 10));

      final body = jsonDecode(response.body);

      if (response.statusCode == 200 || response.statusCode == 201) {
        return {
          'success': true,
          'message': body['message'] ?? 'Fuel request submitted successfully',
          'data': body,
        };
      } else {
        return {
          'success': false,
          'message': body['message'] ?? 'Failed to submit fuel request',
        };
      }
    } catch (e) {
      return {
        'success': false,
        'message': 'Error: ${e.toString()}',
      };
    }
  }

  // Get driver's fuel requests
  static Future<List<Map<String, dynamic>>> getDriverFuelRequests(int driverId) async {
    final Uri fuelRequestsUri = Uri.parse('$baseUrl/drivers/$driverId/fuel-requests');

    try {
      final response = await http.get(
        fuelRequestsUri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final List<dynamic> data = jsonDecode(response.body);
        return data.cast<Map<String, dynamic>>();
      } else {
        throw Exception('Failed to load fuel requests');
      }
    } catch (e) {
      print('Error fetching fuel requests: $e');
      return [];
    }
  }

  // Upload receipt for fuel request
  static Future<Map<String, dynamic>> uploadFuelReceipt({
    required int fuelRequestId,
    required String imagePath,
  }) async {
    final Uri uploadUri = Uri.parse('$baseUrl/fuel-requests/$fuelRequestId/upload-receipt');

    try {
      var request = http.MultipartRequest('POST', uploadUri);
      
      // Add the image file
      request.files.add(
        await http.MultipartFile.fromPath(
          'receipt',
          imagePath,
          filename: imagePath.split('/').last,
        ),
      );

      // Send the request
      final streamedResponse = await request.send().timeout(const Duration(seconds: 30));
      final response = await http.Response.fromStream(streamedResponse);
      final body = jsonDecode(response.body);

      if (response.statusCode == 200) {
        return {
          'success': true,
          'message': body['message'] ?? 'Receipt uploaded successfully',
          'data': body['data'],
        };
      } else {
        return {
          'success': false,
          'message': body['message'] ?? 'Failed to upload receipt',
        };
      }
    } catch (e) {
      print('Error uploading receipt: $e');
      return {
        'success': false,
        'message': 'Error: ${e.toString()}',
      };
    }
  }

  // Get dashboard statistics
  static Future<Map<String, dynamic>> getDashboardStats(int driverId) async {
    final Uri dashboardUri = Uri.parse('$baseUrl/drivers/$driverId/dashboard');

    try {
      final response = await http.get(
        dashboardUri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        return data['stats'] ?? {};
      } else {
        throw Exception('Failed to load dashboard stats');
      }
    } catch (e) {
      print('Error fetching dashboard stats: $e');
      return {
        'assigned_trips': 0,
        'active_routes': 0,
        'completed_trips': 0,
        'total_distance': 0,
        'fuel_requests_pending': 0,
      };
    }
  }

  // Get assigned work/trips
  static Future<List<Map<String, dynamic>>> getAssignedWork(int driverId) async {
    final Uri assignedWorkUri = Uri.parse('$baseUrl/drivers/$driverId/assigned-work');

    try {
      final response = await http.get(
        assignedWorkUri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final List<dynamic> data = jsonDecode(response.body);
        return data.cast<Map<String, dynamic>>();
      } else {
        throw Exception('Failed to load assigned work');
      }
    } catch (e) {
      print('Error fetching assigned work: $e');
      return [];
    }
  }

  // Start trip
  static Future<bool> startTrip({required int tripId, required double initialFuel}) async {
    final Uri startTripUri = Uri.parse('$baseUrl/trips/$tripId/start');

    try {
      final response = await http.post(
        startTripUri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: jsonEncode({
          'initial_fuel': initialFuel,
        }),
      ).timeout(const Duration(seconds: 10));

      return response.statusCode == 200 || response.statusCode == 201;
    } catch (e) {
      print('Error starting trip: $e');
      throw Exception('Failed to start trip');
    }
  }

  // End trip
  static Future<bool> endTrip({required int tripId}) async {
    final Uri endTripUri = Uri.parse('$baseUrl/trips/$tripId/end');

    try {
      final response = await http.post(
        endTripUri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      return response.statusCode == 200 || response.statusCode == 201;
    } catch (e) {
      print('Error ending trip: $e');
      throw Exception('Failed to end trip');
    }
  }

  // Save trip history with detailed information
  static Future<bool> saveTripHistory({
    required int tripId,
    required int driverId,
    required String driverName,
    required double totalDistance,
    required String duration,
    required List<Map<String, double>> routePoints,
    double? averageSpeed,
    double? maxSpeed,
    double? initialFuel,
    double? finalFuel,
  }) async {
    final Uri tripHistoryUri = Uri.parse('$baseUrl/trip-history');

    try {
      final response = await http.post(
        tripHistoryUri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: jsonEncode({
          'trip_id': tripId,
          'driver_id': driverId,
          'driver_name': driverName,
          'total_distance': totalDistance,
          'duration': duration,
          'route_points': routePoints,
          'average_speed': averageSpeed ?? 0.0,
          'max_speed': maxSpeed ?? 0.0,
          'initial_fuel': initialFuel ?? 0.0,
          'final_fuel': finalFuel ?? 0.0,
          'completed_at': DateTime.now().toIso8601String(),
        }),
      ).timeout(const Duration(seconds: 10));

      return response.statusCode == 200 || response.statusCode == 201;
    } catch (e) {
      print('Error saving trip history: $e');
      return false;
    }
  }

  // Get driver trips/trip history
  static Future<List<Map<String, dynamic>>> getDriverTrips(int driverId) async {
    final Uri tripsUri = Uri.parse('$baseUrl/drivers/$driverId/trips');

    try {
      final response = await http.get(
        tripsUri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final List<dynamic> data = jsonDecode(response.body);
        return data.cast<Map<String, dynamic>>();
      } else {
        throw Exception('Failed to load trips');
      }
    } catch (e) {
      print('Error fetching trips: $e');
      return [];
    }
  }

  // Update driver availability status
  static Future<bool> updateDriverStatus(int driverId, bool available) async {
    final Uri uri = Uri.parse('$baseUrl/drivers/$driverId/status');

    try {
      final response = await http.post(
        uri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: jsonEncode({
          'available': available ? 1 : 0,
        }),
      ).timeout(const Duration(seconds: 10));

      return response.statusCode == 200 || response.statusCode == 201;
    } catch (_) {
      return true;
    }
  }

  // Get driver trip history from trip_history table - with all metrics
  static Future<List<Map<String, dynamic>>> getDriverTripHistory(int driverId) async {
    final Uri uri = Uri.parse('$baseUrl/drivers/$driverId/trip-history');
    try {
      final response = await http.get(
        uri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final List<dynamic> data = jsonDecode(response.body);
        return data.cast<Map<String, dynamic>>();
      } else {
        throw Exception('Failed to load trip history');
      }
    } catch (e) {
      print('Error fetching trip history: $e');
      return [];
    }
  }

  // Delete trip from trip_history
  static Future<bool> deleteTrip(dynamic tripId) async {
    final Uri uri = Uri.parse('$baseUrl/trip-history/$tripId');
    try {
      final response = await http.delete(
        uri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      return response.statusCode == 200 || response.statusCode == 204 || response.statusCode == 201;
    } catch (e) {
      print('Error deleting trip: $e');
      throw Exception('Failed to delete trip: $e');
    }
  }

  // Change password
  static Future<bool> changePassword({
    required int driverId,
    required String currentPassword,
    required String newPassword,
  }) async {
    final Uri uri = Uri.parse('$baseUrl/drivers/$driverId/change-password');
    try {
      final response = await http.post(
        uri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: jsonEncode({
          'current_password': currentPassword,
          'new_password': newPassword,
        }),
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200 || response.statusCode == 201) {
        return true;
      } else {
        final error = jsonDecode(response.body);
        throw Exception(error['message'] ?? 'Failed to change password');
      }
    } catch (e) {
      print('Error changing password: $e');
      throw Exception('Failed to change password: $e');
    }
  }

  // Password reset endpoint already exists above at line 127

  // Submit complaint to backend
  static Future<Map<String, dynamic>> submitComplaint({
    required int driverId,
    required String driverName,
    required String category,
    required String subject,
    required String description,
    String priority = 'medium',
  }) async {
    final Uri complaintUri = Uri.parse('$baseUrl/complaints');

    try {
      final response = await http.post(
        complaintUri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: jsonEncode({
          'driver_id': driverId,
          'driver_name': driverName,
          'category': category,
          'subject': subject,
          'description': description,
          'priority': priority,
          'status': 'pending',
        }),
      ).timeout(const Duration(seconds: 30));

      final body = jsonDecode(response.body);

      if (response.statusCode >= 200 && response.statusCode < 300) {
        return {
          'success': true,
          'message': body['message'] ?? 'Complaint submitted successfully',
          'data': body['data'],
        };
      } else {
        return {
          'success': false,
          'message': body['message'] ?? body['error'] ?? 'Failed to submit complaint',
        };
      }
    } catch (e) {
      return {
        'success': false,
        'message': 'Error: ${e.toString()}',
      };
    }
  }

  // Get driver complaints
  static Future<List<Map<String, dynamic>>> getDriverComplaints(int driverId) async {
    final Uri uri = Uri.parse('$baseUrl/drivers/$driverId/complaints');

    try {
      final response = await http.get(
        uri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final List<dynamic> data = jsonDecode(response.body);
        return data.cast<Map<String, dynamic>>();
      } else {
        throw Exception('Failed to load complaints');
      }
    } catch (e) {
      print('Error fetching complaints: $e');
      return [];
    }
  }

  // Get complaint details with replies
  static Future<Map<String, dynamic>?> getComplaintDetails(int complaintId) async {
    final Uri uri = Uri.parse('$baseUrl/complaints/$complaintId');

    try {
      final response = await http.get(
        uri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        return jsonDecode(response.body);
      } else {
        return null;
      }
    } catch (e) {
      print('Error fetching complaint details: $e');
      return null;
    }
  }

  // Send reply to complaint
  static Future<Map<String, dynamic>> sendComplaintReply({
    required int complaintId,
    required int driverId,
    required String message,
  }) async {
    final Uri uri = Uri.parse('$baseUrl/complaints/$complaintId/reply');

    try {
      final response = await http.post(
        uri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: jsonEncode({
          'driver_id': driverId,
          'message': message,
        }),
      ).timeout(const Duration(seconds: 30));

      final body = jsonDecode(response.body);

      if (response.statusCode >= 200 && response.statusCode < 300) {
        return {
          'success': true,
          'message': body['message'] ?? 'Reply sent successfully',
        };
      } else {
        return {
          'success': false,
          'message': body['message'] ?? 'Failed to send reply',
        };
      }
    } catch (e) {
      return {
        'success': false,
        'message': 'Error: ${e.toString()}',
      };
    }
  }

  // Check for new complaint replies/notifications
  static Future<Map<String, dynamic>> checkComplaintNotifications(int driverId) async {
    final Uri uri = Uri.parse('$baseUrl/drivers/$driverId/complaint-notifications');

    try {
      final response = await http.get(
        uri,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        return jsonDecode(response.body);
      } else {
        return {
          'has_new_replies': false,
          'count': 0,
          'complaints': [],
        };
      }
    } catch (e) {
      print('Error checking notifications: $e');
      return {
        'has_new_replies': false,
        'count': 0,
        'complaints': [],
      };
    }
  }
}

