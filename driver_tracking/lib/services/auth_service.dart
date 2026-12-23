import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';
import '../models/user_model.dart';
import 'api_service.dart';

class AuthService {
  static const String _userPrefKey = 'auth_user_data';
  static const String _tokenPrefKey = 'auth_token';
  static const String _resetPasswordFlagKey = 'in_password_reset';
  static const String _resetPasswordEmailKey = 'reset_password_email';

  // Perform login (real API or mock fallback)
  static Future<UserModel> login({
    required String email,
    required String password,
    bool useMock = false,
  }) async {
    if (useMock) {
      // Simulate network latency for mock mode
      await Future.delayed(const Duration(seconds: 1));
      if (email == 'driver@example.com' && password == 'password') {
        final mockUser = UserModel(
          id: 1,
          name: 'John Doe (Driver)',
          email: 'driver@example.com',
          phone: '+1 555-0192',
          licenseNumber: 'DL-987654321',
          licenseCategory: 'public',
          licenseStage: 1,
          gender: 'Male',
          companyName: 'Test Company',
          available: true,
          assignedCarId: 104,
          token: 'mock_sanctum_token_897123',
        );
        await saveSession(mockUser);
        return mockUser;
      } else {
        throw Exception('Invalid credentials (Mock Mode: try driver@example.com / password)');
      }
    }

    final user = await ApiService.login(email: email, password: password);
    await saveSession(user);
    return user;
  }

  // Save session details to local storage
  static Future<void> saveSession(UserModel user) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(_userPrefKey, jsonEncode(user.toJson()));
    if (user.token != null) {
      await prefs.setString(_tokenPrefKey, user.token!);
    }
  }

  // Retrieve current logged-in driver session
  static Future<UserModel?> getCurrentUser() async {
    final prefs = await SharedPreferences.getInstance();
    final userJsonStr = prefs.getString(_userPrefKey);
    if (userJsonStr == null || userJsonStr.isEmpty) {
      return null;
    }

    try {
      final Map<String, dynamic> jsonMap = jsonDecode(userJsonStr);
      final token = prefs.getString(_tokenPrefKey);
      return UserModel.fromJson(jsonMap, token: token);
    } catch (_) {
      return null;
    }
  }

  // Clear session on logout
  static Future<void> logout() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove(_userPrefKey);
    await prefs.remove(_tokenPrefKey);
  }

  // Request password reset (mock or real API)
  static Future<Map<String, dynamic>> forgotPassword({
    required String email,
    bool useMock = false,
  }) async {
    if (useMock) {
      await Future.delayed(const Duration(seconds: 1));
      return {
        'success': true,
        'message': 'Mock Mode: Password reset verification code has been sent to $email.',
      };
    }
    return await ApiService.forgotPassword(email);
  }

  // Reset password using code (mock or real API)
  static Future<Map<String, dynamic>> resetPassword({
    required String email,
    required String code,
    required String newPassword,
    bool useMock = false,
  }) async {
    if (useMock) {
      await Future.delayed(const Duration(seconds: 1));
      return {
        'success': true,
        'message': 'Mock Mode: Password has been successfully updated.',
      };
    }
    return await ApiService.resetPassword(
      email: email,
      code: code,
      newPassword: newPassword,
    );
  }

  // Set flag that user is in password reset flow
  static Future<void> setPasswordResetFlag(String email) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setBool(_resetPasswordFlagKey, true);
    await prefs.setString(_resetPasswordEmailKey, email);
  }

  // Check if user is in password reset flow
  static Future<bool> isInPasswordReset() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getBool(_resetPasswordFlagKey) ?? false;
  }

  // Get the email from password reset flow
  static Future<String?> getPasswordResetEmail() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString(_resetPasswordEmailKey);
  }

  // Clear password reset flag when done
  static Future<void> clearPasswordResetFlag() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove(_resetPasswordFlagKey);
    await prefs.remove(_resetPasswordEmailKey);
  }
}
