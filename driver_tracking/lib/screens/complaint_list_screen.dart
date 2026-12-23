import 'package:flutter/material.dart';
import '../models/user_model.dart';
import '../services/api_service.dart';
import '../services/localization_service.dart';
import 'complaint_screen.dart';
import 'complaint_detail_screen.dart';

const Color _kDarkBg = Color(0xFF0F172A);
const Color _kLightBg = Color(0xFFF9FAFB);
const Color _kCard = Colors.white;
const Color _kTextDark = Color(0xFF111827);
const Color _kTextMid = Color(0xFF6B7280);
const Color _kBlue = Color(0xFF3B82F6);
const Color _kGreen = Color(0xFF10B981);
const Color _kYellow = Color(0xFFF59E0B);
const Color _kRed = Color(0xFFEF4444);

class ComplaintListScreen extends StatefulWidget {
  final UserModel driver;
  const ComplaintListScreen({super.key, required this.driver});

  @override
  State<ComplaintListScreen> createState() => _ComplaintListScreenState();
}

class _ComplaintListScreenState extends State<ComplaintListScreen> with TickerProviderStateMixin {
  List<Map<String, dynamic>> _complaints = [];
  List<Map<String, dynamic>> _filteredComplaints = [];
  bool _isLoading = true;
  bool _showFilters = false;
  int _notificationCount = 0;
  
  // Filter options
  String? _selectedCategory;
  String? _selectedPriority;
  DateTime? _startDate;
  DateTime? _endDate;
  
  // Animation controllers
  late AnimationController _filterAnimController;
  late Animation<double> _filterAnimation;
  late AnimationController _listAnimController;

  final List<String> _categories = [
    'all',
    'category_general',
    'category_vehicle_issue',
    'category_route_problem',
    'category_safety_concern',
    'category_payment_issue',
    'category_manager_behavior',
    'category_other',
  ];

  final List<String> _priorities = [
    'all',
    'low',
    'medium',
    'high',
  ];

  @override
  void initState() {
    super.initState();
    _filterAnimController = AnimationController(
      duration: const Duration(milliseconds: 300),
      vsync: this,
    );
    _filterAnimation = CurvedAnimation(
      parent: _filterAnimController,
      curve: Curves.easeInOut,
    );
    _listAnimController = AnimationController(
      duration: const Duration(milliseconds: 400),
      vsync: this,
    );
    _loadComplaints();
  }

  @override
  void dispose() {
    _filterAnimController.dispose();
    _listAnimController.dispose();
    super.dispose();
  }

