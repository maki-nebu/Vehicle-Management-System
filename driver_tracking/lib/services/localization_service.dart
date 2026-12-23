import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:shared_preferences/shared_preferences.dart';

class LocalizationService {
  static final LocalizationService _instance = LocalizationService._internal();
  factory LocalizationService() => _instance;
  LocalizationService._internal();

  Map<String, String> _localizedStrings = {};
  String _currentLanguage = 'en';

  String get currentLanguage => _currentLanguage;

  Future<void> load(String languageCode) async {
    _currentLanguage = languageCode;
    String jsonString = await rootBundle.loadString('assets/languages/$languageCode.json');
    Map<String, dynamic> jsonMap = json.decode(jsonString);
    _localizedStrings = jsonMap.map((key, value) => MapEntry(key, value.toString()));
    
    // Save to preferences
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('language_code', languageCode);
  }

  String translate(String key) {
    return _localizedStrings[key] ?? key;
  }

  static Future<String> getSavedLanguage() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('language_code') ?? 'en';
  }
  
  // Method to change language and restart app
  static Future<void> changeLanguage(BuildContext context, String languageCode) async {
    await LocalizationService().load(languageCode);
    // Restart the app by popping everything and rebuilding
    if (context.mounted) {
      // Use Phoenix pattern - rebuild MaterialApp
      final navigator = Navigator.of(context);
      navigator.popUntil((route) => route.isFirst);
      
      // Force rebuild by popping to root with replacement
      await Future.delayed(const Duration(milliseconds: 100));
      if (context.mounted) {
        navigator.pushReplacementNamed('/');
      }
    }
  }
}

class AppLocalizations {
  final LocalizationService _localizationService = LocalizationService();

  AppLocalizations(Locale locale) {
    _localizationService.load(locale.languageCode);
  }

  static AppLocalizations? of(BuildContext context) {
    return Localizations.of<AppLocalizations>(context, AppLocalizations);
  }

  String translate(String key) => _localizationService.translate(key);
  
  String get currentLanguage => _localizationService.currentLanguage;
}

class AppLocalizationsDelegate extends LocalizationsDelegate<AppLocalizations> {
  const AppLocalizationsDelegate();

  @override
  bool isSupported(Locale locale) => ['en', 'am'].contains(locale.languageCode);

  @override
  Future<AppLocalizations> load(Locale locale) async {
    AppLocalizations localizations = AppLocalizations(locale);
    await LocalizationService().load(locale.languageCode);
    return localizations;
  }

  @override
  bool shouldReload(AppLocalizationsDelegate old) => false;
}

// Extension for easy translation
extension TranslateExtension on String {
  String tr(BuildContext context) {
    return AppLocalizations.of(context)?.translate(this) ?? this;
  }
}
