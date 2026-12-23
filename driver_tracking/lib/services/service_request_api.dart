import 'dart:convert';
import 'package:http/http.dart' as http;
import 'api_service.dart';

class ServiceRequestApi {
  /// Submit a vehicle service request
  static Future<Map<String, dynamic>> submitServiceRequest(Map<String, dynamic> data) async {
    try {
      final response = await http.post(
        Uri.parse('${ApiService.baseUrl}/service-requests'),
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: json.encode(data),
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200 || response.statusCode == 201) {
        return json.decode(response.body);
      } else {
        throw Exception('Failed to submit service request: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Error submitting service request: $e');
    }
  }

  /// Get all service requests for a driver
  static Future<List<Map<String, dynamic>>> getServiceRequests(int driverId) async {
    try {
      final response = await http.get(
        Uri.parse('${ApiService.baseUrl}/drivers/$driverId/service-requests'),
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final List<dynamic> data = json.decode(response.body);
        return data.map((item) => item as Map<String, dynamic>).toList();
      } else {
        throw Exception('Failed to load service requests: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Error loading service requests: $e');
    }
  }

  /// Submit an accident report
  static Future<Map<String, dynamic>> submitAccidentReport(Map<String, dynamic> data) async {
    try {
      final response = await http.post(
        Uri.parse('${ApiService.baseUrl}/accident-reports'),
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: json.encode(data),
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200 || response.statusCode == 201) {
        return json.decode(response.body);
      } else {
        throw Exception('Failed to submit accident report: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Error submitting accident report: $e');
    }
  }

  /// Get all accident reports for a driver
  static Future<List<Map<String, dynamic>>> getAccidentReports(int driverId) async {
    try {
      final response = await http.get(
        Uri.parse('${ApiService.baseUrl}/drivers/$driverId/accident-reports'),
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final List<dynamic> data = json.decode(response.body);
        return data.map((item) => item as Map<String, dynamic>).toList();
      } else {
        throw Exception('Failed to load accident reports: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Error loading accident reports: $e');
    }
  }

  /// Upload a photo
  static Future<String> uploadPhoto(String filePath, String type) async {
    try {
      var request = http.MultipartRequest(
        'POST',
        Uri.parse('${ApiService.baseUrl}/upload-photo'),
      );

      request.fields['type'] = type; // 'service_request' or 'accident_report'
      request.files.add(await http.MultipartFile.fromPath('photo', filePath));

      var response = await request.send().timeout(const Duration(seconds: 30));
      
      if (response.statusCode == 200 || response.statusCode == 201) {
        final responseData = await response.stream.bytesToString();
        final jsonData = json.decode(responseData);
        return jsonData['data']['url'];
      } else {
        throw Exception('Failed to upload photo: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Error uploading photo: $e');
    }
  }

  /// Get maintenance history for a driver's vehicle
  static Future<List<Map<String, dynamic>>> getMaintenanceHistory(int driverId) async {
    try {
      final response = await http.get(
        Uri.parse('${ApiService.baseUrl}/drivers/$driverId/maintenance-history'),
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final List<dynamic> data = json.decode(response.body);
        return data.map((item) => item as Map<String, dynamic>).toList();
      } else {
        throw Exception('Failed to load maintenance history: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Error loading maintenance history: $e');
    }
  }
}