  Future<void> _loadComplaints() async {
    setState(() => _isLoading = true);
    try {
      final complaints = await ApiService.getDriverComplaints(widget.driver.id);
      
      // Check for notifications
      final notifications = await ApiService.checkComplaintNotifications(widget.driver.id);
      
      if (mounted) {
        setState(() {
          _complaints = complaints;
          _notificationCount = notifications['count'] ?? 0;
          _applyFilters();
          _isLoading = false;
        });
        _listAnimController.forward(from: 0);
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error: ${e.toString()}'), backgroundColor: _kRed),
        );
      }
    }
  }

  void _applyFilters() {
    _filteredComplaints = _complaints.where((complaint) {
      // Category filter - translate key to actual value
      if (_selectedCategory != null && _selectedCategory != 'all') {
        String actualCategory = _getCategoryValue(_selectedCategory!);
        if (complaint['category'] != actualCategory) return false;
      }

      // Priority filter
      if (_selectedPriority != null && _selectedPriority != 'all') {
        if ((complaint['priority'] ?? 'medium').toLowerCase() != _selectedPriority!.toLowerCase()) return false;
      }

      // Date range filter
      if (_startDate != null || _endDate != null) {
        try {
          final complaintDate = DateTime.parse(complaint['created_at']);
          if (_startDate != null && complaintDate.isBefore(_startDate!)) return false;
          if (_endDate != null && complaintDate.isAfter(_endDate!.add(const Duration(days: 1)))) return false;
        } catch (e) {
          // Skip date filtering if parsing fails
        }
      }

      return true;
    }).toList();
  }
  
  // Helper method to convert translation key to actual category value
  String _getCategoryValue(String key) {
    switch (key) {
      case 'category_general': return 'General';
      case 'category_vehicle_issue': return 'Vehicle Issue';
      case 'category_route_problem': return 'Route Problem';
      case 'category_safety_concern': return 'Safety Concern';
      case 'category_payment_issue': return 'Payment Issue';
      case 'category_manager_behavior': return 'Manager Behavior';
      case 'category_other': return 'Other';
      default: return key;
    }
  }

  void _toggleFilters() {
    setState(() {
      _showFilters = !_showFilters;
      if (_showFilters) {
        _filterAnimController.forward();
      } else {
        _filterAnimController.reverse();
      }
    });
  }

  void _clearFilters() {
    setState(() {
      _selectedCategory = null;
      _selectedPriority = null;
      _startDate = null;
      _endDate = null;
      _applyFilters();
    });
  }

  Future<void> _selectDateRange() async {
    final DateTimeRange? picked = await showDateRangePicker(
      context: context,
      firstDate: DateTime(2020),
      lastDate: DateTime.now(),
      builder: (context, child) {
        return Theme(
          data: Theme.of(context).copyWith(
            colorScheme: ColorScheme.light(
              primary: _kBlue,
              onPrimary: Colors.white,
              surface: Colors.white,
            ),
          ),
          child: child!,
        );
      },
    );

    if (picked != null) {
      setState(() {
        _startDate = picked.start;
        _endDate = picked.end;
        _applyFilters();
      });
    }
  }

  Color _getStatusColor(String status) {
    switch (status.toLowerCase()) {
      case 'pending':
        return const Color(0xFFF59E0B); // Orange
      case 'in_progress':
        return _kBlue; // Blue
      case 'resolved':
        return _kGreen; // Green
      case 'rejected':
        return _kRed; // Red
      default:
        return _kYellow;
    }
  }

  IconData _getCategoryIcon(String category) {
    switch (category) {
      case 'Vehicle Issue':
        return Icons.directions_car;
      case 'Route Problem':
        return Icons.route;
      case 'Safety Concern':
        return Icons.security;
      case 'Payment Issue':
        return Icons.attach_money;
      case 'Manager Behavior':
        return Icons.person;
      default:
        return Icons.info;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: _kLightBg,
      appBar: AppBar(
        backgroundColor: Colors.transparent,
        foregroundColor: Colors.white,
        elevation: 0,
        flexibleSpace: Container(
          decoration: BoxDecoration(
            gradient: LinearGradient(
              begin: Alignment.topLeft,
              end: Alignment.bottomRight,
              colors: [_kDarkBg, _kDarkBg.withOpacity(0.8)],
            ),
          ),
        ),
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_ios_rounded),
          onPressed: () => Navigator.pop(context),
        ),
        title: ShaderMask(
          shaderCallback: (bounds) => LinearGradient(
            colors: [const Color(0xFFFFD700), Colors.white],
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
          ).createShader(bounds),
          child: Text(
            'complaints'.tr(context),
            style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w900, fontSize: 22, letterSpacing: -0.5),
          ),
        ),
        actions: [
          // Filter toggle button
          Stack(
            alignment: Alignment.center,
            children: [
              IconButton(
                icon: Icon(_showFilters ? Icons.filter_alt : Icons.filter_alt_outlined),
                onPressed: _toggleFilters,
              ),
              if (_selectedCategory != null || _selectedPriority != null || _startDate != null)
                Positioned(
                  right: 8,
                  top: 8,
                  child: Container(
                    width: 8,
                    height: 8,
                    decoration: BoxDecoration(
                      color: _kRed,
                      shape: BoxShape.circle,
                    ),
                  ),
                ),
            ],
          ),
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: _loadComplaints,
          ),
        ],
      ),
      body: Column(
        children: [
          // New Complaint Button (after header) - Right aligned
          Padding(
            padding: const EdgeInsets.fromLTRB(16, 16, 16, 8),
            child: Align(
              alignment: Alignment.centerRight,
              child: Container(
                decoration: BoxDecoration(
                  borderRadius: BorderRadius.circular(30),
                  gradient: LinearGradient(
                    begin: Alignment.topLeft,
                    end: Alignment.bottomRight,
                    colors: [_kDarkBg, _kDarkBg.withOpacity(0.8)],
                  ),
                  boxShadow: [
                    BoxShadow(
                      color: _kDarkBg.withOpacity(0.3),
                      blurRadius: 12,
                      offset: const Offset(0, 4),
                    ),
                  ],
                ),
                child: Material(
                  color: Colors.transparent,
                  child: InkWell(
                    onTap: () async {
                      final result = await Navigator.push(
                        context,
                        MaterialPageRoute(builder: (_) => ComplaintScreen(driver: widget.driver)),
                      );
                      if (result == true) {
                        _loadComplaints();
                      }
                    },
                    borderRadius: BorderRadius.circular(30),
                    child: Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
                      child: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          const Icon(Icons.add_rounded, color: Colors.white, size: 20),
                          const SizedBox(width: 8),
                          Text(
                            'new_complaint'.tr(context),
                            style: const TextStyle(
                              fontSize: 15,
                              fontWeight: FontWeight.w700,
                              color: Colors.white,
                              letterSpacing: 0.3,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                ),
              ),
            ),
          ),
          // Filter Panel
          SizeTransition(
            sizeFactor: _filterAnimation,
            child: Container(
              decoration: BoxDecoration(
                color: _kCard,
                boxShadow: [
                  BoxShadow(
                    color: Colors.black.withOpacity(0.08),
                    blurRadius: 12,
                    offset: const Offset(0, 4),
                  ),
                ],
              ),
              child: Column(
                children: [
                  Padding(
                    padding: const EdgeInsets.all(16),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          children: [
                            Icon(Icons.filter_list, color: _kBlue, size: 20),
                            const SizedBox(width: 8),
                            const Text(
                              'Filter Complaints',
                              style: TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.w900,
                                color: _kTextDark,
                              ),
                            ),
                            const Spacer(),
                            if (_selectedCategory != null || _selectedPriority != null || _startDate != null)
                              TextButton.icon(
                                onPressed: _clearFilters,
                                icon: Icon(Icons.clear, size: 16, color: _kRed),
                                label: Text('Clear', style: TextStyle(color: _kRed, fontWeight: FontWeight.w700)),
                              ),
                          ],
                        ),
                        const SizedBox(height: 16),

                        // Category Filter
                        Text(
                          'category'.tr(context),
                          style: const TextStyle(
                            fontSize: 12,
                            fontWeight: FontWeight.w700,
                            color: _kTextMid,
                          ),
                        ),
                        const SizedBox(height: 8),
                        SizedBox(
                          height: 40,
                          child: ListView.builder(
                            scrollDirection: Axis.horizontal,
                            itemCount: _categories.length,
                            itemBuilder: (context, index) {
                              final categoryKey = _categories[index];
                              final isSelected = _selectedCategory == categoryKey || 
                                                (_selectedCategory == null && categoryKey == 'all');
                              return Padding(
                                padding: const EdgeInsets.only(right: 8),
                                child: AnimatedContainer(
                                  duration: const Duration(milliseconds: 200),
                                  child: FilterChip(
                                    selected: isSelected,
                                    label: Text(categoryKey.tr(context)),
                                    onSelected: (selected) {
                                      setState(() {
                                        _selectedCategory = categoryKey == 'all' ? null : categoryKey;
                                        _applyFilters();
                                      });
                                    },
                                    backgroundColor: _kLightBg,
                                    selectedColor: _kBlue.withOpacity(0.2),
                                    checkmarkColor: _kBlue,
                                    labelStyle: TextStyle(
                                      color: isSelected ? _kBlue : _kTextMid,
                                      fontWeight: FontWeight.w700,
                                      fontSize: 13,
                                    ),
                                    side: BorderSide(
                                      color: isSelected ? _kBlue : Colors.grey[300]!,
                                      width: isSelected ? 2 : 1,
                                    ),
                                  ),
                                ),
                              );
                            },
                          ),
                        ),
                        const SizedBox(height: 16),

                        // Priority Filter
                        Text(
                          'priority'.tr(context),
                          style: const TextStyle(
                            fontSize: 12,
                            fontWeight: FontWeight.w700,
                            color: _kTextMid,
                          ),
                        ),
                        const SizedBox(height: 8),
                        Row(
                          children: _priorities.map((priorityKey) {
                            final isSelected = _selectedPriority == priorityKey || 
                                             (_selectedPriority == null && priorityKey == 'all');
                            final color = priorityKey == 'high' ? _kRed : 
                                        priorityKey == 'medium' ? _kYellow : 
                                        priorityKey == 'low' ? _kGreen : _kBlue;
                            
                            return Expanded(
                              child: Padding(
                                padding: const EdgeInsets.symmetric(horizontal: 4),
                                child: AnimatedContainer(
                                  duration: const Duration(milliseconds: 200),
                                  child: GestureDetector(
                                    onTap: () {
                                      setState(() {
                                        _selectedPriority = priorityKey == 'all' ? null : priorityKey;
                                        _applyFilters();
                                      });
                                    },
                                    child: Container(
                                      padding: const EdgeInsets.symmetric(vertical: 10),
                                      decoration: BoxDecoration(
                                        color: isSelected ? color.withOpacity(0.15) : _kLightBg,
                                        borderRadius: BorderRadius.circular(10),
                                        border: Border.all(
                                          color: isSelected ? color : Colors.grey[300]!,
                                          width: isSelected ? 2 : 1,
                                        ),
                                      ),
                                      child: Row(
                                        mainAxisAlignment: MainAxisAlignment.center,
                                        children: [
                                          if (priorityKey != 'all')
                                            Icon(Icons.flag, color: color, size: 16),
                                          if (priorityKey != 'all')
                                            const SizedBox(width: 4),
                                          Text(
                                            priorityKey.tr(context),
                                            style: TextStyle(
                                              fontSize: 12,
                                              fontWeight: FontWeight.w900,
                                              color: isSelected ? color : _kTextMid,
                                            ),
                                          ),
                                        ],
                                      ),
                                    ),
                                  ),
                                ),
                              ),
                            );
                          }).toList(),
                        ),
                        const SizedBox(height: 16),

                        // Date Range Filter
                        const Text(
                          'Date Range',
                          style: TextStyle(
                            fontSize: 12,
                            fontWeight: FontWeight.w700,
                            color: _kTextMid,
                          ),
                        ),
                        const SizedBox(height: 8),
                        InkWell(
                          onTap: _selectDateRange,
                          child: Container(
                            padding: const EdgeInsets.all(14),
                            decoration: BoxDecoration(
                              color: _startDate != null ? _kBlue.withOpacity(0.1) : _kLightBg,
                              borderRadius: BorderRadius.circular(10),
                              border: Border.all(
                                color: _startDate != null ? _kBlue : Colors.grey[300]!,
                                width: _startDate != null ? 2 : 1,
                              ),
                            ),
                            child: Row(
                              children: [
                                Icon(
                                  Icons.date_range,
                                  color: _startDate != null ? _kBlue : _kTextMid,
                                  size: 20,
                                ),
                                const SizedBox(width: 12),
                                Expanded(
                                  child: Text(
                                    _startDate != null && _endDate != null
                                        ? '${_formatDate(_startDate.toString())} - ${_formatDate(_endDate.toString())}'
                                        : 'Select date range',
                                    style: TextStyle(
                                      fontSize: 14,
                                      fontWeight: FontWeight.w600,
                                      color: _startDate != null ? _kBlue : _kTextMid,
                                    ),
                                  ),
                                ),
                                if (_startDate != null)
                                  GestureDetector(
                                    onTap: () {
                                      setState(() {
                                        _startDate = null;
                                        _endDate = null;
                                        _applyFilters();
                                      });
                                    },
                                    child: Icon(Icons.close, color: _kRed, size: 20),
                                  ),
                              ],
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),
          ),

          // Complaints List
          Expanded(
            child: _isLoading
                ? const Center(child: CircularProgressIndicator())
                : _filteredComplaints.isEmpty
                    ? Center(
                        child: Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            Icon(
                              _selectedCategory != null || _selectedPriority != null || _startDate != null
                                  ? Icons.search_off
                                  : Icons.check_circle_outline,
                              size: 80,
                              color: _kTextMid.withOpacity(0.5),
                            ),
                            const SizedBox(height: 16),
                            Text(
                              _selectedCategory != null || _selectedPriority != null || _startDate != null
                                  ? 'No complaints match filters'
                                  : 'No complaints yet',
                              style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600, color: _kTextMid),
                            ),
                            const SizedBox(height: 8),
                            Text(
                              _selectedCategory != null || _selectedPriority != null || _startDate != null
                                  ? 'Try adjusting your filters'
                                  : 'You have not submitted any complaints',
                              style: TextStyle(fontSize: 14, color: _kTextMid.withOpacity(0.7)),
                            ),
                            if (_selectedCategory != null || _selectedPriority != null || _startDate != null) ...[
                              const SizedBox(height: 16),
                              ElevatedButton.icon(
                                onPressed: _clearFilters,
                                icon: const Icon(Icons.clear_all),
                                label: const Text('Clear Filters'),
                                style: ElevatedButton.styleFrom(
                                  backgroundColor: _kBlue,
                                  foregroundColor: Colors.white,
                                  padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 12),
                                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                                ),
                              ),
                            ],
                          ],
                        ),
                      )
                    : RefreshIndicator(
                        onRefresh: _loadComplaints,
                        child: ListView.builder(
                          padding: const EdgeInsets.all(16),
                          itemCount: _filteredComplaints.length,
                          itemBuilder: (context, index) {
                            return FadeTransition(
                              opacity: Tween<double>(begin: 0, end: 1).animate(
                                CurvedAnimation(
                                  parent: _listAnimController,
                                  curve: Interval(
                                    (index / _filteredComplaints.length) * 0.5,
                                    ((index + 1) / _filteredComplaints.length) * 0.5 + 0.5,
                                    curve: Curves.easeOut,
                                  ),
                                ),
                              ),
                              child: SlideTransition(
                                position: Tween<Offset>(
                                  begin: const Offset(0.3, 0),
                                  end: Offset.zero,
                                ).animate(
                                  CurvedAnimation(
                                    parent: _listAnimController,
                                    curve: Interval(
                                      (index / _filteredComplaints.length) * 0.5,
                                      ((index + 1) / _filteredComplaints.length) * 0.5 + 0.5,
                                      curve: Curves.easeOut,
                                    ),
                                  ),
                                ),
                                child: _buildComplaintCard(_filteredComplaints[index]),
                              ),
                            );
                          },
                        ),
                      ),
          ),
        ],
      ),
    );
  }

  Widget _buildComplaintCard(Map<String, dynamic> complaint) {
    final status = complaint['status'] ?? 'pending';
    final statusColor = _getStatusColor(status);
    final priority = complaint['priority'] ?? 'medium';
    final priorityColor = _getPriorityColor(priority);
    final hasReplies = complaint['has_replies'] ?? false;
    final replyCount = complaint['reply_count'] ?? 0;
    
    return GestureDetector(
      onTap: () {
        Navigator.push(
          context,
          MaterialPageRoute(
            builder: (_) => ComplaintDetailScreen(
              driver: widget.driver,
              complaintId: complaint['id'],
            ),
          ),
        ).then((_) => _loadComplaints());
      },
      child: Container(
        margin: const EdgeInsets.only(bottom: 14),
        decoration: BoxDecoration(
          color: _kCard,
          borderRadius: BorderRadius.circular(16),
          border: Border.all(color: Colors.grey[200]!, width: 1.5),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.06),
              blurRadius: 14,
              offset: const Offset(0, 4),
            ),
          ],
        ),
        child: Column(
          children: [
            // Top section with gradient
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                gradient: LinearGradient(
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                  colors: [
                    _kBlue.withOpacity(0.1),
                    _kBlue.withOpacity(0.04),
                  ],
                ),
                borderRadius: const BorderRadius.vertical(top: Radius.circular(16)),
              ),
              child: Row(
                children: [
                  // Icon with gradient background
                  Container(
                    width: 56,
                    height: 56,
                    decoration: BoxDecoration(
                      gradient: LinearGradient(
                        begin: Alignment.topLeft,
                        end: Alignment.bottomRight,
                        colors: [
                          statusColor.withOpacity(0.2),
                          statusColor.withOpacity(0.1),
                        ],
                      ),
                      borderRadius: BorderRadius.circular(14),
                      boxShadow: [
                        BoxShadow(
                          color: statusColor.withOpacity(0.2),
                          blurRadius: 8,
                          offset: const Offset(0, 2),
                        ),
                      ],
                    ),
                    child: Icon(
                      _getCategoryIcon(complaint['category']),
                      color: statusColor,
                      size: 28,
                    ),
                  ),
                  const SizedBox(width: 14),
                  // Category and subject
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          complaint['category'] ?? 'General',
                          style: const TextStyle(
                            fontSize: 15,
                            fontWeight: FontWeight.w900,
                            color: _kTextDark,
                            letterSpacing: 0.3,
                          ),
                        ),
                        const SizedBox(height: 4),
                        Text(
                          complaint['subject'] ?? '',
                          style: TextStyle(
                            fontSize: 13,
                            fontWeight: FontWeight.w600,
                            color: _kTextMid,
                          ),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ],
                    ),
                  ),
                  // Status badge
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                    decoration: BoxDecoration(
                      color: statusColor,
                      borderRadius: BorderRadius.circular(20),
                      boxShadow: [
                        BoxShadow(
                          color: statusColor.withOpacity(0.3),
                          blurRadius: 8,
                          offset: const Offset(0, 2),
                        ),
                      ],
                    ),
                    child: Text(
                      status.toUpperCase(),
                      style: const TextStyle(
                        fontSize: 10,
                        fontWeight: FontWeight.w900,
                        color: Colors.white,
                        letterSpacing: 0.5,
                      ),
                    ),
                  ),
                ],
              ),
            ),
            // Bottom section with details
            Container(
              padding: const EdgeInsets.all(16),
              child: Row(
                children: [
                  // Priority badge
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                    decoration: BoxDecoration(
                      color: priorityColor.withOpacity(0.15),
                      borderRadius: BorderRadius.circular(10),
                      border: Border.all(color: priorityColor.withOpacity(0.3), width: 1),
                    ),
                    child: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Icon(Icons.flag_rounded, size: 12, color: priorityColor),
                        const SizedBox(width: 4),
                        Text(
                          priority.toUpperCase(),
                          style: TextStyle(
                            fontSize: 10,
                            fontWeight: FontWeight.w900,
                            color: priorityColor,
                            letterSpacing: 0.5,
                          ),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(width: 12),
                  // Date
                  Icon(Icons.access_time_rounded, size: 14, color: _kTextMid),
                  const SizedBox(width: 4),
                  Text(
                    _formatDate(complaint['created_at'] ?? ''),
                    style: TextStyle(
                      fontSize: 12,
                      fontWeight: FontWeight.w600,
                      color: _kTextMid,
                    ),
                  ),
                  const Spacer(),
                  // Reply count
                  if (hasReplies || replyCount > 0)
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                      decoration: BoxDecoration(
                        color: _kBlue.withOpacity(0.15),
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          Icon(Icons.chat_bubble_rounded, size: 12, color: _kBlue),
                          const SizedBox(width: 4),
                          Text(
                            '$replyCount',
                            style: TextStyle(
                              fontSize: 11,
                              fontWeight: FontWeight.w900,
                              color: _kBlue,
                            ),
                          ),
                        ],
                      ),
                    ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Color _getPriorityColor(String priority) {
    switch (priority.toLowerCase()) {
      case 'high':
        return _kRed;
      case 'medium':
        return Color(0xFFF59E0B);
      case 'low':
        return _kGreen;
      default:
        return Color(0xFFF59E0B);
    }
  }

  String _formatDate(String dateStr) {
    try {
      final date = DateTime.parse(dateStr);
      final now = DateTime.now();
      final difference = now.difference(date);

      if (difference.inDays == 0) {
        return 'Today';
      } else if (difference.inDays == 1) {
        return 'Yesterday';
      } else if (difference.inDays < 7) {
        return '${difference.inDays} days ago';
      } else {
        return '${date.day}/${date.month}/${date.year}';
      }
    } catch (e) {
      return dateStr;
    }
  }
}
