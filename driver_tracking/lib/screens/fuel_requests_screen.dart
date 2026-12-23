import 'package:flutter/material.dart';
import 'dart:io';
import 'dart:convert';
import 'package:flutter/services.dart';
import 'package:path_provider/path_provider.dart';
import '../services/localization_service.dart';
import 'package:media_store_plus/media_store_plus.dart';
import 'package:flutter_local_notifications/flutter_local_notifications.dart';
import 'package:pdf/pdf.dart';
import 'package:pdf/widgets.dart' as pw;
import 'package:excel/excel.dart' as excel_pkg;
import 'package:http/http.dart' as http;
import '../models/user_model.dart';
import '../services/api_service.dart';

const Color _kDarkBg = Color(0xFF0F172A);
const Color _kLightBg = Color(0xFFF9FAFB);
const Color _kCard = Colors.white;
const Color _kTextDark = Color(0xFF111827);
const Color _kTextMid = Color(0xFF6B7280);
const Color _kBlue = Color(0xFF3B82F6);
const Color _kGreen = Color(0xFF10B981);
const Color _kGold = Color(0xFFFACC15);
const Color _kRed = Color(0xFFEF4444);

class FuelRequestsScreen extends StatefulWidget {
  final UserModel driver;

  const FuelRequestsScreen({super.key, required this.driver});

  @override
  State<FuelRequestsScreen> createState() => _FuelRequestsScreenState();
}

class _FuelRequestsScreenState extends State<FuelRequestsScreen> {
  bool _isLoading = true;
  List<Map<String, dynamic>> _fuelRequests = [];
  List<Map<String, dynamic>> _filteredRequests = [];
  final TextEditingController _searchController = TextEditingController();
  final FlutterLocalNotificationsPlugin _notificationsPlugin = FlutterLocalNotificationsPlugin();
  String _selectedFilterType = 'all'; // 'all', 'vehicle', 'status', 'date'
  bool _isDropdownOpen = false;

