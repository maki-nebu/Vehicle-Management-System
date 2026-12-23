import 'package:flutter/material.dart';
import '../../../models/job_model.dart';
import '../../../providers/location_provider.dart';
import '../../../utils/app_theme.dart';
import '../../../utils/constants.dart';

class JobsList extends StatelessWidget {
  final List<Job> jobs;
  final Function(String jobId, String action) onJobAction;
  final LocationProvider locationProvider;

  const JobsList({
    super.key,
    required this.jobs,
    required this.onJobAction,
    required this.locationProvider,
  });

  @override
  Widget build(BuildContext context) {
    if (jobs.isEmpty) {
      return _EmptyJobsWidget();
    }

    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 16.0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Section Header
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text(
                AppStrings.pendingJobs,
                style: Theme.of(context).textTheme.titleLarge?.copyWith(
                  fontWeight: FontWeight.w700,
                  color: AppTheme.textPrimary,
                ),
              ),
              Text(
                '${jobs.length} ${jobs.length == 1 ? 'job' : 'jobs'}',
                style: Theme.of(context).textTheme.bodyMedium?.copyWith(
                  color: AppTheme.textSecondary,
                  fontWeight: FontWeight.w500,
                ),
              ),
            ],
          ),
          
          const SizedBox(height: 16),
          
          // Jobs List
          ListView.separated(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            itemCount: jobs.length,
            separatorBuilder: (context, index) => const SizedBox(height: 12),
            itemBuilder: (context, index) {
              final job = jobs[index];
              return JobCard(
                job: job,
                onAction: onJobAction,
                isTracking: locationProvider.isTracking && 
                           locationProvider.currentJobId == job.uniqueJobId,
              );
            },
          ),
        ],
      ),
    );
  }
}

class JobCard extends StatefulWidget {
  final Job job;
  final Function(String jobId, String action) onAction;
  final bool isTracking;

  const JobCard({
    super.key,
    required this.job,
    required this.onAction,
    this.isTracking = false,
  });

  @override
  State<JobCard> createState() => _JobCardState();
}

class _JobCardState extends State<JobCard> with SingleTickerProviderStateMixin {
  late AnimationController _animationController;
  late Animation<double> _scaleAnimation;
  bool _isExpanded = false;

  @override
  void initState() {
    super.initState();
    _animationController = AnimationController(
      duration: const Duration(milliseconds: 200),
      vsync: this,
    );
    _scaleAnimation = Tween<double>(begin: 1.0, end: 0.95).animate(
      CurvedAnimation(parent: _animationController, curve: Curves.easeInOut),
    );
  }

