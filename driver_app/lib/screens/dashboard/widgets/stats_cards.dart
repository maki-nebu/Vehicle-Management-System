import 'package:flutter/material.dart';
import '../../../models/dashboard_model.dart';
import '../../../utils/app_theme.dart';

class StatsCards extends StatelessWidget {
  final DashboardData dashboardData;

  const StatsCards({
    super.key,
    required this.dashboardData,
  });

  @override
  Widget build(BuildContext context) {
    final stats = dashboardData.stats.statItems;

    return Padding(
      padding: const EdgeInsets.all(16.0),
      child: Column(
        children: [
          // Top row - 2 cards
          Row(
            children: [
              Expanded(
                child: _StatCard(
                  statItem: stats[0], // Assigned Trips
                  isLarge: true,
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: _StatCard(
                  statItem: stats[1], // Completed Trips
                  isLarge: true,
                ),
              ),
            ],
          ),
          const SizedBox(height: 12),
          // Bottom row - 2 cards
          Row(
            children: [
              Expanded(
                child: _StatCard(
                  statItem: stats[2], // Fuel Requests
                  isLarge: false,
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: _StatCard(
                  statItem: stats[3], // Safety Score
                  isLarge: false,
                  showProgress: true,
                  progressValue: dashboardData.safetyScore / 100,
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }
}

class _StatCard extends StatelessWidget {
  final StatItem statItem;
  final bool isLarge;
  final bool showProgress;
  final double? progressValue;

  const _StatCard({
    required this.statItem,
    this.isLarge = false,
    this.showProgress = false,
    this.progressValue,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: EdgeInsets.all(isLarge ? 20 : 16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.04),
            blurRadius: 10,
            offset: const Offset(0, 4),
          ),
        ],
        border: Border.all(
          color: _getColorFromType(statItem.color).withOpacity(0.1),
          width: 1,
        ),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Icon and Title
          Row(
            children: [
              Container(
                padding: const EdgeInsets.all(8),
                decoration: BoxDecoration(
                  color: _getColorFromType(statItem.color).withOpacity(0.1),
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Icon(
                  _getIconFromString(statItem.icon),
                  color: _getColorFromType(statItem.color),
                  size: isLarge ? 24 : 20,
                ),
              ),
              if (isLarge) ...[
                const SizedBox(width: 12),
                Expanded(
                  child: Text(
                    statItem.title,
                    style: Theme.of(context).textTheme.bodyMedium?.copyWith(
                      color: AppTheme.textSecondary,
                      fontWeight: FontWeight.w500,
                    ),
                  ),
                ),
              ],
            ],
          ),
          
          if (!isLarge) ...[
            const SizedBox(height: 8),
            Text(
              statItem.title,
              style: Theme.of(context).textTheme.bodySmall?.copyWith(
                color: AppTheme.textSecondary,
                fontWeight: FontWeight.w500,
              ),
            ),
          ],
          
          const SizedBox(height: 8),
          
          // Value
          Text(
            statItem.value,
            style: Theme.of(context).textTheme.headlineMedium?.copyWith(
              color: AppTheme.textPrimary,
              fontWeight: FontWeight.w700,
              fontSize: isLarge ? 28 : 24,
            ),
          ),
          
          const SizedBox(height: 4),
          
          // Subtitle
          Text(
            statItem.subtitle,
            style: Theme.of(context).textTheme.bodySmall?.copyWith(
              color: AppTheme.textMuted,
              fontWeight: FontWeight.w400,
            ),
          ),
          
          // Progress bar for safety score
          if (showProgress && progressValue != null) ...[
            const SizedBox(height: 12),
            ClipRRect(
              borderRadius: BorderRadius.circular(4),
              child: LinearProgressIndicator(
                value: progressValue,
                backgroundColor: Colors.grey[200],
                valueColor: AlwaysStoppedAnimation<Color>(
                  _getColorFromType(statItem.color),
                ),
                minHeight: 6,
              ),
            ),
          ],
        ],
      ),
    );
  }

  Color _getColorFromType(String colorType) {
    switch (colorType) {
      case 'primary':
        return AppTheme.primaryColor;
      case 'success':
        return AppTheme.successColor;
      case 'warning':
        return AppTheme.warningColor;
      case 'error':
        return AppTheme.errorColor;
      case 'info':
        return AppTheme.infoColor;
      default:
        return AppTheme.primaryColor;
    }
  }

  IconData _getIconFromString(String iconName) {
    switch (iconName) {
      case 'assignment':
        return Icons.assignment;
      case 'check_circle':
        return Icons.check_circle;
      case 'local_gas_station':
        return Icons.local_gas_station;
      case 'shield':
        return Icons.security;
      case 'directions_car':
        return Icons.directions_car;
      case 'person':
        return Icons.person;
      case 'trending_up':
        return Icons.trending_up;
      default:
        return Icons.info;
    }
  }
}