  @override
  void initState() {
    super.initState();
    _loadFuelRequests();
    _searchController.addListener(_filterRequests);
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  String _getSearchHint() {
    switch (_selectedFilterType) {
      case 'vehicle':
        return 'Search by vehicle...';
      case 'status':
        return 'Search by status...';
      case 'date':
        return 'Search by date...';
      default:
        return 'Search all...';
    }
  }

  void _filterRequests() {
    final query = _searchController.text.toLowerCase();
    
    setState(() {
      if (query.isEmpty) {
        _filteredRequests = _fuelRequests;
      } else {
        _filteredRequests = _fuelRequests.where((req) {
          final vehicleName = (req['vehicle_name'] ?? '').toString().toLowerCase();
          final status = (req['status'] ?? '').toString().toLowerCase();
          final requestDate = (req['request_date'] ?? '').toString().toLowerCase();
          
          if (_selectedFilterType == 'vehicle') {
            return vehicleName.contains(query);
          } else if (_selectedFilterType == 'status') {
            return status.contains(query);
          } else if (_selectedFilterType == 'date') {
            return requestDate.contains(query);
          } else {
            return vehicleName.contains(query) ||
                   status.contains(query) ||
                   requestDate.contains(query);
          }
        }).toList();
      }
    });
  }

  void _loadFuelRequests() async {
    setState(() => _isLoading = true);

    try {
      final requests = await ApiService.getDriverFuelRequests(widget.driver.id);
      
      // DEBUG: Print the data to see what we're getting
      print('=== FUEL REQUESTS DATA ===');
      print('Total requests: ${requests.length}');
      if (requests.isNotEmpty) {
        print('First request data: ${requests[0]}');
        print('Keys: ${requests[0].keys.toList()}');
      }
      print('=========================');
      
      if (mounted) {
        setState(() {
          _fuelRequests = requests;
          _filteredRequests = requests;
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Color _getStatusColor(String status) {
    switch (status.toLowerCase()) {
      case 'approved':
        return _kGreen;
      case 'rejected':
        return _kRed;
      case 'completed':
        return _kBlue;
      case 'pending':
        return _kGold;
      default:
        return _kTextMid;
    }
  }

  void _showRequestDetails(Map<String, dynamic> request) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(28)),
      ),
      backgroundColor: _kLightBg,
      builder: (context) => _FuelRequestDetailModal(
        request: request,
        onRefresh: _loadFuelRequests,
      ),
    );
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
            colors: [Color(0xFFFFD700), Colors.white],
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
          ).createShader(bounds),
          child: Text(
            'my_fuel_requests'.tr(context),
            style: const TextStyle(
              color: Colors.white,
              fontWeight: FontWeight.w900,
              fontSize: 22,
              letterSpacing: -0.5,
            ),
          ),
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh_rounded),
            onPressed: _loadFuelRequests,
          ),
        ],
      ),
      body: SafeArea(
        child: Column(
          children: [
            // Search Bar with Filter Dropdown
            Padding(
              padding: const EdgeInsets.fromLTRB(16, 20, 16, 16),
              child: Container(
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: _kDarkBg,
                  borderRadius: BorderRadius.circular(16),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.black.withOpacity(0.1),
                      blurRadius: 12,
                      offset: const Offset(0, 4),
                    ),
                  ],
                ),
                child: SingleChildScrollView(
                  physics: const NeverScrollableScrollPhysics(),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Text(
                        'Find Your Requests',
                        style: TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.w700,
                          color: Colors.white,
                          letterSpacing: 0.5,
                        ),
                      ),
                      const SizedBox(height: 10),
                      Row(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          _buildModernFilterDropdown(),
                          const SizedBox(width: 10),
                          Expanded(
                            child: Container(
                              height: 50,
                              decoration: BoxDecoration(
                                color: _kCard,
                                borderRadius: BorderRadius.circular(14),
                                border: Border.all(
                                  color: _searchController.text.isNotEmpty ? _kBlue : Colors.grey[200]!,
                                  width: 1.5,
                                ),
                                boxShadow: [
                                  BoxShadow(
                                    color: _searchController.text.isNotEmpty
                                        ? _kBlue.withOpacity(0.1)
                                        : Colors.black.withOpacity(0.04),
                                    blurRadius: 12,
                                    offset: const Offset(0, 4),
                                  ),
                                ],
                              ),
                              child: TextField(
                                controller: _searchController,
                                decoration: InputDecoration(
                                  hintText: _getSearchHint(),
                                  hintStyle: TextStyle(color: _kTextMid, fontSize: 13),
                                  prefixIcon: Icon(Icons.search_rounded, color: _kBlue, size: 20),
                                  suffixIcon: _searchController.text.isNotEmpty
                                      ? GestureDetector(
                                          onTap: () {
                                            _searchController.clear();
                                            _filterRequests();
                                          },
                                          child: Icon(Icons.clear_rounded, color: _kTextMid, size: 18),
                                        )
                                      : null,
                                  border: InputBorder.none,
                                  contentPadding: const EdgeInsets.symmetric(horizontal: 0, vertical: 14),
                                ),
                                style: const TextStyle(color: _kTextDark, fontSize: 13, fontWeight: FontWeight.w500),
                                onChanged: (value) {
                                  setState(() {});
                                  _filterRequests();
                                },
                              ),
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
              ),
            ),
            // Content
            Expanded(
              child: _isLoading
                  ? const Center(child: CircularProgressIndicator(color: _kBlue))
                  : _filteredRequests.isEmpty
                      ? _buildEmptyState()
                      : RefreshIndicator(
                          onRefresh: () async => _loadFuelRequests(),
                          color: _kBlue,
                          backgroundColor: _kCard,
                          child: ListView(
                            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                            children: [
                              ...List.generate(
                                _filteredRequests.length,
                                (index) => _buildAnimatedRequestCard(_filteredRequests[index], index),
                              ),
                            ],
                          ),
                        ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildModernFilterDropdown() {
    final filterOptions = [
      {'value': 'all', 'label': 'All', 'icon': Icons.search_rounded, 'color': _kBlue},
      {'value': 'vehicle', 'label': 'Vehicle', 'icon': Icons.local_shipping_rounded, 'color': Colors.orange},
      {'value': 'status', 'label': 'Status', 'icon': Icons.check_circle_rounded, 'color': _kGreen},
      {'value': 'date', 'label': 'Date', 'icon': Icons.calendar_month_rounded, 'color': _kBlue},
    ];

    final currentFilter = filterOptions.firstWhere((f) => f['value'] == _selectedFilterType);

    return Column(
      mainAxisSize: MainAxisSize.min,
      children: [
        GestureDetector(
          onTap: () {
            setState(() => _isDropdownOpen = !_isDropdownOpen);
          },
          child: Container(
            height: 50,
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
            decoration: BoxDecoration(
              color: _kCard,
              borderRadius: BorderRadius.circular(14),
              border: Border.all(
                color: _isDropdownOpen ? _kBlue : Colors.grey[200]!,
                width: 1.5,
              ),
              boxShadow: [
                BoxShadow(
                  color: _isDropdownOpen ? _kBlue.withOpacity(0.15) : Colors.black.withOpacity(0.06),
                  blurRadius: 12,
                  offset: const Offset(0, 4),
                ),
              ],
            ),
            child: Row(
              mainAxisSize: MainAxisSize.min,
              children: [
                Icon(currentFilter['icon'] as IconData, size: 16, color: currentFilter['color'] as Color),
                const SizedBox(width: 6),
                Text(
                  currentFilter['label'].toString(),
                  style: const TextStyle(
                    color: _kTextDark,
                    fontSize: 12,
                    fontWeight: FontWeight.w600,
                  ),
                ),
                const SizedBox(width: 6),
                AnimatedRotation(
                  turns: _isDropdownOpen ? 0.5 : 0,
                  duration: const Duration(milliseconds: 300),
                  child: Icon(
                    Icons.unfold_more_rounded,
                    size: 16,
                    color: _kBlue,
                  ),
                ),
              ],
            ),
          ),
        ),
        if (_isDropdownOpen)
          TweenAnimationBuilder<double>(
            tween: Tween(begin: 0, end: 1),
            duration: const Duration(milliseconds: 200),
            curve: Curves.easeOut,
            builder: (context, value, child) {
              return Opacity(
                opacity: value,
                child: Transform.scale(
                  scale: 0.8 + (value * 0.2),
                  alignment: Alignment.topCenter,
                  child: child,
                ),
              );
            },
            child: Container(
              width: 160,
              margin: const EdgeInsets.only(top: 8),
              decoration: BoxDecoration(
                color: _kCard,
                borderRadius: BorderRadius.circular(14),
                border: Border.all(color: Colors.grey[200]!, width: 1.5),
                boxShadow: [
                  BoxShadow(
                    color: _kBlue.withOpacity(0.2),
                    blurRadius: 16,
                    offset: const Offset(0, 8),
                  ),
                ],
              ),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: List.generate(
                  filterOptions.length,
                  (index) {
                    final option = filterOptions[index];
                    final isSelected = _selectedFilterType == option['value'];
                    return GestureDetector(
                      onTap: () {
                        setState(() {
                          _selectedFilterType = option['value'].toString();
                          _isDropdownOpen = false;
                          _filterRequests();
                        });
                      },
                      child: TweenAnimationBuilder<double>(
                        tween: Tween(begin: 0, end: 1),
                        duration: Duration(milliseconds: 150 + (index * 50)),
                        curve: Curves.easeOut,
                        builder: (context, value, child) {
                          return Transform.translate(
                            offset: Offset(-10 * (1 - value), 0),
                            child: Opacity(
                              opacity: value,
                              child: child,
                            ),
                          );
                        },
                        child: Container(
                          padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                          decoration: BoxDecoration(
                            color: isSelected ? _kBlue.withOpacity(0.1) : Colors.transparent,
                            border: Border(
                              bottom: index < filterOptions.length - 1
                                  ? BorderSide(color: Colors.grey[100]!, width: 1)
                                  : BorderSide.none,
                            ),
                          ),
                          child: Row(
                            children: [
                              Container(
                                width: 28,
                                height: 28,
                                decoration: BoxDecoration(
                                  color: (option['color'] as Color).withOpacity(0.15),
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                child: Center(
                                  child: Icon(
                                    option['icon'] as IconData,
                                    size: 14,
                                    color: option['color'] as Color,
                                  ),
                                ),
                              ),
                              const SizedBox(width: 8),
                              Expanded(
                                child: Text(
                                  option['label'].toString(),
                                  style: TextStyle(
                                    fontSize: 12,
                                    fontWeight: isSelected ? FontWeight.w700 : FontWeight.w500,
                                    color: isSelected ? _kBlue : _kTextDark,
                                  ),
                                ),
                              ),
                              if (isSelected)
                                Icon(Icons.check_rounded, size: 14, color: _kBlue),
                            ],
                          ),
                        ),
                      ),
                    );
                  },
                ),
              ),
            ),
          ),
      ],
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Container(
            width: 120,
            height: 120,
            decoration: BoxDecoration(
              gradient: LinearGradient(
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
                colors: [
                  _kBlue.withOpacity(0.15),
                  _kBlue.withOpacity(0.05),
                ],
              ),
              borderRadius: BorderRadius.circular(30),
            ),
            child: Icon(Icons.local_gas_station_rounded, size: 60, color: _kBlue),
          ),
          const SizedBox(height: 24),
          Text(
            'No Fuel Requests Yet',
            style: TextStyle(
              fontSize: 20,
              fontWeight: FontWeight.w900,
              color: _kTextDark,
              letterSpacing: -0.5,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            'Your fuel requests will appear here',
            style: TextStyle(
              fontSize: 14,
              color: _kTextMid,
              fontWeight: FontWeight.w500,
            ),
          ),
          const SizedBox(height: 20),
          GestureDetector(
            onTap: _loadFuelRequests,
            child: Container(
              padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 10),
              decoration: BoxDecoration(
                color: _kBlue,
                borderRadius: BorderRadius.circular(10),
              ),
              child: const Text(
                'Refresh',
                style: TextStyle(
                  color: Colors.white,
                  fontWeight: FontWeight.w600,
                  fontSize: 13,
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildAnimatedRequestCard(Map<String, dynamic> request, int index) {
    return TweenAnimationBuilder<double>(
      tween: Tween(begin: 0.0, end: 1.0),
      duration: Duration(milliseconds: 300 + (index * 100)),
      curve: Curves.easeOutCubic,
      builder: (context, value, child) {
        return Transform.translate(
          offset: Offset(0, (1 - value) * 30),
          child: Opacity(
            opacity: value,
            child: child,
          ),
        );
      },
      child: _buildRequestCard(request),
    );
  }

  Widget _buildRequestCard(Map<String, dynamic> request) {
    final status = request['status'] ?? 'pending';
    final statusColor = _getStatusColor(status);

    return GestureDetector(
      onTap: () => _showRequestDetails(request),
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
                    child: Icon(Icons.local_gas_station_rounded, color: statusColor, size: 28),
                  ),
                  const SizedBox(width: 14),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          request['vehicle_name'] ?? 'Unknown Vehicle',
                          style: const TextStyle(
                            fontSize: 14,
                            fontWeight: FontWeight.w800,
                            color: _kTextDark,
                            letterSpacing: -0.3,
                          ),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                        const SizedBox(height: 4),
                        Text(
                          '${request['liters_requested'] ?? 0} Liters',
                          style: const TextStyle(
                            fontSize: 12,
                            fontWeight: FontWeight.w600,
                            color: _kTextMid,
                          ),
                        ),
                        const SizedBox(height: 6),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                          decoration: BoxDecoration(
                            gradient: LinearGradient(
                              colors: [
                                statusColor.withOpacity(0.2),
                                statusColor.withOpacity(0.1),
                              ],
                            ),
                            borderRadius: BorderRadius.circular(8),
                            border: Border.all(color: statusColor.withOpacity(0.3), width: 1),
                          ),
                          child: Text(
                            status.toUpperCase(),
                            style: TextStyle(
                              color: statusColor,
                              fontSize: 9,
                              fontWeight: FontWeight.w700,
                              letterSpacing: 0.5,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                  Icon(Icons.chevron_right_rounded, color: _kBlue, size: 24),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}

// Fuel Request Detail Modal - Shows request details and images if completed
class _FuelRequestDetailModal extends StatelessWidget {
  final Map<String, dynamic> request;
  final VoidCallback onRefresh;

  const _FuelRequestDetailModal({
    required this.request,
    required this.onRefresh,
  });

  Color _getStatusColor(String status) {
    switch (status.toLowerCase()) {
      case 'approved':
        return _kGreen;
      case 'rejected':
        return _kRed;
      case 'completed':
        return _kBlue;
      case 'pending':
        return _kGold;
      default:
        return _kTextMid;
    }
  }

  @override
  Widget build(BuildContext context) {
    final status = request['status'] ?? 'pending';
    final statusColor = _getStatusColor(status);
    
    // Check for receipt_path field (from Laravel backend)
    final receiptPath = request['receipt_path'];
    final hasReceipt = receiptPath != null && receiptPath.toString().isNotEmpty;
    
    // DEBUG: Print request data
    print('=== FUEL REQUEST DETAIL ===');
    print('Request ID: ${request['id']}');
    print('Status: $status');
    print('Receipt Path: $receiptPath');
    print('Has Receipt: $hasReceipt');
    print('All keys: ${request.keys.toList()}');
    print('=========================');

    return DraggableScrollableSheet(
      expand: false,
      initialChildSize: 0.75,
      minChildSize: 0.5,
      maxChildSize: 0.9,
      builder: (context, scrollController) => SingleChildScrollView(
        controller: scrollController,
        child: Container(
          padding: const EdgeInsets.fromLTRB(16, 24, 16, 32),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Header
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text(
                    'Request Details',
                    style: TextStyle(
                      fontSize: 24,
                      fontWeight: FontWeight.w900,
                      color: _kTextDark,
                      letterSpacing: -0.5,
                    ),
                  ),
                  GestureDetector(
                    onTap: () => Navigator.pop(context),
                    child: Container(
                      width: 40,
                      height: 40,
                      decoration: BoxDecoration(
                        color: Colors.grey[100],
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: const Center(
                        child: Icon(Icons.close_rounded, color: _kTextDark, size: 20),
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 20),

              // TABLE CONTAINER
              Container(
                decoration: BoxDecoration(
                  color: _kCard,
                  borderRadius: BorderRadius.circular(16),
                  border: Border.all(color: Colors.grey[200]!, width: 1),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.black.withOpacity(0.06),
                      blurRadius: 12,
                      offset: const Offset(0, 4),
                    ),
                  ],
                ),
                child: Column(
                  children: [
                    // Table Header
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
                      decoration: BoxDecoration(
                        gradient: LinearGradient(
                          begin: Alignment.topLeft,
                          end: Alignment.bottomRight,
                          colors: [_kDarkBg, _kDarkBg.withOpacity(0.9)],
                        ),
                        borderRadius: const BorderRadius.vertical(top: Radius.circular(16)),
                      ),
                      child: Row(
                        children: [
                          Icon(Icons.table_rows_rounded, color: Colors.white, size: 18),
                          const SizedBox(width: 10),
                          const Expanded(
                            child: Text(
                              'Parameter',
                              style: TextStyle(
                                fontSize: 12,
                                fontWeight: FontWeight.w700,
                                color: Colors.white,
                                letterSpacing: 0.5,
                              ),
                            ),
                          ),
                          const Text(
                            'Value',
                            style: TextStyle(
                              fontSize: 12,
                              fontWeight: FontWeight.w700,
                              color: Colors.white,
                              letterSpacing: 0.5,
                            ),
                          ),
                        ],
                      ),
                    ),

                    // Table Rows
                    ..._buildTableRows(request, statusColor),
                  ],
                ),
              ),
              const SizedBox(height: 24),

              // IMAGES/RECEIPT SECTION - Show if has receipt
              if (hasReceipt) ...[
                Row(
                  children: [
                    Icon(Icons.receipt_long_rounded, color: _kBlue, size: 20),
                    const SizedBox(width: 8),
                    Text(
                      'RECEIPT',
                      style: TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w700,
                        color: _kTextDark,
                        letterSpacing: 0.5,
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 12),
                // Single large image display
                Container(
                  decoration: BoxDecoration(
                    color: _kCard,
                    borderRadius: BorderRadius.circular(16),
                    border: Border.all(color: Colors.grey[200]!, width: 1),
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withOpacity(0.06),
                        blurRadius: 12,
                        offset: const Offset(0, 4),
                      ),
                    ],
                  ),
                  padding: const EdgeInsets.all(16),
                  child: Builder(
                    builder: (context) {
                      // Get receipt image URL from receipt_path field
                      final imageUrl = receiptPath.toString();
                      
                      // Construct full URL if it's a relative path
                      String fullImageUrl = imageUrl;
                      if (!imageUrl.startsWith('http')) {
                        // Remove '/api/mobile' from base URL to get root URL
                        final rootUrl = ApiService.baseUrl.replaceAll('/api/mobile', '');
                        fullImageUrl = '$rootUrl/storage/$imageUrl';
                      }
                      
                      print('Loading receipt image from: $fullImageUrl');
                      
                      return Column(
                        children: [
                          // Main receipt image
                          GestureDetector(
                            onTap: () => _showFullImage(context, fullImageUrl),
                            child: ClipRRect(
                              borderRadius: BorderRadius.circular(12),
                              child: Image.network(
                                fullImageUrl,
                                fit: BoxFit.contain,
                                height: 400,
                                width: double.infinity,
                                errorBuilder: (context, error, stackTrace) {
                                  print('Error loading receipt image: $error');
                                  print('Image URL: $fullImageUrl');
                                  return Container(
                                    height: 400,
                                    color: Colors.grey[100],
                                    child: Column(
                                      mainAxisAlignment: MainAxisAlignment.center,
                                      children: [
                                        Icon(Icons.broken_image_rounded, color: Colors.grey[400], size: 60),
                                        const SizedBox(height: 8),
                                        Text('Failed to load receipt image', style: TextStyle(color: Colors.grey[500])),
                                        const SizedBox(height: 4),
                                        Text(fullImageUrl, style: TextStyle(color: Colors.grey[400], fontSize: 10)),
                                      ],
                                    ),
                                  );
                                },
                              ),
                            ),
                          ),
                        ],
                      );
                    },
                  ),
                ),
              ],

              // INFO NOTE - Show if no receipt
              if (!hasReceipt) ...[
                const SizedBox(height: 8),
                Container(
                  padding: const EdgeInsets.all(16),
                  decoration: BoxDecoration(
                    color: _kBlue.withOpacity(0.1),
                    borderRadius: BorderRadius.circular(14),
                    border: Border.all(color: _kBlue.withOpacity(0.3), width: 1.5),
                  ),
                  child: Row(
                    children: [
                      Icon(Icons.info_outline_rounded, color: _kBlue, size: 24),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Text(
                          'Receipt image not uploaded yet',
                          style: TextStyle(
                            fontSize: 13,
                            color: _kBlue,
                            fontWeight: FontWeight.w600,
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
                
                // UPLOAD BUTTON - Show ONLY when approved/accepted
                if (status.toLowerCase() == 'approved' || status.toLowerCase() == 'accepted') ...[
                  const SizedBox(height: 24),
                  SizedBox(
                    width: double.infinity,
                    height: 50,
                    child: ElevatedButton(
                      onPressed: () => _showUploadOptions(context, request['id']),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: _kGreen,
                        padding: const EdgeInsets.symmetric(vertical: 14),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(14),
                        ),
                        elevation: 3,
                      ),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          const Icon(Icons.camera_alt_rounded, color: Colors.white, size: 22),
                          const SizedBox(width: 10),
                          const Text(
                            'UPLOAD RECEIPT',
                            style: TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.w700,
                              color: Colors.white,
                              letterSpacing: 0.5,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                ],
              ],
              
              // DOWNLOAD BUTTON - Show ONLY when completed
              if (status.toLowerCase() == 'completed') ...[
                const SizedBox(height: 24),
                SizedBox(
                  width: double.infinity,
                  height: 50,
                  child: ElevatedButton.icon(
                    onPressed: () => _showDownloadOptions(context, request),
                    icon: const Icon(Icons.download_rounded, size: 22),
                    label: const Text(
                      'DOWNLOAD REQUEST',
                      style: TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w700,
                        letterSpacing: 0.5,
                      ),
                    ),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: _kBlue,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(vertical: 14),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(14),
                      ),
                      elevation: 3,
                    ),
                  ),
                ),
              ],
            ],
          ),
        ),
      ),
    );
  }

  void _showDownloadOptions(BuildContext context, Map<String, dynamic> request) {
    showModalBottomSheet(
      context: context,
      backgroundColor: Colors.transparent,
      isScrollControlled: true,
      builder: (context) => Container(
        decoration: BoxDecoration(
          color: _kCard,
          borderRadius: const BorderRadius.vertical(top: Radius.circular(28)),
        ),
        padding: const EdgeInsets.all(20),
        child: SafeArea(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              // Handle bar
              Container(
                width: 40,
                height: 4,
                decoration: BoxDecoration(
                  color: Colors.grey[300],
                  borderRadius: BorderRadius.circular(2),
                ),
              ),
              const SizedBox(height: 16),
              
              // Title
              Row(
                children: [
                  Icon(Icons.download_rounded, color: _kBlue, size: 24),
                  const SizedBox(width: 12),
                  Text(
                    'Download Request',
                    style: TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.w900,
                      color: _kTextDark,
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 16),
              
              // PDF Option (Only Option)
              _buildDownloadOption(
                context: context,
                icon: Icons.picture_as_pdf,
                title: 'Download PDF',
                subtitle: 'Includes receipt image if available',
                color: _kRed,
                onTap: () {
                  Navigator.pop(context);
                  _downloadFuelRequest(context, request, 'pdf');
                },
              ),
              const SizedBox(height: 16),
              
              // Cancel button
              TextButton(
                onPressed: () => Navigator.pop(context),
                child: Text(
                  'CANCEL',
                  style: TextStyle(
                    color: _kTextMid,
                    fontWeight: FontWeight.w600,
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildDownloadOption({
    required BuildContext context,
    required IconData icon,
    required String title,
    required String subtitle,
    required Color color,
    required VoidCallback onTap,
  }) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(14),
      child: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: color.withOpacity(0.1),
          borderRadius: BorderRadius.circular(14),
          border: Border.all(color: color.withOpacity(0.3), width: 1.5),
        ),
        child: Row(
          children: [
            Container(
              width: 48,
              height: 48,
              decoration: BoxDecoration(
                color: color,
                borderRadius: BorderRadius.circular(12),
              ),
              child: Icon(icon, color: Colors.white, size: 24),
            ),
            const SizedBox(width: 16),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    title,
                    style: TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.w700,
                      color: _kTextDark,
                    ),
                  ),
                  Text(
                    subtitle,
                    style: TextStyle(
                      fontSize: 12,
                      color: _kTextMid,
                    ),
                  ),
                ],
              ),
            ),
            Icon(Icons.chevron_right, color: color, size: 24),
          ],
        ),
      ),
    );
  }

  Future<void> _downloadFuelRequest(BuildContext context, Map<String, dynamic> request, String format) async {
    // Show downloading notification
    await _showDownloadNotification('PDF', false);

    try {
      String fileName = 'fuel_request_${request['id']}_${DateTime.now().millisecondsSinceEpoch}.pdf';
      List<int> bytes = await _generatePDF(request);
      
      // Save to Downloads
      final success = await _saveToDownloads(fileName, bytes);
      
      if (success) {
        // Show completion notification
        await _showDownloadNotification('PDF', true);
        
        // Show success message in multiple places for better visibility
        // 1. SnackBar at top (floating)
        ScaffoldMessenger.of(context).clearSnackBars();
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Container(
              padding: const EdgeInsets.symmetric(vertical: 10),
              child: Row(
                children: [
                  Container(
                    width: 44,
                    height: 44,
                    decoration: BoxDecoration(
                      color: Colors.white.withOpacity(0.2),
                      borderRadius: BorderRadius.circular(10),
                    ),
                    child: const Icon(Icons.check_circle_rounded, color: Colors.white, size: 28),
                  ),
                  const SizedBox(width: 14),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        const Text(
                          'Download Successful!',
                          style: TextStyle(
                            fontWeight: FontWeight.w700,
                            fontSize: 16,
                            color: Colors.white,
                          ),
                        ),
                        const SizedBox(height: 2),
                        Text(
                          'Saved as $fileName',
                          style: TextStyle(
                            fontWeight: FontWeight.w500,
                            fontSize: 12,
                            color: Colors.white.withOpacity(0.9),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),
            backgroundColor: _kGreen,
            duration: const Duration(seconds: 8),
            behavior: SnackBarBehavior.floating,
            margin: const EdgeInsets.only(top: 20, left: 16, right: 16),
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(14),
            ),
            elevation: 10,
            dismissDirection: DismissDirection.up,
          ),
        );
        
        // 2. Close modal after short delay to show message
        Future.delayed(const Duration(milliseconds: 500), () {
          if (Navigator.canPop(context)) {
            Navigator.pop(context); // Close download options modal
          }
        });
        
        print('✓ Download completed and success message shown');
      } else {
        throw Exception('Failed to save file to Downloads');
      }
    } catch (e) {
      print('❌ Download error: $e');
      ScaffoldMessenger.of(context).clearSnackBars();
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Row(
            children: [
              const Icon(Icons.error_rounded, color: Colors.white, size: 24),
              const SizedBox(width: 12),
              Expanded(
                child: Text(
                  'Error: ${e.toString()}',
                  style: const TextStyle(fontWeight: FontWeight.w600, fontSize: 14),
                ),
              ),
            ],
          ),
          backgroundColor: _kRed,
          behavior: SnackBarBehavior.floating,
          margin: const EdgeInsets.only(top: 20, left: 16, right: 16),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(14),
          ),
          duration: const Duration(seconds: 6),
        ),
      );
    }
  }

  String _generateCSV(Map<String, dynamic> request) {
    final buffer = StringBuffer();
    buffer.writeln('Fuel Request Details');
    buffer.writeln('');
    buffer.writeln('Parameter,Value');
    buffer.writeln('Request ID,${request['id']}');
    buffer.writeln('Vehicle Name,${request['vehicle_name'] ?? 'Unknown'}');
    buffer.writeln('Request Date,${request['requested_at'] ?? request['created_at'] ?? 'N/A'}');
    buffer.writeln('Liters Requested,${request['liters_requested']} L');
    buffer.writeln('Current Fuel Level,${request['current_fuel_level']} L');
    buffer.writeln('Current Mileage,${request['current_mileage'] ?? 'N/A'} km');
    buffer.writeln('Price per Liter,\$${request['price_per_liter'] ?? 'N/A'}');
    buffer.writeln('Total Price,\$${request['total_price'] ?? 'N/A'}');
    buffer.writeln('Reason,${request['reason'] ?? 'N/A'}');
    buffer.writeln('Status,${request['status'] ?? 'pending'}');
    if (request['approved_by'] != null) {
      buffer.writeln('Approved By,${request['approved_by']}');
    }
    if (request['approved_date'] != null) {
      buffer.writeln('Approved Date,${request['approved_date']}');
    }
    if (request['fuel_given_date'] != null) {
      buffer.writeln('Fuel Given Date,${request['fuel_given_date']}');
    }
    buffer.writeln('');
    buffer.writeln('Generated on,${DateTime.now().toString()}');
    return buffer.toString();
  }

  Future<List<int>> _generateExcel(Map<String, dynamic> request) async {
    var excel = excel_pkg.Excel.createExcel();
    var sheet = excel['Fuel Request'];
    
    // Header
    var headerCell = sheet.cell(excel_pkg.CellIndex.indexByString('A1'));
    headerCell.value = excel_pkg.TextCellValue('Fuel Request Details');
    
    // Merge header cells
    sheet.merge(excel_pkg.CellIndex.indexByString('A1'), excel_pkg.CellIndex.indexByString('B1'));
    
    // Add data rows
    int row = 3;
    _addExcelRow(sheet, row++, 'Parameter', 'Value');
    _addExcelRow(sheet, row++, 'Request ID', request['id'].toString());
    _addExcelRow(sheet, row++, 'Vehicle Name', request['vehicle_name'] ?? 'Unknown');
    _addExcelRow(sheet, row++, 'Request Date', request['requested_at'] ?? request['created_at'] ?? 'N/A');
    _addExcelRow(sheet, row++, 'Liters Requested', '${request['liters_requested']} L');
    _addExcelRow(sheet, row++, 'Current Fuel Level', '${request['current_fuel_level']} L');
    _addExcelRow(sheet, row++, 'Current Mileage', '${request['current_mileage'] ?? 'N/A'} km');
    _addExcelRow(sheet, row++, 'Price per Liter', '\$${request['price_per_liter'] ?? 'N/A'}');
    _addExcelRow(sheet, row++, 'Total Price', '\$${request['total_price'] ?? 'N/A'}');
    _addExcelRow(sheet, row++, 'Reason', request['reason'] ?? 'N/A');
    _addExcelRow(sheet, row++, 'Status', request['status'] ?? 'pending');
    
    if (request['approved_by'] != null) {
      _addExcelRow(sheet, row++, 'Approved By', request['approved_by'].toString());
    }
    if (request['approved_date'] != null) {
      _addExcelRow(sheet, row++, 'Approved Date', request['approved_date'].toString());
    }
    if (request['fuel_given_date'] != null) {
      _addExcelRow(sheet, row++, 'Fuel Given Date', request['fuel_given_date'].toString());
    }
    
    row++;
    _addExcelRow(sheet, row, 'Generated on', DateTime.now().toString());
    
    return excel.encode()!;
  }

  void _addExcelRow(excel_pkg.Sheet sheet, int rowIndex, String label, String value) {
    var labelCell = sheet.cell(excel_pkg.CellIndex.indexByColumnRow(columnIndex: 0, rowIndex: rowIndex));
    var valueCell = sheet.cell(excel_pkg.CellIndex.indexByColumnRow(columnIndex: 1, rowIndex: rowIndex));
    
    labelCell.value = excel_pkg.TextCellValue(label);
    valueCell.value = excel_pkg.TextCellValue(value);
  }

  Future<List<int>> _generatePDF(Map<String, dynamic> request) async {
    final pdf = pw.Document();
    
    // Check if there's a receipt image
    final receiptPath = request['receipt_path'];
    final hasReceipt = receiptPath != null && receiptPath.toString().isNotEmpty;
    pw.ImageProvider? receiptImage;
    
    print('=== PDF GENERATION ===');
    print('Request data: $request');
    print('Receipt path: $receiptPath');
    print('Has receipt: $hasReceipt');
    
    // Try to load receipt image if exists
    if (hasReceipt) {
      try {
        // Use the actual server URL from ApiService base URL
        final serverUrl = ApiService.baseUrl.replaceAll('/api/mobile', '');
        final imageUrl = '$serverUrl/storage/$receiptPath';
        print('Loading receipt image from: $imageUrl');
        
        final response = await http.get(Uri.parse(imageUrl));
        print('Image response status: ${response.statusCode}');
        print('Image response headers: ${response.headers}');
        print('Image size: ${response.bodyBytes.length} bytes');
        
        if (response.statusCode == 200 && response.bodyBytes.isNotEmpty) {
          receiptImage = pw.MemoryImage(response.bodyBytes);
          print('✓ Receipt image loaded successfully for PDF');
        } else {
          print('✗ Failed to load image: Status ${response.statusCode}');
        }
      } catch (e) {
        print('✗ Error loading receipt image for PDF: $e');
      }
    } else {
      print('No receipt path found in request data');
    }
    
    // Page 1: Details Table
    pdf.addPage(
      pw.Page(
        pageFormat: PdfPageFormat.a4,
        build: (pw.Context context) {
          return pw.Column(
            crossAxisAlignment: pw.CrossAxisAlignment.start,
            children: [
              // Header
              pw.Container(
                padding: const pw.EdgeInsets.all(20),
                decoration: pw.BoxDecoration(
                  color: PdfColors.blue,
                  borderRadius: pw.BorderRadius.circular(8),
                ),
                child: pw.Center(
                  child: pw.Text(
                    'Fuel Request Details',
                    style: pw.TextStyle(
                      fontSize: 24,
                      fontWeight: pw.FontWeight.bold,
                      color: PdfColors.white,
                    ),
                  ),
                ),
              ),
              pw.SizedBox(height: 20),
              
              // Details Table
              pw.Table(
                border: pw.TableBorder.all(color: PdfColors.grey300),
                children: [
                  _buildPDFRow('Request ID', request['id'].toString(), true),
                  _buildPDFRow('Vehicle Name', request['vehicle_name'] ?? 'Unknown'),
                  _buildPDFRow('Request Date', request['requested_at'] ?? request['created_at'] ?? 'N/A'),
                  _buildPDFRow('Liters Requested', '${request['liters_requested']} L'),
                  _buildPDFRow('Current Fuel Level', '${request['current_fuel_level']} L'),
                  _buildPDFRow('Current Mileage', '${request['current_mileage'] ?? 'N/A'} km'),
                  _buildPDFRow('Price per Liter', '\$${request['price_per_liter'] ?? 'N/A'}'),
                  _buildPDFRow('Total Price', '\$${request['total_price'] ?? 'N/A'}'),
                  _buildPDFRow('Reason', request['reason'] ?? 'N/A'),
                  _buildPDFRow('Status', request['status'] ?? 'pending'),
                  if (request['approved_by'] != null)
                    _buildPDFRow('Approved By', request['approved_by'].toString()),
                  if (request['approved_date'] != null)
                    _buildPDFRow('Approved Date', request['approved_date'].toString()),
                  if (request['fuel_given_date'] != null)
                    _buildPDFRow('Fuel Given Date', request['fuel_given_date'].toString()),
                ],
              ),
              
              pw.Spacer(),
              
              // Footer
              pw.Divider(),
              pw.Text(
                'Generated on: ${DateTime.now().toString()}',
                style: pw.TextStyle(fontSize: 10, color: PdfColors.grey600),
              ),
            ],
          );
        },
      ),
    );
    
    // Page 2: Receipt Image (if available)
    if (receiptImage != null) {
      print('Adding receipt image to PDF (Page 2)...');
      pdf.addPage(
        pw.Page(
          pageFormat: PdfPageFormat.a4,
          build: (pw.Context context) {
            return pw.Column(
              crossAxisAlignment: pw.CrossAxisAlignment.start,
              children: [
                pw.Container(
                  padding: const pw.EdgeInsets.all(16),
                  decoration: pw.BoxDecoration(
                    color: PdfColors.blue,
                    borderRadius: pw.BorderRadius.circular(8),
                  ),
                  child: pw.Text(
                    'Receipt Image',
                    style: pw.TextStyle(
                      fontSize: 20,
                      fontWeight: pw.FontWeight.bold,
                      color: PdfColors.white,
                    ),
                  ),
                ),
                pw.SizedBox(height: 20),
                pw.Expanded(
                  child: pw.Center(
                    child: pw.Image(
                      receiptImage!,
                      fit: pw.BoxFit.contain,
                    ),
                  ),
                ),
              ],
            );
          },
        ),
      );
      print('✓ Receipt image page added to PDF');
    } else {
      print('✗ No receipt image to add to PDF');
    }
    
    final pdfBytes = pdf.save();
    print('PDF generated successfully');
    return pdfBytes;
  }

  pw.TableRow _buildPDFRow(String label, String value, [bool isFirst = false]) {
    return pw.TableRow(
      decoration: isFirst ? pw.BoxDecoration(color: PdfColors.blue50) : null,
      children: [
        pw.Padding(
          padding: const pw.EdgeInsets.all(8),
          child: pw.Text(
            label,
            style: pw.TextStyle(fontWeight: pw.FontWeight.bold),
          ),
        ),
        pw.Padding(
          padding: const pw.EdgeInsets.all(8),
          child: pw.Text(value),
        ),
      ],
    );
  }

  Future<bool> _saveToDownloads(String fileName, List<int> bytes) async {
    try {
      print('=== SAVING TO DOWNLOADS ===');
      print('File name: $fileName');
      print('File size: ${bytes.length} bytes');
      
      final tempDir = await getTemporaryDirectory();
      final tempFile = File('${tempDir.path}/$fileName');
      await tempFile.writeAsBytes(bytes);
      
      print('Temp file created: ${tempFile.path}');
      
      // Use MediaStore to save to actual Downloads folder
      final result = await MediaStore().saveFile(
        tempFilePath: tempFile.path,
        dirType: DirType.download,
        dirName: DirName.download,
      );
      
      print('MediaStore save result: $result');
      return result != null;
    } catch (e) {
      print('Error saving to downloads: $e');
      return false;
    }
  }

  Future<void> _showDownloadNotification(String format, bool isComplete) async {
    final FlutterLocalNotificationsPlugin notificationsPlugin = FlutterLocalNotificationsPlugin();
    
    const AndroidNotificationDetails androidDetails = AndroidNotificationDetails(
      'fuel_request_downloads',
      'Fuel Request Downloads',
      channelDescription: 'Notifications for fuel request file downloads',
      importance: Importance.high,
      priority: Priority.high,
      showWhen: true,
    );

    const NotificationDetails notificationDetails = NotificationDetails(
      android: androidDetails,
    );

    if (isComplete) {
      await notificationsPlugin.show(
        DateTime.now().millisecond,
        'Download Complete',
        'Fuel request ${format.toUpperCase()} file saved to Downloads',
        notificationDetails,
      );
    } else {
      await notificationsPlugin.show(
        DateTime.now().millisecond,
        'Downloading...',
        'Preparing fuel request ${format.toUpperCase()} file',
        notificationDetails,
      );
    }
  }

  void _showFullImage(BuildContext context, String imageUrl) {
    showDialog(
      context: context,
      builder: (context) => Dialog(
        backgroundColor: Colors.transparent,
        child: Stack(
          children: [
            Center(
              child: InteractiveViewer(
                child: Image.network(imageUrl),
              ),
            ),
            Positioned(
              top: 40,
              right: 20,
              child: GestureDetector(
                onTap: () => Navigator.pop(context),
                child: Container(
                  padding: const EdgeInsets.all(8),
                  decoration: BoxDecoration(
                    color: Colors.black54,
                    shape: BoxShape.circle,
                  ),
                  child: Icon(Icons.close, color: Colors.white, size: 24),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Future<void> _showUploadOptions(BuildContext context, int requestId) async {
    // Show options: Camera or Gallery
    final String? choice = await showDialog<String>(
      context: context,
      builder: (context) => AlertDialog(
        title: Row(
          children: [
            Icon(Icons.camera_alt, color: _kBlue),
            const SizedBox(width: 10),
            Text('Select Image Source'),
          ],
        ),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            ListTile(
              leading: Icon(Icons.photo_library, color: _kGreen),
              title: Text('Choose from Gallery'),
              onTap: () => Navigator.pop(context, 'gallery'),
            ),
            ListTile(
              leading: Icon(Icons.camera, color: _kBlue),
              title: Text('Take Photo'),
              onTap: () => Navigator.pop(context, 'camera'),
            ),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: Text('CANCEL'),
          ),
        ],
      ),
    );

    if (choice == null) return;

    try {
      // Use platform channel to pick image
      const platform = MethodChannel('com.example.driver_tracking/image_picker');
      
      final String? imagePath = await platform.invokeMethod('pickImage', {
        'source': choice, // 'gallery' or 'camera'
      });

      if (imagePath == null || imagePath.isEmpty) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('No image selected'),
            backgroundColor: _kRed,
            behavior: SnackBarBehavior.floating,
          ),
        );
        return;
      }

      // Show loading dialog
      showDialog(
        context: context,
        barrierDismissible: false,
        builder: (context) => Center(
          child: Container(
            padding: const EdgeInsets.all(24),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(16),
            ),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                CircularProgressIndicator(color: _kBlue),
                const SizedBox(height: 16),
                Text('Uploading receipt...', style: TextStyle(fontSize: 16)),
              ],
            ),
          ),
        ),
      );

      // Upload image
      final uploadResult = await ApiService.uploadFuelReceipt(
        fuelRequestId: requestId,
        imagePath: imagePath,
      );

      // Close loading dialog
      if (Navigator.canPop(context)) {
        Navigator.pop(context);
      }

      if (uploadResult['success'] == true) {
        // Close detail modal
        Navigator.pop(context);
        
        // Reload fuel requests using callback
        onRefresh();
        
        // Show success message
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Row(
              children: [
                Icon(Icons.check_circle, color: Colors.white),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Text(
                        'Receipt Uploaded Successfully!',
                        style: TextStyle(fontWeight: FontWeight.bold),
                      ),
                      Text(
                        'Status changed to Completed',
                        style: TextStyle(fontSize: 12),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            backgroundColor: _kGreen,
            behavior: SnackBarBehavior.floating,
            duration: Duration(seconds: 4),
          ),
        );
      } else {
        // Show error message
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(uploadResult['message'] ?? 'Failed to upload receipt'),
            backgroundColor: _kRed,
            behavior: SnackBarBehavior.floating,
          ),
        );
      }
    } on PlatformException catch (e) {
      // Close loading dialog if open
      if (Navigator.canPop(context)) {
        Navigator.pop(context);
      }
      
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Error picking image: ${e.message}'),
          backgroundColor: _kRed,
          behavior: SnackBarBehavior.floating,
        ),
      );
    } catch (e) {
      // Close loading dialog if open
      if (Navigator.canPop(context)) {
        Navigator.pop(context);
      }
      
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Error: ${e.toString()}'),
          backgroundColor: _kRed,
          behavior: SnackBarBehavior.floating,
        ),
      );
    }
  }

  List<Widget> _buildTableRows(Map<String, dynamic> request, Color statusColor) {
    final rows = [
      {'label': 'Vehicle Name', 'value': request['vehicle_name'] ?? 'Unknown'},
      {'label': 'Request Date', 'value': request['request_date']?.toString() ?? 'N/A'},
      {'label': 'Liters Requested', 'value': '${request['liters_requested'] ?? 0} L'},
      {'label': 'Current Fuel Level', 'value': '${request['current_fuel_level'] ?? 0} L'},
      {'label': 'Reason', 'value': request['reason'] ?? 'N/A'},
      {'label': 'Status', 'value': (request['status'] ?? 'pending').toString().toUpperCase(), 'isStatus': true},
      if (request['approved_by'] != null)
        {'label': 'Approved By', 'value': request['approved_by'] ?? 'N/A'},
      if (request['approved_date'] != null)
        {'label': 'Approved Date', 'value': request['approved_date']?.toString() ?? 'N/A'},
      if (request['rejection_reason'] != null)
        {'label': 'Rejection Reason', 'value': request['rejection_reason'] ?? 'N/A'},
    ];

    return List.generate(rows.length, (index) {
      final row = rows[index];
      final isLast = index == rows.length - 1;
      final isStatus = row['isStatus'] == true;
      
      return Container(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
        decoration: BoxDecoration(
          border: Border(
            bottom: !isLast
                ? BorderSide(color: Colors.grey[100]!, width: 1)
                : BorderSide.none,
          ),
          color: index.isEven ? Colors.grey[50] : _kCard,
        ),
        child: Row(
          children: [
            Expanded(
              flex: 1,
              child: Text(
                row['label'].toString(),
                style: TextStyle(
                  fontSize: 12,
                  fontWeight: FontWeight.w600,
                  color: _kTextMid,
                ),
              ),
            ),
            Expanded(
              flex: 1,
              child: isStatus
                  ? Align(
                      alignment: Alignment.centerRight,
                      child: Container(
                        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                        decoration: BoxDecoration(
                          color: statusColor.withOpacity(0.1),
                          borderRadius: BorderRadius.circular(8),
                          border: Border.all(color: statusColor.withOpacity(0.3), width: 1),
                        ),
                        child: Text(
                          row['value'].toString(),
                          style: TextStyle(
                            fontSize: 11,
                            fontWeight: FontWeight.w700,
                            color: statusColor,
                            letterSpacing: 0.5,
                          ),
                        ),
                      ),
                    )
                  : Text(
                      row['value'].toString(),
                      textAlign: TextAlign.right,
                      style: const TextStyle(
                        fontSize: 12,
                        fontWeight: FontWeight.w700,
                        color: _kTextDark,
                      ),
                      maxLines: 3,
                      overflow: TextOverflow.ellipsis,
                    ),
            ),
          ],
        ),
      );
    });
  }
}
