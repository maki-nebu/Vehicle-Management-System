import 'package:flutter/material.dart';
import 'package:flutter_localizations/flutter_localizations.dart';
import 'package:media_store_plus/media_store_plus.dart';
import 'models/user_model.dart';
import 'screens/dashboard_screen.dart';
import 'screens/login_screen.dart';
import 'screens/reset_password_screen.dart';
import 'services/auth_service.dart';
import 'services/api_service.dart';
import 'services/localization_service.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  
  // Initialize MediaStore for file downloads
  try {
    await MediaStore.ensureInitialized();
    // Set app folder to Downloads root
    MediaStore.appFolder = 'Downloads';
  } catch (e) {
    print('MediaStore init error: $e');
  }
  
  // Initialize API Service to load saved URL
  await ApiService.initialize();
  
  // Load saved language
  String savedLang = await LocalizationService.getSavedLanguage();
  await LocalizationService().load(savedLang);
  
  runApp(const Phoenix(child: DriverApp()));
}

// Phoenix widget for restarting the entire app
class Phoenix extends StatefulWidget {
  final Widget child;
  
  const Phoenix({Key? key, required this.child}) : super(key: key);

  static void rebirth(BuildContext context) {
    context.findAncestorStateOfType<_PhoenixState>()?.restartApp();
  }

  @override
  State<Phoenix> createState() => _PhoenixState();
}

class _PhoenixState extends State<Phoenix> {
  Key _key = UniqueKey();

  void restartApp() {
    setState(() {
      _key = UniqueKey();
    });
  }

  @override
  Widget build(BuildContext context) {
    return KeyedSubtree(
      key: _key,
      child: widget.child,
    );
  }
}

class DriverApp extends StatefulWidget {
  const DriverApp({Key? key}) : super(key: key);

  @override
  State<DriverApp> createState() => _DriverAppState();
}

class _DriverAppState extends State<DriverApp> {
  Locale _locale = const Locale('en');

  @override
  void initState() {
    super.initState();
    _loadSavedLanguage();
  }

  Future<void> _loadSavedLanguage() async {
    String savedLang = await LocalizationService.getSavedLanguage();
    if (mounted) {
      setState(() {
        _locale = Locale(savedLang);
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'VMS Driver - Vehicle Management',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(seedColor: Colors.blue),
        useMaterial3: true,
      ),
      locale: _locale,
      supportedLocales: const [
        Locale('en', ''), // English
        Locale('am', ''), // Amharic
      ],
      localizationsDelegates: const [
        AppLocalizationsDelegate(),
        GlobalMaterialLocalizations.delegate,
        GlobalWidgetsLocalizations.delegate,
        GlobalCupertinoLocalizations.delegate,
      ],
      home: const SplashSessionChecker(),
    );
  }
}

class SplashSessionChecker extends StatefulWidget {
  const SplashSessionChecker({super.key});

  @override
  State<SplashSessionChecker> createState() => _SplashSessionCheckerState();
}

class _SplashSessionCheckerState extends State<SplashSessionChecker> {
  @override
  void initState() {
    super.initState();
    _checkSavedSession();
  }

  void _checkSavedSession() async {
    // Check for saved login session
    final UserModel? savedUser = await AuthService.getCurrentUser();
    if (!mounted) return;

    if (savedUser != null) {
      // User is logged in - go to Dashboard
      Navigator.of(context).pushReplacement(
        MaterialPageRoute(
          builder: (_) => DashboardScreen(driver: savedUser),
        ),
      );
    } else {
      // User is not logged in - go to LoginScreen
      Navigator.of(context).pushReplacement(
        MaterialPageRoute(
          builder: (_) => const LoginScreen(),
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return const Scaffold(
      body: Center(
        child: CircularProgressIndicator(),
      ),
    );
  }
}
