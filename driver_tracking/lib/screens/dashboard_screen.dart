import 'package:flutter/material.dart';
import 'dart:async';
import '../models/user_model.dart';
import '../services/api_service.dart';
import '../services/auth_service.dart';
import '../services/localization_service.dart';
import '../widgets/language_selector.dart';
import 'assigned_work_screen.dart';
import 'request_fuel_screen.dart';
import 'fuel_requests_screen.dart';
import 'trip_history_screen.dart';
import 'profile_screen.dart';
import 'complaint_list_screen.dart';
import 'login_screen.dart';
import 'notifications_screen.dart';
import 'service_request_screen.dart';
import 'vehicle_service_request_screen.dart';
import 'accident_screen.dart';
import 'package:pie_chart/pie_chart.dart';

const Color _kDarkBg = Color(0xFF0F172A);
const Color _kLightBg = Color(0xFFF5F6F8);
const Color _kCard = Colors.white;
const Color _kTextDark = Color(0xFF111827);
const Color _kTextMid = Color(0xFF6B7280);
const Color _kLightBlue = Color(0xFFE0E7FF);

class DashboardScreen extends StatefulWidget {
  final UserModel driver;
  const DashboardScreen({super.key, required this.driver});

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> with TickerProviderStateMixin {
  bool _isLoadingStats = true;
  Map<String, dynamic> _stats = {};
  int _selectedNavIndex = 0;
  int _currentCarouselIndex = 0;
  late Timer _carouselTimer;
  late AnimationController _fadeController;
  late AnimationController _slideController;
  late Animation<double> _fadeAnimation;
  late Animation<Offset> _slideAnimation;
  late AnimationController _notificationPulseController;
  late Animation<double> _notificationPulseAnimation;
  bool _hasNewNotifications = true; // Track if there are new notifications

  final List<Map<String, String>> _carouselItems = [
    {
      'titleKey': 'safe_driving',
      'subtitleKey': 'be_responsible',
      'descriptionKey': 'follow_traffic_rules',
      'image': 'assets/images/360_F_1121629863_FF3ljkJxud7Qq07oVeX9uv72tgZcPycU.jpg',
    },
    {
      'titleKey': 'on_time',
      'subtitleKey': 'stay_punctual',
      'descriptionKey': 'complete_routes',
      'image': 'assets/images/Screenshot 2026-10-22 020607.png',
    },
    {
      'titleKey': 'drive_better',
      'subtitleKey': 'be_smarter',
      'descriptionKey': 'track_performance',
      'image': 'assets/images/er.jpg',
    },
  ];

  @override
  void initState() {
    super.initState();
    _loadStats();
    _initializeAnimations();
    _startCarouselTimer();
  }

  void _initializeAnimations() {
    _fadeController = AnimationController(
      duration: const Duration(milliseconds: 800),
      vsync: this,
    );
    _slideController = AnimationController(
      duration: const Duration(milliseconds: 600),
      vsync: this,
    );
    
    _fadeAnimation = Tween<double>(begin: 0, end: 1).animate(
      CurvedAnimation(parent: _fadeController, curve: Curves.easeInOut),
    );
    _slideAnimation = Tween<Offset>(begin: const Offset(0.3, 0), end: Offset.zero).animate(
      CurvedAnimation(parent: _slideController, curve: Curves.easeOutCubic),
    );
    
    // Notification pulse animation
    _notificationPulseController = AnimationController(
      duration: const Duration(milliseconds: 1500),
      vsync: this,
    )..repeat(reverse: true);
    
    _notificationPulseAnimation = Tween<double>(begin: 1.0, end: 1.4).animate(
      CurvedAnimation(
        parent: _notificationPulseController,
        curve: Curves.easeInOut,
      ),
    );
    
    _fadeController.forward();
    _slideController.forward();
  }

  void _startCarouselTimer() {
    _carouselTimer = Timer.periodic(const Duration(seconds: 3), (timer) {
      if (mounted) {
        setState(() {
          _currentCarouselIndex = (_currentCarouselIndex + 1) % _carouselItems.length;
        });
        // Reset animations for new slide
        _fadeController.reset();
        _slideController.reset();
        _fadeController.forward();
        _slideController.forward();
      }
    });
  }

  @override
  void dispose() {
    _carouselTimer.cancel();
    _fadeController.dispose();
    _slideController.dispose();
    _notificationPulseController.dispose();
    super.dispose();
  }

  void _loadStats() async {
    try {
      final stats = await ApiService.getDashboardStats(widget.driver.id);
      if (mounted) {
        setState(() {
          _stats = stats;
          _isLoadingStats = false;
        });
      }
    } catch (e) {
      if (mounted) setState(() => _isLoadingStats = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: _kLightBg,
      drawer: _buildDrawer(),
      body: SafeArea(
        child: Column(
          children: [
            // HEADER
            Container(
              color: _kCard,
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  // Menu button
                  Builder(
                    builder: (context) => GestureDetector(
                      onTap: () => Scaffold.of(context).openDrawer(),
                      child: Container(
                        width: 44,
                        height: 44,
                        decoration: BoxDecoration(
                          color: _kLightBlue,
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: const Center(
                          child: Icon(Icons.menu_rounded, color: _kDarkBg, size: 24),
                        ),
                      ),
                    ),
                  ),
                  // Right side: Language + Notification + Profile
                  Row(
                    children: [
                      // Language selector button
                      GestureDetector(
                        onTap: () {
                          showModalBottomSheet(
                            context: context,
                            backgroundColor: Colors.transparent,
                            builder: (context) => LanguageSelector(
                              onLanguageChanged: () {
                                setState(() {}); // Refresh UI after language change
                              },
                            ),
                          );
                        },
                        child: Container(
                          width: 44,
                          height: 44,
                          decoration: BoxDecoration(
                            color: _kLightBlue,
                            borderRadius: BorderRadius.circular(12),
                          ),
                          child: const Center(
                            child: Icon(Icons.language_rounded, color: _kDarkBg, size: 22),
                          ),
                        ),
                      ),
                      const SizedBox(width: 12),
                      // Notification bell - Dark background with animated badge
                      GestureDetector(
                        onTap: () {
                          setState(() {
                            _hasNewNotifications = false; // Mark as read when opened
                          });
                          Navigator.push(
                            context,
                            MaterialPageRoute(
                              builder: (_) => NotificationsScreen(driver: widget.driver),
                            ),
                          );
                        },
                        child: Container(
                          width: 44,
                          height: 44,
                          decoration: BoxDecoration(
                            color: _kDarkBg,
                            borderRadius: BorderRadius.circular(12),
                          ),
                          child: Stack(
                            children: [
                              const Center(
                                child: Icon(Icons.notifications_rounded, color: Colors.white, size: 22),
                              ),
                              // Animated notification badge - only shows if there are new notifications
                              if (_hasNewNotifications)
                                Positioned(
                                  top: 8,
                                  right: 8,
                                  child: AnimatedBuilder(
                                    animation: _notificationPulseAnimation,
                                    builder: (context, child) {
                                      return Transform.scale(
                                        scale: _notificationPulseAnimation.value,
                                        child: Container(
                                          width: 8,
                                          height: 8,
                                          decoration: BoxDecoration(
                                            color: const Color(0xFFEF4444),
                                            shape: BoxShape.circle,
                                            border: Border.all(color: _kCard, width: 1.5),
                                            boxShadow: [
                                              BoxShadow(
                                                color: const Color(0xFFEF4444).withOpacity(0.6),
                                                blurRadius: 8 * _notificationPulseAnimation.value,
                                                spreadRadius: 2 * (_notificationPulseAnimation.value - 1),
                                              ),
                                            ],
                                          ),
                                        ),
                                      );
                                    },
                                  ),
                                ),
                            ],
                          ),
                        ),
                      ),
                      const SizedBox(width: 12),
                      // Profile image with photo support - Clickable to navigate to profile
                      GestureDetector(
                        onTap: () {
                          Navigator.push(context, MaterialPageRoute(builder: (_) => ProfileScreen(driver: widget.driver)));
                        },
                        child: Container(
                          width: 44,
                          height: 44,
                          decoration: BoxDecoration(
                            shape: BoxShape.circle,
                            color: _kLightBlue,
                            border: Border.all(color: _kLightBlue, width: 2),
                          ),
                          child: ClipOval(
                            child: widget.driver.profilePhoto != null && widget.driver.profilePhoto!.isNotEmpty
                                ? Image.network(
                                    widget.driver.profilePhoto!,
                                    fit: BoxFit.cover,
                                    errorBuilder: (context, error, stackTrace) {
                                      return Center(
                                        child: Text(
                                          widget.driver.name[0].toUpperCase(),
                                          style: const TextStyle(
                                            fontSize: 18,
                                            fontWeight: FontWeight.bold,
                                            color: _kDarkBg,
                                          ),
                                        ),
                                      );
                                    },
                                  )
                                : Center(
                                    child: Text(
                                      widget.driver.name[0].toUpperCase(),
                                      style: const TextStyle(
                                        fontSize: 18,
                                        fontWeight: FontWeight.bold,
                                        color: _kDarkBg,
                                      ),
                                    ),
                                  ),
                          ),
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
            // MAIN CONTENT
            Expanded(
              child: SingleChildScrollView(
                child: Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      // DARK CARD - Your Next Trip (Carousel Style with Full Background)
                      Container(
                        width: double.infinity,
                        height: 200,
                        decoration: BoxDecoration(
                          borderRadius: BorderRadius.circular(28),
                          boxShadow: [
                            BoxShadow(
                              color: Colors.black.withValues(alpha: 0.2),
                              blurRadius: 20,
                              offset: const Offset(0, 8),
                            ),
                          ],
                        ),
                        child: Stack(
                          children: [
                            // Full background image
                            Container(
                              decoration: BoxDecoration(
                                borderRadius: BorderRadius.circular(28),
                                image: DecorationImage(
                                  image: AssetImage(_carouselItems[_currentCarouselIndex]['image']!),
                                  fit: BoxFit.cover,
                                ),
                              ),
                            ),
                            // Dark overlay gradient
                            Container(
                              decoration: BoxDecoration(
                                borderRadius: BorderRadius.circular(28),
                                gradient: LinearGradient(
                                  begin: Alignment.topLeft,
                                  end: Alignment.bottomRight,
                                  colors: [
                                    _kDarkBg.withValues(alpha: 0.7),
                                    _kDarkBg.withValues(alpha: 0.5),
                                  ],
                                ),
                              ),
                            ),
                            // Content with animations
                            FadeTransition(
                              opacity: _fadeAnimation,
                              child: SlideTransition(
                                position: _slideAnimation,
                                child: Padding(
                                  padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
                                  child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                    children: [
                                      // Top section - Greeting with name and phone
                                      Column(
                                        crossAxisAlignment: CrossAxisAlignment.start,
                                        children: [
                                          Row(
                                            children: [
                                              Text(
                                                '${'good_morning'.tr(context)}, ',
                                                style: TextStyle(
                                                  color: Colors.white.withValues(alpha: 0.75),
                                                  fontSize: 14,
                                                  fontWeight: FontWeight.w400,
                                                  letterSpacing: 0.3,
                                                ),
                                              ),
                                              ShaderMask(
                                                shaderCallback: (bounds) => LinearGradient(
                                                  colors: [Color(0xFFFFD700), Colors.white],
                                                  begin: Alignment.topLeft,
                                                  end: Alignment.bottomRight,
                                                ).createShader(bounds),
                                                child: Text(
                                                  widget.driver.name,
                                                  style: const TextStyle(
                                                    color: Colors.white,
                                                    fontSize: 14,
                                                    fontWeight: FontWeight.w800,
                                                    letterSpacing: -0.3,
                                                  ),
                                                ),
                                              ),
                                            ],
                                          ),
                                          const SizedBox(height: 6),
                                          Row(
                                            children: [
                                              Icon(Icons.phone_rounded, color: Colors.white.withOpacity(0.6), size: 12),
                                              const SizedBox(width: 6),
                                              Text(
                                                widget.driver.phone ?? 'N/A',
                                                style: TextStyle(
                                                  color: Colors.white.withOpacity(0.7),
                                                  fontSize: 12,
                                                  fontWeight: FontWeight.w500,
                                                ),
                                              ),
                                            ],
                                          ),
                                        ],
                                      ),
                                      // Middle section - Main message
                                      Column(
                                        crossAxisAlignment: CrossAxisAlignment.start,
                                        children: [
                                          ShaderMask(
                                            shaderCallback: (bounds) => LinearGradient(
                                              colors: [Color(0xFFFFD700), Colors.white],
                                              begin: Alignment.topLeft,
                                              end: Alignment.bottomRight,
                                            ).createShader(bounds),
                                            child: Text(
                                              _carouselItems[_currentCarouselIndex]['titleKey']!.tr(context),
                                              style: const TextStyle(
                                                color: Colors.white,
                                                fontSize: 22,
                                                fontWeight: FontWeight.w900,
                                                height: 1.05,
                                                letterSpacing: -0.6,
                                              ),
                                            ),
                                          ),
                                          const SizedBox(height: 1),
                                          Text(
                                            _carouselItems[_currentCarouselIndex]['subtitleKey']!.tr(context),
                                            style: TextStyle(
                                              color: Colors.white.withValues(alpha: 0.85),
                                              fontSize: 13,
                                              fontWeight: FontWeight.w600,
                                              letterSpacing: 0.2,
                                            ),
                                          ),
                                          const SizedBox(height: 4),
                                          Text(
                                            _carouselItems[_currentCarouselIndex]['descriptionKey']!.tr(context),
                                            style: TextStyle(
                                              color: Colors.white.withValues(alpha: 0.7),
                                              fontSize: 10,
                                              fontWeight: FontWeight.w400,
                                              letterSpacing: 0.1,
                                            ),
                                          ),
                                        ],
                                      ),
                                      // Bottom section - Indicators only
                                      Row(
                                        children: List.generate(
                                          _carouselItems.length,
                                          (index) => AnimatedContainer(
                                            duration: const Duration(milliseconds: 400),
                                            width: index == _currentCarouselIndex ? 20 : 5,
                                            height: 5,
                                            margin: const EdgeInsets.only(right: 5),
                                            decoration: BoxDecoration(
                                              shape: BoxShape.circle,
                                              color: index == _currentCarouselIndex
                                                  ? const Color(0xFFFFD700)
                                                  : Colors.white.withValues(alpha: 0.4),
                                              boxShadow: index == _currentCarouselIndex
                                                  ? [
                                                      BoxShadow(
                                                        color: const Color(0xFFFFD700).withValues(alpha: 0.4),
                                                        blurRadius: 8,
                                                      ),
                                                    ]
                                                  : [],
                                            ),
                                          ),
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              ),
                            ),
                          ],
                        ),
                      ),
                      const SizedBox(height: 24),
                      // QUICK ACCESS
                      Text(
                        'quick_access'.tr(context),
                        style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w600, color: _kTextDark),
                      ),
                      const SizedBox(height: 16),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          _buildQuickButton(
                            Icons.assignment_rounded,
                            'assigned_work'.tr(context),
                            () => Navigator.push(context, MaterialPageRoute(builder: (_) => AssignedWorkScreen(driver: widget.driver))),
                          ),
                          _buildQuickButton(
                            Icons.local_gas_station_rounded,
                            'fuel_request'.tr(context),
                            () => Navigator.push(context, MaterialPageRoute(builder: (_) => RequestFuelScreen(driver: widget.driver))),
                          ),
                          _buildQuickButton(
                            Icons.receipt_long_rounded,
                            'my_fuel_requests'.tr(context),
                            () => Navigator.push(context, MaterialPageRoute(builder: (_) => FuelRequestsScreen(driver: widget.driver))),
                          ),
                          _buildQuickButton(
                            Icons.history_rounded,
                            'trip_history'.tr(context),
                            () => Navigator.push(context, MaterialPageRoute(builder: (_) => TripHistoryScreen(driver: widget.driver))),
                          ),
                        ],
                      ),
                      const SizedBox(height: 24),
                      // TRIP OVERVIEW CARD
                      Container(
                        width: double.infinity,
                        padding: const EdgeInsets.all(16),
                        decoration: BoxDecoration(
                          color: _kLightBlue,
                          borderRadius: BorderRadius.circular(24),
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                Text(
                                  'trip_overview'.tr(context),
                                  style: const TextStyle(
                                    fontSize: 14,
                                    fontWeight: FontWeight.w600,
                                    color: _kTextDark,
                                  ),
                                ),
                                Row(
                                  children: [
                                    Text(
                                      'this_week'.tr(context),
                                      style: TextStyle(
                                        fontSize: 11,
                                        fontWeight: FontWeight.w500,
                                        color: _kTextMid,
                                      ),
                                    ),
                                    IconButton(
                                      onPressed: _isLoadingStats ? null : _loadStats,
                                      padding: EdgeInsets.zero,
                                      constraints: const BoxConstraints(),
                                      icon: _isLoadingStats
                                          ? const SizedBox(
                                              width: 14,
                                              height: 14,
                                              child: CircularProgressIndicator(strokeWidth: 2),
                                            )
                                          : Icon(
                                              Icons.refresh,
                                              size: 16,
                                              color: _kTextMid,
                                            ),
                                    ),
                                  ],
                                ),
                              ],
                            ),
                            const SizedBox(height: 18),
                            _isLoadingStats
                                ? const Center(
                                    child: Padding(
                                      padding: EdgeInsets.symmetric(vertical: 20),
                                      child: CircularProgressIndicator(),
                                    ),
                                  )
                                : Row(
                                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                    children: [
                                      _buildStatColumn('assigned'.tr(context), _stats['assigned_trips']?.toString() ?? '0'),
                                      _buildStatColumn('active'.tr(context), _stats['active_routes']?.toString() ?? '0'),
                                      _buildStatColumn('completed'.tr(context), _stats['completed_trips']?.toString() ?? '0'),
                                    ],
                                  ),
                          ],
                        ),
                      ),
                      const SizedBox(height: 24),
                      // PROMOTIONAL CARDS WITH AI IMAGES
                      Row(
                        children: [
                          Expanded(
                            child: Container(
                              height: 140,
                              decoration: BoxDecoration(
                                borderRadius: BorderRadius.circular(20),
                                image: DecorationImage(
                                  image: NetworkImage(
                                    'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=400&h=200&fit=crop',
                                  ),
                                  fit: BoxFit.cover,
                                ),
                              ),
                              child: Container(
                                decoration: BoxDecoration(
                                  borderRadius: BorderRadius.circular(20),
                                  gradient: LinearGradient(
                                    begin: Alignment.topLeft,
                                    end: Alignment.bottomRight,
                                    colors: [
                                      Colors.black.withValues(alpha: 0.4),
                                      Colors.black.withValues(alpha: 0.6),
                                    ],
                                  ),
                                ),
                                child: Padding(
                                  padding: const EdgeInsets.all(12),
                                  child: Column(
                                    mainAxisAlignment: MainAxisAlignment.end,
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        'Safe Drive',
                                        style: TextStyle(
                                          color: Colors.white,
                                          fontSize: 14,
                                          fontWeight: FontWeight.bold,
                                          letterSpacing: 0.3,
                                        ),
                                      ),
                                      const SizedBox(height: 4),
                                      Text(
                                        'Premium Tips',
                                        style: TextStyle(
                                          color: Colors.white.withValues(alpha: 0.8),
                                          fontSize: 11,
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              ),
                            ),
                          ),
                          const SizedBox(width: 12),
                          Expanded(
                            child: Container(
                              height: 140,
                              decoration: BoxDecoration(
                                borderRadius: BorderRadius.circular(20),
                                image: DecorationImage(
                                  image: NetworkImage(
                                    'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=200&fit=crop',
                                  ),
                                  fit: BoxFit.cover,
                                ),
                              ),
                              child: Container(
                                decoration: BoxDecoration(
                                  borderRadius: BorderRadius.circular(20),
                                  gradient: LinearGradient(
                                    begin: Alignment.topLeft,
                                    end: Alignment.bottomRight,
                                    colors: [
                                      Colors.black.withValues(alpha: 0.4),
                                      Colors.black.withValues(alpha: 0.6),
                                    ],
                                  ),
                                ),
                                child: Padding(
                                  padding: const EdgeInsets.all(12),
                                  child: Column(
                                    mainAxisAlignment: MainAxisAlignment.end,
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        'Eco Drive',
                                        style: TextStyle(
                                          color: Colors.white,
                                          fontSize: 14,
                                          fontWeight: FontWeight.bold,
                                          letterSpacing: 0.3,
                                        ),
                                      ),
                                      const SizedBox(height: 4),
                                      Text(
                                        'Save Fuel',
                                        style: TextStyle(
                                          color: Colors.white.withValues(alpha: 0.8),
                                          fontSize: 11,
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              ),
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 24),
                      // PIE CHART - Trip Statistics
                      Container(
                        width: double.infinity,
                        padding: const EdgeInsets.all(16),
                        decoration: BoxDecoration(
                          color: _kCard,
                          borderRadius: BorderRadius.circular(24),
                          boxShadow: [
                            BoxShadow(
                              color: Colors.black.withValues(alpha: 0.08),
                              blurRadius: 12,
                              offset: const Offset(0, 4),
                            ),
                          ],
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text(
                              'Trip Performance',
                              style: TextStyle(
                                fontSize: 14,
                                fontWeight: FontWeight.w600,
                                color: _kTextDark,
                              ),
                            ),
                            const SizedBox(height: 16),
                            PieChart(
                              dataMap: {
                                "Completed": (_stats['completed_trips'] ?? 0).toDouble(),
                                "Active": (_stats['active_routes'] ?? 0).toDouble(),
                                "Assigned": (_stats['assigned_trips'] ?? 0).toDouble(),
                              },
                              animationDuration: const Duration(milliseconds: 800),
                              chartLegendSpacing: 32,
                              chartRadius: MediaQuery.of(context).size.width / 3.2,
                              colorList: const [
                                Color(0xFF10B981),
                                Color(0xFFF59E0B),
                                Color(0xFFEF4444),
                              ],
                              legendOptions: const LegendOptions(
                                showLegendsInRow: false,
                                legendPosition: LegendPosition.right,
                                showLegends: true,
                              ),
                              chartValuesOptions: const ChartValuesOptions(
                                showChartValuesInPercentage: true,
                              ),
                            ),
                          ],
                        ),
                      ),
                      const SizedBox(height: 32),
                    ],
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildQuickButton(IconData icon, String label, VoidCallback onTap) {
    return GestureDetector(
      onTap: onTap,
      child: Column(
        children: [
          Container(
            width: 60,
            height: 60,
            decoration: BoxDecoration(
              color: _kLightBlue,
              borderRadius: BorderRadius.circular(16),
            ),
            child: Center(
              child: Icon(icon, color: _kDarkBg, size: 28),
            ),
          ),
          const SizedBox(height: 10),
          SizedBox(
            width: 70,
            child: Text(
              label,
              textAlign: TextAlign.center,
              style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w600, color: _kTextDark, height: 1.2),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildBottomNavItem(IconData icon, String label, int index, bool isSelected) {
    return GestureDetector(
      onTap: () {
        setState(() => _selectedNavIndex = index);
        // Navigate based on index
        switch (index) {
          case 0:
            // Home - stay on dashboard
            break;
          case 1:
            // Schedule
            ScaffoldMessenger.of(context).showSnackBar(
              const SnackBar(content: Text('Schedule feature coming soon'), duration: Duration(seconds: 1)),
            );
            break;
          case 2:
            // Messages
            ScaffoldMessenger.of(context).showSnackBar(
              const SnackBar(content: Text('Messages feature coming soon'), duration: Duration(seconds: 1)),
            );
            break;
          case 3:
            // Profile
            ScaffoldMessenger.of(context).showSnackBar(
              const SnackBar(content: Text('Profile feature coming soon'), duration: Duration(seconds: 1)),
            );
            break;
        }
      },
      child: isSelected
          ? Container(
              padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
              decoration: BoxDecoration(
                color: _kDarkBg,
                borderRadius: BorderRadius.circular(20),
              ),
              child: Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Icon(icon, color: Colors.white, size: 20),
                  const SizedBox(width: 8),
                  Text(
                    label,
                    style: const TextStyle(fontSize: 12, color: Colors.white, fontWeight: FontWeight.w600),
                  ),
                ],
              ),
            )
          : Icon(icon, color: _kTextMid, size: 22),
    );
  }

  Widget _buildStatColumn(String label, String value) {
    return Column(
      children: [
        Text(
          value,
          style: const TextStyle(
            fontSize: 20,
            fontWeight: FontWeight.bold,
            color: _kDarkBg,
          ),
        ),
        const SizedBox(height: 4),
        Text(
          label,
          style: const TextStyle(
            fontSize: 12,
            fontWeight: FontWeight.w500,
            color: _kTextMid,
          ),
        ),
      ],
    );
  }

  Widget _buildDrawer() {
    return Drawer(
      child: Container(
        color: _kLightBg,
        child: Stack(
          children: [
            // Main content column
            Column(
              children: [
                // CURVED DARK HEADER SECTION - Full width background
                ClipPath(
                  clipper: CurvedHeaderClipper(),
                  child: Container(
                    width: double.infinity,
                    decoration: const BoxDecoration(
                      color: _kDarkBg,
                    ),
                    padding: const EdgeInsets.fromLTRB(0, 16, 0, 50),
                    child: SafeArea(
                      bottom: false,
                      child: Padding(
                        padding: const EdgeInsets.symmetric(horizontal: 16),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                // Profile info - Photo and text side by side
                                Expanded(
                                  child: Row(
                                    children: [
                                      // Profile avatar with online indicator
                                      Stack(
                                        children: [
                                          Container(
                                            width: 70,
                                            height: 70,
                                            decoration: BoxDecoration(
                                              shape: BoxShape.circle,
                                              border: Border.all(color: Colors.white, width: 3),
                                              color: _kLightBlue,
                                            ),
                                            child: ClipOval(
                                              child: Image.network(
                                                widget.driver.profilePhotoUrl!,
                                                fit: BoxFit.cover,
                                                errorBuilder: (context, error, stackTrace) {
                                                  return Center(
                                                    child: Text(
                                                      widget.driver.name[0].toUpperCase(),
                                                      style: const TextStyle(
                                                        fontSize: 24,
                                                        fontWeight: FontWeight.bold,
                                                        color: _kDarkBg,
                                                      ),
                                                    ),
                                                  );
                                                },
                                              ),
                                            ),
                                          ),
                                          // Green online indicator
                                          Positioned(
                                            bottom: 0,
                                            right: 0,
                                            child: Container(
                                              width: 16,
                                              height: 16,
                                              decoration: BoxDecoration(
                                                shape: BoxShape.circle,
                                                color: const Color(0xFF10B981),
                                                border: Border.all(color: Colors.white, width: 2),
                                              ),
                                            ),
                                          ),
                                        ],
                                      ),
                                      const SizedBox(width: 12),
                                      // Name and company beside photo
                                      Expanded(
                                        child: Column(
                                          crossAxisAlignment: CrossAxisAlignment.start,
                                          mainAxisAlignment: MainAxisAlignment.center,
                                          children: [
                                            // Driver name
                                            Text(
                                              widget.driver.name,
                                              style: const TextStyle(
                                                fontSize: 18,
                                                fontWeight: FontWeight.bold,
                                                color: Colors.white,
                                              ),
                                              maxLines: 1,
                                              overflow: TextOverflow.ellipsis,
                                            ),
                                            const SizedBox(height: 4),
                                            // Company name - Simple, no icon
                                            Text(
                                              widget.driver.companyName ?? 'Driver',
                                              style: const TextStyle(
                                                fontSize: 12,
                                                fontWeight: FontWeight.w400,
                                                color: Colors.white70,
                                                height: 1.3,
                                              ),
                                              maxLines: 2,
                                              overflow: TextOverflow.ellipsis,
                                            ),
                                          ],
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                                // Close button - RIGHT aligned
                                GestureDetector(
                                  onTap: () => Navigator.pop(context),
                                  child: const Icon(Icons.close_rounded, color: Colors.white, size: 24),
                                ),
                              ],
                            ),
                          ],
                        ),
                      ),
                    ),
                  ),
                ),
                // WHITE MENU SECTION
                Expanded(
                  child: ListView(
                    padding: const EdgeInsets.symmetric(horizontal: 0, vertical: 12),
                    children: [
                      _buildAnimatedMenuItem(
                        Icons.home_outlined,
                        'dashboard'.tr(context),
                        () => Navigator.pop(context),
                        isActive: _selectedNavIndex == 0,
                        index: 0,
                      ),
                      _buildAnimatedMenuItem(
                        Icons.assignment_outlined,
                        'menu_assigned_work'.tr(context),
                        () {
                          Navigator.pop(context);
                          Navigator.push(context, MaterialPageRoute(builder: (_) => AssignedWorkScreen(driver: widget.driver)));
                        },
                        isActive: _selectedNavIndex == 1,
                        index: 1,
                      ),
                      _buildAnimatedMenuItem(
                        Icons.local_gas_station_outlined,
                        'menu_request_fuel'.tr(context),
                        () {
                          Navigator.pop(context);
                          Navigator.push(context, MaterialPageRoute(builder: (_) => RequestFuelScreen(driver: widget.driver)));
                        },
                        isActive: _selectedNavIndex == 2,
                        index: 2,
                      ),
                      _buildAnimatedMenuItem(
                        Icons.receipt_outlined,
                        'menu_my_fuel_requests'.tr(context),
                        () {
                          Navigator.pop(context);
                          Navigator.push(context, MaterialPageRoute(builder: (_) => FuelRequestsScreen(driver: widget.driver)));
                        },
                        isActive: _selectedNavIndex == 3,
                        index: 3,
                      ),
                      _buildAnimatedMenuItem(
                        Icons.history_outlined,
                        'menu_trip_history'.tr(context),
                        () {
                          Navigator.pop(context);
                          Navigator.push(context, MaterialPageRoute(builder: (_) => TripHistoryScreen(driver: widget.driver)));
                        },
                        isActive: _selectedNavIndex == 4,
                        index: 4,
                      ),
                      _buildAnimatedMenuItem(
                        Icons.warning_outlined,
                        'menu_my_complaints'.tr(context),
                        () {
                          Navigator.pop(context);
                          Navigator.push(context, MaterialPageRoute(builder: (_) => ComplaintListScreen(driver: widget.driver)));
                        },
                        isActive: _selectedNavIndex == 5,
                        index: 5,
                      ),
                      _buildAnimatedMenuItem(
                        Icons.car_repair,
                        'vehicle_service_request'.tr(context),
                        () {
                          Navigator.pop(context);
                          Navigator.push(context, MaterialPageRoute(builder: (_) => VehicleServiceRequestScreen(driver: widget.driver)));
                        },
                        isActive: _selectedNavIndex == 6,
                        index: 6,
                      ),
                      _buildAnimatedMenuItem(
                        Icons.build_outlined,
                        'service_maintenance'.tr(context),
                        () {
                          Navigator.pop(context);
                          Navigator.push(context, MaterialPageRoute(builder: (_) => ServiceRequestScreen(driver: widget.driver)));
                        },
                        isActive: _selectedNavIndex == 7,
                        index: 7,
                      ),
                      _buildAnimatedMenuItem(
                        Icons.shield_outlined,
                        'accident_information'.tr(context),
                        () {
                          Navigator.pop(context);
                          Navigator.push(context, MaterialPageRoute(builder: (_) => AccidentScreen(driver: widget.driver)));
                        },
                        isActive: _selectedNavIndex == 8,
                        index: 8,
                      ),
                      _buildAnimatedMenuItem(
                        Icons.person_outline,
                        'menu_profile'.tr(context),
                        () {
                          Navigator.pop(context);
                          Navigator.push(context, MaterialPageRoute(builder: (_) => ProfileScreen(driver: widget.driver)));
                        },
                        isActive: _selectedNavIndex == 9,
                        index: 9,
                      ),
                      const Padding(
                        padding: EdgeInsets.symmetric(vertical: 8),
                      ),
                      _buildAnimatedMenuItem(
                        Icons.logout_outlined,
                        'logout'.tr(context),
                        () => _performLogout(),
                        index: 10,
                      ),
                    ],
                  ),
                ),
              ],
            ),
            // FOOTER
            Positioned(
              bottom: 0,
              left: 0,
              right: 0,
              child: ClipPath(
                clipper: CurvedFooterClipper(),
                child: Container(
                  width: double.infinity,
                  decoration: const BoxDecoration(
                    color: _kDarkBg,
                  ),
                  padding: const EdgeInsets.fromLTRB(16, 8, 16, 8),
                  child: Container(
                    height: 2,
                    width: 40,
                    color: _kDarkBg,
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildAnimatedMenuItem(IconData icon, String label, VoidCallback onTap, {bool isActive = false, int index = 0}) {
    return TweenAnimationBuilder<double>(
      tween: Tween<double>(begin: -1.0, end: 0.0),
      duration: Duration(milliseconds: 400 + (index * 60)),
      curve: Curves.easeOutCubic,
      builder: (context, slideValue, child) {
        return Transform.translate(
          offset: Offset(slideValue * 100, 0),
          child: Opacity(
            opacity: slideValue + 1.0,
            child: child,
          ),
        );
      },
      child: Padding(
        padding: const EdgeInsets.symmetric(vertical: 4, horizontal: 12),
        child: AnimatedContainer(
          duration: const Duration(milliseconds: 300),
          curve: Curves.easeInOut,
          decoration: BoxDecoration(
            color: isActive ? const Color(0xFFF0F0F0) : Colors.transparent,
            borderRadius: BorderRadius.circular(12),
            border: isActive ? Border.all(color: _kDarkBg, width: 1.5) : null,
          ),
          child: Material(
            color: Colors.transparent,
            child: ListTile(
              leading: AnimatedContainer(
                duration: const Duration(milliseconds: 300),
                curve: Curves.easeInOut,
                width: 40,
                height: 40,
                decoration: BoxDecoration(
                  color: isActive ? _kDarkBg : Colors.transparent,
                  borderRadius: BorderRadius.circular(10),
                ),
                child: Center(
                  child: AnimatedScale(
                    duration: const Duration(milliseconds: 300),
                    scale: isActive ? 1.1 : 1.0,
                    child: Icon(
                      icon,
                      color: isActive ? Colors.white : _kTextDark,
                      size: isActive ? 22 : 20,
                    ),
                  ),
                ),
              ),
              title: AnimatedDefaultTextStyle(
                duration: const Duration(milliseconds: 300),
                style: TextStyle(
                  color: isActive ? _kDarkBg : _kTextDark,
                  fontSize: 13,
                  fontWeight: isActive ? FontWeight.w600 : FontWeight.w500,
                ),
                child: Text(label),
              ),
              trailing: isActive
                  ? AnimatedContainer(
                      duration: const Duration(milliseconds: 300),
                      width: 3,
                      height: 20,
                      decoration: BoxDecoration(
                        color: _kDarkBg,
                        borderRadius: BorderRadius.circular(2),
                      ),
                    )
                  : null,
              onTap: onTap,
              contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
              visualDensity: VisualDensity.compact,
            ),
          ),
        ),
      ),
    );
  }

  void _performLogout() async {
    try {
      await AuthService.logout();
      if (mounted) {
        Navigator.of(context).pushAndRemoveUntil(
          MaterialPageRoute(builder: (_) => const LoginScreen()),
          (route) => false,
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Logout failed: $e')),
        );
      }
    }
  }
}

// Curved Header Clipper
class CurvedHeaderClipper extends CustomClipper<Path> {
  @override
  Path getClip(Size size) {
    final path = Path();
    path.lineTo(0, size.height * 0.65);
    
    final firstControlPoint = Offset(size.width * 0.25, size.height * 0.95);
    final firstEndPoint = Offset(size.width * 0.5, size.height * 0.8);
    path.quadraticBezierTo(firstControlPoint.dx, firstControlPoint.dy, firstEndPoint.dx, firstEndPoint.dy);
    
    final secondControlPoint = Offset(size.width * 0.75, size.height * 0.65);
    final secondEndPoint = Offset(size.width, size.height * 0.8);
    path.quadraticBezierTo(secondControlPoint.dx, secondControlPoint.dy, secondEndPoint.dx, secondEndPoint.dy);
    
    path.lineTo(size.width, 0);
    path.close();
    return path;
  }

  @override
  bool shouldReclip(CurvedHeaderClipper oldClipper) => false;
}

// Curved Footer Clipper
class CurvedFooterClipper extends CustomClipper<Path> {
  @override
  Path getClip(Size size) {
    final path = Path();
    
    path.moveTo(0, 0);
    
    final topControlPoint = Offset(size.width * 0.25, size.height * 0.15);
    final topEndPoint = Offset(size.width * 0.5, size.height * 0.05);
    path.quadraticBezierTo(topControlPoint.dx, topControlPoint.dy, topEndPoint.dx, topEndPoint.dy);
    
    final topControlPoint2 = Offset(size.width * 0.75, 0);
    final topEndPoint2 = Offset(size.width, size.height * 0.05);
    path.quadraticBezierTo(topControlPoint2.dx, topControlPoint2.dy, topEndPoint2.dx, topEndPoint2.dy);
    
    path.lineTo(size.width, size.height);
    path.lineTo(0, size.height);
    path.close();
    return path;
  }

  @override
  bool shouldReclip(CurvedFooterClipper oldClipper) => false;
}
