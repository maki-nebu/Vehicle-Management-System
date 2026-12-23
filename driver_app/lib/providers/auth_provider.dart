import 'package:flutter/material.dart';
import '../models/driver_model.dart';
import '../services/auth_service.dart';
import '../services/api_service.dart';
import '../utils/constants.dart';

class AuthProvider with ChangeNotifier {
  final AuthService _authService;
  final ApiService _apiService;

  Driver? _currentDriver;
  bool _isLoading = false;
  bool _isLoggedIn = false;
  String? _errorMessage;

  AuthProvider({
    required AuthService authService,
    required ApiService apiService,
  }) : _authService = authService, _apiService = apiService {
    _initializeAuth();
  }

  // Getters
  Driver? get currentDriver => _currentDriver;
  bool get isLoading => _isLoading;
  bool get isLoggedIn => _isLoggedIn;
  String? get errorMessage => _errorMessage;
  bool get hasError => _errorMessage != null;

  // Initialize authentication state
  Future<void> _initializeAuth() async {
    _setLoading(true);
    try {
      _isLoggedIn = await _authService.isLoggedIn();
      if (_isLoggedIn) {
        _currentDriver = await _authService.getUserData();
        // Validate token is still good
        if (!(await _authService.isTokenValid())) {
          await logout();
        }
      }
    } catch (e) {
      _setError('Failed to initialize authentication: $e');
    } finally {
      _setLoading(false);
    }
  }

  // Login method
  Future<bool> login(String email, String password) async {
    _setLoading(true);
    _clearError();

    try {
      // Validate input
      if (email.isEmpty || password.isEmpty) {
        _setError('Email and password are required');
        return false;
      }

      if (!_isValidEmail(email)) {
        _setError('Please enter a valid email address');
        return false;
      }

      // Make API call
      final response = await _apiService.login(email, password);
      
      if (response.isSuccess) {
        final loginResponse = response.data!;
        
        // Store auth data
        await _authService.storeToken(loginResponse.token);
        await _authService.storeUserData(loginResponse.driver);
        
        // Update state
        _currentDriver = loginResponse.driver;
        _isLoggedIn = true;
        
        return true;
      } else {
        _setError(response.error ?? AppStrings.unknownError);
        return false;
      }
    } catch (e) {
      _setError('Login failed: $e');
      return false;
    } finally {
      _setLoading(false);
    }
  }

  // Logout method
  Future<void> logout() async {
    _setLoading(true);
    try {
      await _apiService.logout();
    } catch (e) {
      // Even if API logout fails, clear local data
      print('Logout API failed: $e');
    } finally {
      // Clear local state
      await _authService.clearAuthData();
      _currentDriver = null;
      _isLoggedIn = false;
      _clearError();
      _setLoading(false);
    }
  }

  // Update profile
  Future<bool> updateProfile(String name, String? phone, String? password) async {
    if (_currentDriver == null) return false;

    _setLoading(true);
    _clearError();

    try {
      final response = await _apiService.updateProfile(name, phone, password);
      
      if (response.isSuccess) {
        _currentDriver = response.data!;
        await _authService.updateUserData(_currentDriver!);
        return true;
      } else {
        _setError(response.error ?? 'Failed to update profile');
        return false;
      }
    } catch (e) {
      _setError('Update failed: $e');
      return false;
    } finally {
      _setLoading(false);
    }
  }

  // Refresh user data
  Future<void> refreshUserData() async {
    if (!_isLoggedIn) return;

    try {
      final response = await _apiService.getProfile();
      if (response.isSuccess) {
        _currentDriver = response.data!;
        await _authService.updateUserData(_currentDriver!);
        notifyListeners();
      }
    } catch (e) {
      print('Failed to refresh user data: $e');
    }
  }

  // Check if session is still valid
  Future<bool> validateSession() async {
    if (!_isLoggedIn) return false;
    
    try {
      final isValid = await _authService.isTokenValid();
      if (!isValid) {
        await logout();
        return false;
      }
      return true;
    } catch (e) {
      await logout();
      return false;
    }
  }

  // Helper methods
  void _setLoading(bool loading) {
    _isLoading = loading;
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

  bool _isValidEmail(String email) {
    return RegExp(r'^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$').hasMatch(email);
  }

  // Quick access methods
  String get driverName => _currentDriver?.name ?? 'Driver';
  String get driverEmail => _currentDriver?.email ?? '';
  String get driverInitials => _currentDriver?.initials ?? 'D';
  String get driverStatus => _currentDriver?.status ?? 'inactive';
  bool get isDriverActive => _currentDriver?.isActive ?? false;

  // Clear error manually
  void clearError() {
    _clearError();
  }

  // Force refresh authentication
  Future<void> forceRefreshAuth() async {
    await _initializeAuth();
  }
}