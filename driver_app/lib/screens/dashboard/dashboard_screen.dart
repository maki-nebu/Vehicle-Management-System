import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../providers/auth_provider.dart';
import '../../providers/dashboard_provider.dart';
import '../../providers/location_provider.dart';
import '../../utils/app_theme.dart';
import '../../utils/constants.dart';
import '../auth/login_screen.dart';
import '../fuel/fuel_request_screen.dart';
import '../complaints/complaint_screen.dart';
import '../profile/profile_screen.dart';
import 'widgets/dashboard_header.dart';
import 'widgets/stats_cards.dart';
import 'widgets/jobs_list.dart';
import 'widgets/quick_actions.dart';

class DashboardScreen extends StatefulWidget {
  const DashboardScreen({super.key});

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> with TickerProviderStateMixin {
  late TabController _tabController;
  int _currentIndex = 0;

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 4, vsync: this);
    _loadInitialData();
  }

  Future<void> _loadInitialData() async {
    final dashboardProvider = Provider.of<DashboardProvider>(context, listen: false);
    final locationProvider = Provider.of<LocationProvider>(context, listen: false);
    
    // Load dashboard data
    await dashboardProvider.loadDashboardData();
    
    // Initialize location services
    await locationProvider.initializeLocation();
  }

  Future<void> _handleRefresh() async {
    final dashboardProvider = Provider.of<DashboardProvider>(context, listen: false);
    await dashboardProvider.refreshDashboard();
  }

  void _handleLogout() async {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Logout'),
        content: const Text(AppStrings.logoutConfirm),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        actions: [
          TextButton(
            onPressed: () => Navigator.of(context).pop(),
            child: const Text(AppStrings.cancel),
          ),
          ElevatedButton(
            onPressed: () async {
              Navigator.of(context).pop();
              
              final authProvider = Provider.of<AuthProvider>(context, listen: false);
              await authProvider.logout();
              
              if (mounted) {
                Navigator.of(context).pushAndRemoveUntil(
                  PageRouteBuilder(
                    pageBuilder: (context, animation, secondaryAnimation) => const LoginScreen(),
                    transitionsBuilder: (context, animation, secondaryAnimation, child) {
                      return FadeTransition(opacity: animation, child: child);
                    },
                    transitionDuration: const Duration(milliseconds: 300),
                  ),
                  (route) => false,
                );
              }
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: AppTheme.errorColor,
              foregroundColor: Colors.white,
            ),
            child: const Text(AppStrings.logout),
          ),
        ],
      ),
    );
  }

  @override
  void dispose() {
    _tabController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Consumer3<AuthProvider, DashboardProvider, LocationProvider>(
        builder: (context, authProvider, dashboardProvider, locationProvider, child) {
          return CustomScrollView(
            slivers: [
              // App Bar
              SliverAppBar(
                expandedHeight: 200.0,
                floating: false,
                pinned: true,
                flexibleSpace: FlexibleSpaceBar(
                  background: Container(
                    decoration: const BoxDecoration(
                      gradient: AppTheme.primaryGradient,
                    ),
                    child: SafeArea(
                      child: DashboardHeader(
                        driverName: authProvider.driverName,
                        locationStatus: locationProvider.locationStatus,
                        onLogout: _handleLogout,
                      ),
                    ),
                  ),
                ),
                backgroundColor: Colors.transparent,
                elevation: 0,
              ),
              
              // Refresh Indicator Content
              SliverFillRemaining(
                child: RefreshIndicator(
                  onRefresh: _handleRefresh,
                  color: AppTheme.primaryColor,
                  child: SingleChildScrollView(
                    physics: const AlwaysScrollableScrollPhysics(),
                    child: Column(
                      children: [
                        // Stats Cards
                        if (dashboardProvider.hasData) ...[
                          StatsCards(
                            dashboardData: dashboardProvider.dashboardData!,
                          ),
                          const SizedBox(height: 24),
                        ],
                        
                        // Quick Actions
                        QuickActions(
                          onFuelRequest: () => _showFuelRequestDialog(context),
                          onComplaint: () => _showComplaintDialog(context),
                          onProfile: () => _showProfileDialog(context),
                          onLocation: () => _showLocationDialog(context, locationProvider),
                        ),
                        
                        const SizedBox(height: 24),
                        
                        // Jobs List
                        if (dashboardProvider.hasData)
                          JobsList(
                            jobs: dashboardProvider.pendingJobs,
                            onJobAction: (jobId, action) => _handleJobAction(jobId, action),
                            locationProvider: locationProvider,
                          ),
                        
                        // Loading State
                        if (dashboardProvider.isLoading && !dashboardProvider.hasData)
                          const Center(
                            child: Padding(
                              padding: EdgeInsets.all(32.0),
                              child: Column(
                                children: [
                                  CircularProgressIndicator(),
                                  SizedBox(height: 16),
                                  Text(AppStrings.loading),
                                ],
                              ),
                            ),
                          ),
                        
                        // Error State
                        if (dashboardProvider.hasError)
                          Center(
                            child: Padding(
                              padding: const EdgeInsets.all(32.0),
                              child: Column(
                                children: [
                                  Icon(
                                    Icons.error_outline,
                                    size: 48,
                                    color: AppTheme.errorColor,
                                  ),
                                  const SizedBox(height: 16),
                                  Text(
                                    dashboardProvider.errorMessage!,
                                    textAlign: TextAlign.center,
                                    style: TextStyle(color: AppTheme.errorColor),
                                  ),
                                  const SizedBox(height: 16),
                                  ElevatedButton(
                                    onPressed: () => dashboardProvider.forceRefresh(),
                                    child: const Text(AppStrings.retry),
                                  ),
                                ],
                              ),
                            ),
                          ),
                        
                        const SizedBox(height: 32),
                      ],
                    ),
                  ),
                ),
              ),
            ],
          );
        },
      ),
    );
  }

  Future<void> _handleJobAction(String jobId, String action) async {
    final dashboardProvider = Provider.of<DashboardProvider>(context, listen: false);
    final locationProvider = Provider.of<LocationProvider>(context, listen: false);

    switch (action) {
      case 'start':
        // Start location tracking
        final trackingStarted = await locationProvider.startTracking(jobId);
        if (!trackingStarted) {
          if (mounted) {
            ScaffoldMessenger.of(context).showSnackBar(
              SnackBar(
                content: Text(locationProvider.errorMessage ?? 'Failed to start location tracking'),
                backgroundColor: AppTheme.errorColor,
              ),
            );
          }
          return;
        }

        // Start the job
        final success = await dashboardProvider.startJob(jobId);
        if (success && mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text(AppStrings.jobStarted),
              backgroundColor: AppTheme.successColor,
            ),
          );
        } else if (mounted) {
          // Stop tracking if job start failed
          await locationProvider.stopTracking();
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(dashboardProvider.errorMessage ?? 'Failed to start job'),
              backgroundColor: AppTheme.errorColor,
            ),
          );
        }
        break;

      case 'stop':
        // Stop the job
        final success = await dashboardProvider.stopJob(jobId);
        if (success && mounted) {
          // Stop location tracking
          await locationProvider.stopTracking();
          
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text(AppStrings.jobStopped),
              backgroundColor: AppTheme.successColor,
            ),
          );
        } else if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text(dashboardProvider.errorMessage ?? 'Failed to stop job'),
              backgroundColor: AppTheme.errorColor,
            ),
          );
        }
        break;
    }
  }

  void _showFuelRequestDialog(BuildContext context) {
    Navigator.of(context).push(
      MaterialPageRoute(
        builder: (context) => const FuelRequestScreen(),
      ),
    );
  }

  void _showComplaintDialog(BuildContext context) {
    Navigator.of(context).push(
      MaterialPageRoute(
        builder: (context) => const ComplaintScreen(),
      ),
    );
  }

  void _showProfileDialog(BuildContext context) {
    Navigator.of(context).push(
      MaterialPageRoute(
        builder: (context) => const ProfileScreen(),
      ),
    );
  }

  void _showLocationDialog(BuildContext context, LocationProvider locationProvider) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Location Status'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Icon(
                  locationProvider.locationStatus.icon,
                  color: _getStatusColor(locationProvider.locationStatus.type),
                ),
                const SizedBox(width: 8),
                Expanded(
                  child: Text(
                    locationProvider.locationStatus.title,
                    style: const TextStyle(fontWeight: FontWeight.w600),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 8),
            Text(locationProvider.locationStatus.description),
            if (locationProvider.currentPosition != null) ...[
              const SizedBox(height: 16),
              Text('Coordinates: ${locationProvider.formattedLocation}'),
              Text('Accuracy: ${locationProvider.accuracyString}'),
              Text('Last updated: ${locationProvider.locationAge}'),
            ],
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.of(context).pop(),
            child: const Text('Close'),
          ),
          if (!locationProvider.isLocationEnabled)
            ElevatedButton(
              onPressed: () async {
                Navigator.of(context).pop();
                await locationProvider.initializeLocation();
              },
              child: const Text('Enable Location'),
            ),
        ],
      ),
    );
  }

  Color _getStatusColor(String type) {
    switch (type) {
      case 'success':
        return AppTheme.successColor;
      case 'warning':
        return AppTheme.warningColor;
      case 'error':
        return AppTheme.errorColor;
      default:
        return AppTheme.textSecondary;
    }
  }
}