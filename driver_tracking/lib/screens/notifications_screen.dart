import 'package:flutter/material.dart';
import '../models/user_model.dart';
import 'assigned_work_screen.dart';
import 'fuel_requests_screen.dart';
import 'trip_history_screen.dart';

const Color _kDarkBg = Color(0xFF0F172A);
const Color _kLightBg = Color(0xFFF5F6F8);
const Color _kCard = Colors.white;
const Color _kTextDark = Color(0xFF111827);
const Color _kTextMid = Color(0xFF6B7280);

class NotificationsScreen extends StatefulWidget {
  final UserModel driver;
  const NotificationsScreen({super.key, required this.driver});

  @override
  State<NotificationsScreen> createState() => _NotificationsScreenState();
}

class _NotificationsScreenState extends State<NotificationsScreen> {
  final List<Map<String, dynamic>> _notifications = [
    {
      'id': 1,
      'title': 'New Trip Assigned',
      'message': 'You have been assigned a new trip to Airport Terminal 3',
      'time': '5 min ago',
      'icon': Icons.local_shipping_outlined,
      'color': Color(0xFF00BCD4),
      'read': false,
      'route': 'assigned_work',
    },
    {
      'id': 2,
      'title': 'Fuel Request Approved',
      'message': 'Your fuel request for 45 liters has been approved',
      'time': '1 hour ago',
      'icon': Icons.check_circle_outline,
      'color': Color(0xFF10B981),
      'read': false,
      'route': 'fuel_requests',
    },
    {
      'id': 3,
      'title': 'Trip Completed',
      'message': 'Your trip to Downtown completed successfully',
      'time': '3 hours ago',
      'icon': Icons.done_outline,
      'color': Color(0xFF10B981),
      'read': false,
      'route': 'trip_history',
    },
    {
      'id': 4,
      'title': 'Vehicle Maintenance',
      'message': 'Vehicle ABC-1234 requires maintenance check',
      'time': 'Yesterday',
      'icon': Icons.build_outlined,
      'color': Color(0xFFF59E0B),
      'read': false,
      'route': 'none',
    },
  ];

  @override
  void initState() {
    super.initState();
    // Mark all as read when screen opens
    Future.delayed(const Duration(milliseconds: 500), () {
      if (mounted) {
        setState(() {
          for (var notification in _notifications) {
            notification['read'] = true;
          }
        });
      }
    });
  }

  void _handleNotificationTap(Map<String, dynamic> notification) {
    final route = notification['route'];
    
    // Close notifications screen first
    Navigator.pop(context);
    
    // Navigate to the appropriate screen
    if (route == 'assigned_work') {
      Navigator.push(
        context,
        MaterialPageRoute(
          builder: (_) => AssignedWorkScreen(driver: widget.driver),
        ),
      );
    } else if (route == 'fuel_requests') {
      Navigator.push(
        context,
        MaterialPageRoute(
          builder: (_) => FuelRequestsScreen(driver: widget.driver),
        ),
      );
    } else if (route == 'trip_history') {
      Navigator.push(
        context,
        MaterialPageRoute(
          builder: (_) => TripHistoryScreen(driver: widget.driver),
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: _kLightBg,
      appBar: AppBar(
        backgroundColor: _kDarkBg,
        foregroundColor: Colors.white,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => Navigator.pop(context),
        ),
        title: const Text(
          'Notifications',
          style: TextStyle(fontWeight: FontWeight.w600),
        ),
      ),
      body: _notifications.isEmpty
          ? _buildEmptyState()
          : ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: _notifications.length,
              itemBuilder: (context, index) {
                return _buildNotificationCard(_notifications[index]);
              },
            ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Container(
            width: 100,
            height: 100,
            decoration: BoxDecoration(
              color: Colors.grey.withOpacity(0.1),
              shape: BoxShape.circle,
            ),
            child: Icon(
              Icons.notifications_off_outlined,
              size: 50,
              color: _kTextMid.withOpacity(0.4),
            ),
          ),
          const SizedBox(height: 20),
          Text(
            'No notifications',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.w600,
              color: _kTextDark,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            'You\'re all caught up!',
            style: TextStyle(
              fontSize: 14,
              color: _kTextMid,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildNotificationCard(Map<String, dynamic> notification) {
    final isRead = notification['read'] as bool;
    
    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      decoration: BoxDecoration(
        color: _kCard,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(
          color: isRead ? Colors.grey.withOpacity(0.2) : const Color(0xFF00BCD4),
          width: isRead ? 1 : 2,
        ),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.05),
            blurRadius: 4,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: () => _handleNotificationTap(notification),
          borderRadius: BorderRadius.circular(12),
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Row(
              children: [
                // Icon
                Container(
                  width: 48,
                  height: 48,
                  decoration: BoxDecoration(
                    color: notification['color'].withOpacity(0.1),
                    borderRadius: BorderRadius.circular(10),
                  ),
                  child: Icon(
                    notification['icon'],
                    color: notification['color'],
                    size: 24,
                  ),
                ),
                const SizedBox(width: 14),
                // Content
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        children: [
                          Expanded(
                            child: Text(
                              notification['title'],
                              style: TextStyle(
                                fontSize: 15,
                                fontWeight: FontWeight.w600,
                                color: _kTextDark,
                              ),
                            ),
                          ),
                          if (!isRead)
                            Container(
                              width: 8,
                              height: 8,
                              decoration: const BoxDecoration(
                                color: Color(0xFF00BCD4),
                                shape: BoxShape.circle,
                              ),
                            ),
                        ],
                      ),
                      const SizedBox(height: 4),
                      Text(
                        notification['message'],
                        style: TextStyle(
                          fontSize: 13,
                          color: _kTextMid,
                          height: 1.4,
                        ),
                        maxLines: 2,
                        overflow: TextOverflow.ellipsis,
                      ),
                      const SizedBox(height: 8),
                      Text(
                        notification['time'],
                        style: TextStyle(
                          fontSize: 12,
                          color: _kTextMid.withOpacity(0.7),
                        ),
                      ),
                    ],
                  ),
                ),
                // Arrow
                Icon(
                  Icons.arrow_forward_ios,
                  size: 16,
                  color: _kTextMid.withOpacity(0.4),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
