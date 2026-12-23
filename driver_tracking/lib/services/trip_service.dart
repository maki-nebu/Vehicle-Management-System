import 'dart:convert';
import 'package:http/http.dart' as http;
import '../models/trip_model.dart';
import 'api_service.dart';

class TripService {
  // Get trips assigned to a specific driver
  static Future<List<TripModel>> getAssignedTrips(int driverId, {String? token}) async {
    final baseUrl = await ApiService.getBaseUrl();
    final Uri tripsUri = Uri.parse('$baseUrl/driver-trips/$driverId');

    try {
      final headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      };
      
      if (token != null) {
        headers['Authorization'] = 'Bearer $token';
      }

      final response = await http.get(
        tripsUri,
        headers: headers,
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final body = jsonDecode(response.body);
        
        List<dynamic> tripsData;
        if (body is List) {
          tripsData = body;
        } else if (body is Map && body.containsKey('trips')) {
          tripsData = body['trips'] as List;
        } else if (body is Map && body.containsKey('data')) {
          tripsData = body['data'] as List;
        } else {
          tripsData = [];
        }

        return tripsData.map((json) => TripModel.fromJson(json)).toList();
      } else {
        throw Exception('Failed to load trips: ${response.statusCode}');
      }
    } catch (e) {
      print('Error fetching trips: $e');
      rethrow;
    }
  }

  // Get pending trips only
  static Future<List<TripModel>> getPendingTrips(int driverId, {String? token}) async {
    final allTrips = await getAssignedTrips(driverId, token: token);
    return allTrips.where((trip) => trip.isPending).toList();
  }

  // Get active/started trips
  static Future<List<TripModel>> getActiveTrips(int driverId, {String? token}) async {
    final allTrips = await getAssignedTrips(driverId, token: token);
    return allTrips.where((trip) => trip.isStarted).toList();
  }

  // Get completed trips (trip history)
  static Future<List<TripModel>> getCompletedTrips(int driverId, {String? token}) async {
    final allTrips = await getAssignedTrips(driverId, token: token);
    return allTrips.where((trip) => trip.isCompleted).toList();
  }

  // Start a trip
  static Future<TripModel> startTrip(int tripId, {String? token}) async {
    final baseUrl = await ApiService.getBaseUrl();
    final Uri startTripUri = Uri.parse('$baseUrl/trips/$tripId/start');

    try {
      final headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      };
      
      if (token != null) {
        headers['Authorization'] = 'Bearer $token';
      }

      final response = await http.post(
        startTripUri,
        headers: headers,
        body: jsonEncode({
          'start_time': DateTime.now().toIso8601String(),
          'status': 'started',
        }),
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200 || response.statusCode == 201) {
        final body = jsonDecode(response.body);
        
        if (body is Map && body.containsKey('trip')) {
          return TripModel.fromJson(body['trip']);
        } else {
          return TripModel.fromJson(body);
        }
      } else {
        throw Exception('Failed to start trip: ${response.statusCode}');
      }
    } catch (e) {
      print('Error starting trip: $e');
      rethrow;
    }
  }

  // Complete a trip
  static Future<TripModel> completeTrip(int tripId, {
    required double? distanceKm,
    String? notes,
    String? token,
  }) async {
    final baseUrl = await ApiService.getBaseUrl();
    final Uri completeTripUri = Uri.parse('$baseUrl/trips/$tripId/complete');

    try {
      final headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      };
      
      if (token != null) {
        headers['Authorization'] = 'Bearer $token';
      }

      final response = await http.post(
        completeTripUri,
        headers: headers,
        body: jsonEncode({
          'end_time': DateTime.now().toIso8601String(),
          'status': 'completed',
          'distance_km': distanceKm,
          'notes': notes,
        }),
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200 || response.statusCode == 201) {
        final body = jsonDecode(response.body);
        
        if (body is Map && body.containsKey('trip')) {
          return TripModel.fromJson(body['trip']);
        } else {
          return TripModel.fromJson(body);
        }
      } else {
        throw Exception('Failed to complete trip: ${response.statusCode}');
      }
    } catch (e) {
      print('Error completing trip: $e');
      rethrow;
    }
  }

  // Get single trip details
  static Future<TripModel> getTripById(int tripId, {String? token}) async {
    final baseUrl = await ApiService.getBaseUrl();
    final Uri tripUri = Uri.parse('$baseUrl/trips/$tripId');

    try {
      final headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      };
      
      if (token != null) {
        headers['Authorization'] = 'Bearer $token';
      }

      final response = await http.get(
        tripUri,
        headers: headers,
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final body = jsonDecode(response.body);
        
        if (body is Map && body.containsKey('trip')) {
          return TripModel.fromJson(body['trip']);
        } else {
          return TripModel.fromJson(body);
        }
      } else {
        throw Exception('Failed to load trip: ${response.statusCode}');
      }
    } catch (e) {
      print('Error fetching trip: $e');
      rethrow;
    }
  }
}
