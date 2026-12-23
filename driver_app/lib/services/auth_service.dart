import 'dart:convert';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../models/driver_model.dart';
import '../utils/constants.dart';

class AuthService {
  static const _storage = FlutterSecureStorage();

  // Get stored auth token
  Future<String?> getToken() async {
    try {
      return await _storage.read(key: AppConstants.authTokenKey);
    } catch (e) {
      print('Error getting token: $e');
      return null;
    }
  }

  // Store auth token securely
  Future<void> storeToken(String token) async {
    try {
      await _storage.write(key: AppConstants.authTokenKey, value: token);
    } catch (e) {
      print('Error storing token: $e');
    }
  }

  // Store user data
  Future<void> storeUserData(Driver driver) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString(AppConstants.userDataKey, jsonEncode(driver.toJson()));
      await prefs.setBool(AppConstants.isLoggedInKey, true);
    } catch (e) {
      print('Error storing user data: $e');
    }
  }

  // Get stored user data
  Future<Driver?> getUserData() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final userData = prefs.getString(AppConstants.userDataKey);
      if (userData != null) {
        return Driver.fromJson(jsonDecode(userData));
      }
    } catch (e) {
      print('Error getting user data: $e');
    }
    return null;
  }

  // Check if user is logged in
  Future<bool> isLoggedIn() async {
    try {
      final token = await getToken();
      final prefs = await SharedPreferences.getInstance();
      final isLoggedIn = prefs.getBool(AppConstants.isLoggedInKey) ?? false;
      return token != null && token.isNotEmpty && isLoggedIn;
    } catch (e) {
      print('Error checking login status: $e');
      return false;
    }
  }

  // Clear all stored authentication data
  Future<void> clearAuthData() async {
    try {
      await _storage.delete(key: AppConstants.authTokenKey);
      final prefs = await SharedPreferences.getInstance();
      await prefs.remove(AppConstants.userDataKey);
      await prefs.setBool(AppConstants.isLoggedInKey, false);
    } catch (e) {
      print('Error clearing auth data: $e');
    }
  }

  // Update stored user data
  Future<void> updateUserData(Driver driver) async {
    await storeUserData(driver);
  }

  // Get headers with auth token
  Future<Map<String, String>> getAuthHeaders() async {
    final token = await getToken();
    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      if (token != null) 'Authorization': 'Bearer $token',
    };
  }

  // Check if token is still valid
  Future<bool> isTokenValid() async {
    final token = await getToken();
    if (token == null || token.isEmpty) {
      return false;
    }

    try {
      // Try to decode the JWT token to check expiration
      final parts = token.split('.');
      if (parts.length != 3) {
        return false;
      }

      final payload = parts[1];
      final normalized = base64Url.normalize(payload);
      final decoded = utf8.decode(base64Url.decode(normalized));
      final payloadMap = json.decode(decoded);

      if (payloadMap['exp'] != null) {
        final expirationDate = DateTime.fromMillisecondsSinceEpoch(payloadMap['exp'] * 1000);
        return expirationDate.isAfter(DateTime.now());
      }

      // If no expiration date, assume token is valid
      return true;
    } catch (e) {
      // If we can't decode the token, assume it's invalid
      print('Error validating token: $e');
      return false;
    }
  }

  // Refresh authentication state
  Future<bool> refreshAuth() async {
    try {
      final isValid = await isTokenValid();
      if (!isValid) {
        await clearAuthData();
        return false;
      }
      return await isLoggedIn();
    } catch (e) {
      print('Error refreshing auth: $e');
      await clearAuthData();
      return false;
    }
  }

  // Get user profile info quickly
  Future<Map<String, String?>> getQuickUserInfo() async {
    try {
      final user = await getUserData();
      return {
        'name': user?.name,
        'email': user?.email,
        'phone': user?.phone,
        'company': user?.companyName,
        'status': user?.status,
      };
    } catch (e) {
      print('Error getting quick user info: $e');
      return {};
    }
  }
}