  @override
  void dispose() {
    _animationController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final statusInfo = widget.job.statusInfo;

    return AnimatedBuilder(
      animation: _scaleAnimation,
      builder: (context, child) {
        return Transform.scale(
          scale: _scaleAnimation.value,
          child: GestureDetector(
            onTapDown: (_) => _animationController.forward(),
            onTapUp: (_) => _animationController.reverse(),
            onTapCancel: () => _animationController.reverse(),
            onTap: () {
              setState(() {
                _isExpanded = !_isExpanded;
              });
            },
            child: Container(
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
                  color: widget.isTracking 
                      ? AppTheme.successColor.withOpacity(0.3)
                      : Colors.transparent,
                  width: 2,
                ),
              ),
              child: Column(
                children: [
                  Padding(
                    padding: const EdgeInsets.all(16.0),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        // Header Row
                        Row(
                          children: [
                            // Job Type Icon
                            Container(
                              padding: const EdgeInsets.all(8),
                              decoration: BoxDecoration(
                                color: _getStatusColor(statusInfo.type).withOpacity(0.1),
                                borderRadius: BorderRadius.circular(8),
                              ),
                              child: Icon(
                                widget.job.jobType == 'employee' 
                                    ? Icons.person 
                                    : Icons.directions_car,
                                color: _getStatusColor(statusInfo.type),
                                size: 20,
                              ),
                            ),
                            
                            const SizedBox(width: 12),
                            
                            // Job Info
                            Expanded(
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    widget.job.displayTitle,
                                    style: Theme.of(context).textTheme.titleMedium?.copyWith(
                                      fontWeight: FontWeight.w600,
                                      color: AppTheme.textPrimary,
                                    ),
                                  ),
                                  const SizedBox(height: 4),
                                  Text(
                                    widget.job.displayDescription,
                                    style: Theme.of(context).textTheme.bodySmall?.copyWith(
                                      color: AppTheme.textSecondary,
                                    ),
                                    maxLines: 1,
                                    overflow: TextOverflow.ellipsis,
                                  ),
                                ],
                              ),
                            ),
                            
                            // Status Badge
                            Container(
                              padding: const EdgeInsets.symmetric(
                                horizontal: 8, 
                                vertical: 4,
                              ),
                              decoration: BoxDecoration(
                                color: _getStatusColor(statusInfo.type).withOpacity(0.1),
                                borderRadius: BorderRadius.circular(12),
                              ),
                              child: Text(
                                statusInfo.label,
                                style: TextStyle(
                                  color: _getStatusColor(statusInfo.type),
                                  fontSize: 11,
                                  fontWeight: FontWeight.w600,
                                ),
                              ),
                            ),
                            
                            // Expand Icon
                            Icon(
                              _isExpanded ? Icons.expand_less : Icons.expand_more,
                              color: AppTheme.textMuted,
                            ),
                          ],
                        ),
                        
                        // Tracking Indicator
                        if (widget.isTracking) ...[
                          const SizedBox(height: 12),
                          Container(
                            padding: const EdgeInsets.all(8),
                            decoration: BoxDecoration(
                              color: AppTheme.successColor.withOpacity(0.1),
                              borderRadius: BorderRadius.circular(8),
                            ),
                            child: Row(
                              children: [
                                const Icon(
                                  Icons.my_location,
                                  color: AppTheme.successColor,
                                  size: 16,
                                ),
                                const SizedBox(width: 6),
                                Text(
                                  'Location tracking active',
                                  style: TextStyle(
                                    color: AppTheme.successColor,
                                    fontSize: 12,
                                    fontWeight: FontWeight.w500,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ],
                    ),
                  ),
                  
                  // Expanded Details
                  if (_isExpanded) ...[
                    const Divider(height: 1),
                    Padding(
                      padding: const EdgeInsets.all(16.0),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          // Job Details
                          if (widget.job.startAt != null || widget.job.endAt != null) ...[
                            _DetailRow(
                              icon: Icons.schedule,
                              label: 'Schedule',
                              value: _getScheduleText(),
                            ),
                            const SizedBox(height: 8),
                          ],
                          
                          if (widget.job.vehicle != null) ...[
                            _DetailRow(
                              icon: Icons.directions_car,
                              label: 'Vehicle',
                              value: '${widget.job.vehicle!.name} (${widget.job.vehicle!.plateNumber})',
                            ),
                            const SizedBox(height: 8),
                          ],
                          
                          if (widget.job.employee != null) ...[
                            _DetailRow(
                              icon: Icons.person,
                              label: 'Employee',
                              value: widget.job.employee!.name,
                            ),
                            const SizedBox(height: 8),
                          ],
                          
                          _DetailRow(
                            icon: Icons.info_outline,
                            label: 'Status',
                            value: statusInfo.description,
                          ),
                          
                          const SizedBox(height: 16),
                          
                          // Action Button
                          SizedBox(
                            width: double.infinity,
                            height: 48,
                            child: ElevatedButton(
                              onPressed: _getButtonAction(),
                              style: ElevatedButton.styleFrom(
                                backgroundColor: _getButtonColor(),
                                foregroundColor: Colors.white,
                                shape: RoundedRectangleBorder(
                                  borderRadius: BorderRadius.circular(12),
                                ),
                                elevation: 0,
                              ),
                              child: Row(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  Icon(_getButtonIcon(), size: 20),
                                  const SizedBox(width: 8),
                                  Text(
                                    _getButtonText(),
                                    style: const TextStyle(
                                      fontWeight: FontWeight.w600,
                                      fontSize: 14,
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                ],
              ),
            ),
          ),
        );
      },
    );
  }

  String _getScheduleText() {
    if (widget.job.startAt != null && widget.job.endAt != null) {
      final start = widget.job.startAt!;
      final end = widget.job.endAt!;
      return '${_formatTime(start)} - ${_formatTime(end)}';
    } else if (widget.job.startAt != null) {
      return 'From ${_formatTime(widget.job.startAt!)}';
    } else if (widget.job.endAt != null) {
      return 'Until ${_formatTime(widget.job.endAt!)}';
    }
    return 'Not scheduled';
  }

  String _formatTime(DateTime dateTime) {
    return '${dateTime.hour.toString().padLeft(2, '0')}:${dateTime.minute.toString().padLeft(2, '0')}';
  }

  Color _getStatusColor(String type) {
    switch (type) {
      case 'success':
        return AppTheme.successColor;
      case 'info':
        return AppTheme.infoColor;
      case 'warning':
        return AppTheme.warningColor;
      case 'error':
        return AppTheme.errorColor;
      case 'primary':
        return AppTheme.primaryColor;
      default:
        return AppTheme.textSecondary;
    }
  }

  VoidCallback? _getButtonAction() {
    if (widget.job.canStart) {
      return () => widget.onAction(widget.job.uniqueJobId, 'start');
    } else if (widget.job.isInProgress) {
      return () => widget.onAction(widget.job.uniqueJobId, 'stop');
    }
    return null;
  }

  Color _getButtonColor() {
    if (widget.job.canStart) {
      return AppTheme.successColor;
    } else if (widget.job.isInProgress) {
      return AppTheme.errorColor;
    }
    return AppTheme.textMuted;
  }

  IconData _getButtonIcon() {
    if (widget.job.canStart) {
      return Icons.play_arrow;
    } else if (widget.job.isInProgress) {
      return Icons.stop;
    }
    return Icons.info;
  }

  String _getButtonText() {
    if (widget.job.canStart) {
      return AppStrings.startJob;
    } else if (widget.job.isInProgress) {
      return AppStrings.stopJob;
    }
    return 'Not Available';
  }
}

class _DetailRow extends StatelessWidget {
  final IconData icon;
  final String label;
  final String value;

  const _DetailRow({
    required this.icon,
    required this.label,
    required this.value,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        Icon(
          icon,
          size: 16,
          color: AppTheme.textSecondary,
        ),
        const SizedBox(width: 8),
        Text(
          '$label: ',
          style: Theme.of(context).textTheme.bodySmall?.copyWith(
            color: AppTheme.textSecondary,
            fontWeight: FontWeight.w500,
          ),
        ),
        Expanded(
          child: Text(
            value,
            style: Theme.of(context).textTheme.bodySmall?.copyWith(
              color: AppTheme.textPrimary,
              fontWeight: FontWeight.w400,
            ),
          ),
        ),
      ],
    );
  }
}

class _EmptyJobsWidget extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.all(32.0),
      child: Column(
        children: [
          Container(
            width: 80,
            height: 80,
            decoration: BoxDecoration(
              color: AppTheme.primaryColor.withOpacity(0.1),
              borderRadius: BorderRadius.circular(40),
            ),
            child: const Icon(
              Icons.assignment,
              size: 40,
              color: AppTheme.primaryColor,
            ),
          ),
          const SizedBox(height: 16),
          Text(
            AppStrings.noJobsAvailable,
            style: Theme.of(context).textTheme.titleMedium?.copyWith(
              fontWeight: FontWeight.w600,
              color: AppTheme.textPrimary,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            'Check back later for new job assignments',
            style: Theme.of(context).textTheme.bodyMedium?.copyWith(
              color: AppTheme.textSecondary,
            ),
            textAlign: TextAlign.center,
          ),
        ],
      ),
    );
  }
}