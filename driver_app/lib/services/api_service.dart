import 'package:dio/dio.dart';
import 'dart:io' show Platform;
import 'package:flutter/foundation.dart' show kIsWeb;

String get defaultBaseUrl {
  if (kIsWeb) {
    return 'http://127.0.0.1:8000/api';
  }
  try {
    if (Platform.isAndroid) {
      // 10.0.2.2 maps directly to the host machine localhost (127.0.0.1:8000) inside Android Emulator
      return 'http://10.0.2.2:8000/api';
    }
  } catch (_) {}
  return 'http://127.0.0.1:8000/api';
}

class ApiService {
  late final Dio _dio;

  ApiService() {
    _dio = Dio(BaseOptions(
      baseUrl: defaultBaseUrl,
      headers: {
        'Accept': 'application/json',
      },
    ));
  }

  String? _authToken;

  void setToken(String token) {
    _authToken = token;
    _dio.options.headers['Authorization'] = 'Bearer $_authToken';
  }

  Future<Map<String, dynamic>> login(String email, String password) async {
    try {
      final response = await _dio.post('/driver/login', data: {
        'email': email,
        'password': password,
      });

      if (response.statusCode == 200) {
        final data = response.data;
        setToken(data['token']);
        return data; // returns the driver data and token
      }
    } on DioException catch (e) {
      if (e.response != null && e.response?.statusCode == 401) {
        throw Exception('Invalid email or password');
      }
      throw Exception('Failed to connect: ${e.message}');
    }
    throw Exception('Unknown error occurred');
  }

  Future<Map<String, dynamic>> getDashboard() async {
    final response = await _dio.get('/driver/dashboard');
    return response.data;
  }

  Future<void> startJob(String id) async {
    await _dio.post('/driver/jobs/$id/start');
  }

  Future<void> stopJob(String id) async {
    await _dio.post('/driver/jobs/$id/stop');
  }

  Future<void> updateLocation(String requestId, double lat, double lng) async {
    await _dio.post('/driver/location', data: {
      'vehicle_request_id': requestId,
      'latitude': lat,
      'longitude': lng,
    });
  }

  Future<Map<String, dynamic>> getFuelRequests() async {
    final response = await _dio.get('/driver/fuel-requests');
    return response.data;
  }

  Future<void> createFuelRequest({
    required int carId,
    required double liters,
    required double pricePerLiter,
    required double fuelLevel,
    String? reason,
  }) async {
    await _dio.post('/driver/fuel-requests', data: {
      'car_id': carId,
      'liters_requested': liters,
      'price_per_liter': pricePerLiter,
      'current_fuel_level': fuelLevel,
      'reason': reason,
    });
  }

  Future<Map<String, dynamic>> getTrips() async {
    final response = await _dio.get('/driver/trips');
    return response.data;
  }

  Future<Map<String, dynamic>> getComplaints() async {
    final response = await _dio.get('/driver/complaints');
    return response.data;
  }

  Future<void> createComplaint(String title, String description) async {
    await _dio.post('/driver/complaints', data: {
      'title': title,
      'description': description,
    });
  }

  Future<Map<String, dynamic>> getReports() async {
    final response = await _dio.get('/driver/reports');
    return response.data;
  }

  Future<Map<String, dynamic>> getProfile() async {
    final response = await _dio.get('/driver/profile');
    return response.data;
  }

  Future<void> updateProfile({required String name, String? phone, String? password}) async {
    await _dio.put('/driver/profile', data: {
      'name': name,
      if (phone != null && phone.isNotEmpty) 'phone': phone,
      if (password != null && password.isNotEmpty) 'password': password,
    });
  }

  Future<void> logout() async {
    try {
      await _dio.post('/driver/logout');
    } catch (_) {}
    setToken('');
  }
}

// Global instance for now
final apiService = ApiService();
