import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:driver_tracking/main.dart';
import 'package:driver_tracking/models/user_model.dart';
import 'package:driver_tracking/services/auth_service.dart';

void main() {
  TestWidgetsFlutterBinding.ensureInitialized();

  setUp(() {
    SharedPreferences.setMockInitialValues({});
  });

  group('UserModel Tests', () {
    test('UserModel.fromJson parses valid driver JSON correctly', () {
      final json = {
        'id': 101,
        'name': 'Alex Driver',
        'email': 'alex@logistics.com',
        'phone': '+1-555-4321',
        'license_number': 'DL-555123',
        'assigned_car_id': 999,
        'token': 'sanctum_token_abc123',
      };

      final user = UserModel.fromJson(json);

      expect(user.id, 101);
      expect(user.name, 'Alex Driver');
      expect(user.email, 'alex@logistics.com');
      expect(user.phone, '+1-555-4321');
      expect(user.licenseNumber, 'DL-555123');
      expect(user.assignedCarId, 999);
      expect(user.token, 'sanctum_token_abc123');
    });

    test('UserModel.toJson serializes back to Map format', () {
      const user = UserModel(
        id: 50,
        name: 'Jane Driver',
        email: 'jane@logistics.com',
        token: 'token_xyz',
      );

      final json = user.toJson();
      expect(json['id'], 50);
      expect(json['name'], 'Jane Driver');
      expect(json['token'], 'token_xyz');
    });
  });

  group('AuthService Tests', () {
    test('AuthService.login returns mock user in mock mode', () async {
      final user = await AuthService.login(
        email: 'driver@example.com',
        password: 'password',
        useMock: true,
      );

      expect(user.email, 'driver@example.com');
      expect(user.name, contains('Driver'));
      expect(user.token, isNotNull);
    });
  });

  group('Widget Tests', () {
    testWidgets('App loads Driver Portal screen', (WidgetTester tester) async {
      await tester.pumpWidget(const DriverApp());
      await tester.pumpAndSettle();

      expect(find.text('Sign in to your account'), findsOneWidget);
      expect(find.text('Login'), findsOneWidget);
      expect(find.text('Forgot password?'), findsOneWidget);
    });
  });
}
