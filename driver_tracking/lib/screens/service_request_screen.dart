import 'package:flutter/material.dart';
import '../models/user_model.dart';
import '../services/localization_service.dart';

const Color _kDarkBg = Color(0xFF0F172A);
const Color _kLightBg = Color(0xFFF5F6F8);
const Color _kCard = Colors.white;
const Color _kTextDark = Color(0xFF111827);
const Color _kTextMid = Color(0xFF6B7280);
const Color _kLightBlue = Color(0xFFE0E7FF);

class ServiceRequestScreen extends StatefulWidget {
  final UserModel driver;
  const ServiceRequestScreen({super.key, required this.driver});

  @override
  State<ServiceRequestScreen> createState() => _ServiceRequestScreenState();
}

class _ServiceRequestScreenState extends State<ServiceRequestScreen> with SingleTickerProviderStateMixin {
  late TabController _tabController;
  bool _isLoading = true;
  List<Map<String, dynamic>> _myRequests = [];
  List<Map<String, dynamic>> _serviceHistory = [];
  
  // Sample vehicle data - replace with actual data
  final String _vehicleNumber = 'ABC-1234';
  final int _currentKm = 12500;
  final int _lastServiceKm = 12000;

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 2, vsync: this);
    _loadData();
  }

  @override
  void dispose() {
    _tabController.dispose();
    super.dispose();
  }

  int get _kmSinceLastService => _currentKm - _lastServiceKm;
  bool get _needsService => _kmSinceLastService >= 500;

  void _loadData() async {
    await Future.delayed(const Duration(seconds: 1));
    
    if (mounted) {
      setState(() {
        _myRequests = [
          {
            'id': '1',
            'vehicleNumber': 'ABC-1234',
            'serviceType': 'Oil Change',
            'requestDate': '2024-01-20',
            'currentKm': '12500',
            'lastServiceKm': '12000',
            'urgency': 'High',
            'reason': 'Service due after 500km',
            'status': 'Pending',
            'notes': 'Engine oil change needed',
          },
          {
            'id': '2',
            'vehicleNumber': 'ABC-1234',
            'serviceType': 'Brake Check',
            'requestDate': '2024-01-15',
            'currentKm': '12300',
            'lastServiceKm': '12000',
            'urgency': 'Medium',
            'reason': 'Unusual brake noise',
            'status': 'Approved',
            'approvedDate': '2024-01-16',
            'scheduledDate': '2024-01-22',
            'notes': 'Brake pads inspection required',
          },
        ];
        
        _serviceHistory = [
          {
            'id': '1',
            'vehicleNumber': 'ABC-1234',
            'serviceType': 'General Maintenance',
            'date': '2024-01-05',
            'km': '12000',
            'cost': '5000',
            'mechanic': 'John Doe',
            'status': 'Completed',
            'notes': 'Full service completed',
          },
          {
            'id': '2',
            'vehicleNumber': 'ABC-1234',
            'serviceType': 'Tire Change',
            'date': '2023-12-20',
            'km': '11500',
            'cost': '8000',
            'mechanic': 'Mike Smith',
            'status': 'Completed',
            'notes': 'All four tires replaced',
          },
        ];
        
        _isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: _kLightBg,
      appBar: AppBar(
        backgroundColor: _kDarkBg,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_rounded, color: Colors.white),
          onPressed: () => Navigator.pop(context),
        ),
        title: Text(
          'service_maintenance'.tr(context),
          style: const TextStyle(
            color: Colors.white,
            fontSize: 18,
            fontWeight: FontWeight.w600,
          ),
        ),
        bottom: TabBar(
          controller: _tabController,
          indicatorColor: const Color(0xFFfacc15),
          indicatorWeight: 3,
          labelColor: Colors.white,
          unselectedLabelColor: Colors.white70,
          tabs: [
            Tab(text: 'my_requests'.tr(context)),
            Tab(text: 'service_history'.tr(context)),
          ],
        ),
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : Column(
              children: [
                // Service Alert Banner
                if (_needsService) _buildServiceAlertBanner(),
                
                // Tab Content
                Expanded(
                  child: TabBarView(
                    controller: _tabController,
                    children: [
                      _buildRequestsTab(),
                      _buildHistoryTab(),
                    ],
                  ),
                ),
              ],
            ),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: _showRequestServiceDialog,
        backgroundColor: _kDarkBg,
        icon: const Icon(Icons.add_rounded),
        label: Text('request_service'.tr(context)),
      ),
    );
  }

  Widget _buildServiceAlertBanner() {
    return Container(
      margin: const EdgeInsets.all(16),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        gradient: LinearGradient(
          colors: [const Color(0xFFEF4444), const Color(0xFFDC2626)],
        ),
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: const Color(0xFFEF4444).withOpacity(0.3),
            blurRadius: 12,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: Colors.white.withOpacity(0.2),
              borderRadius: BorderRadius.circular(10),
            ),
            child: const Icon(
              Icons.warning_rounded,
              color: Colors.white,
              size: 28,
            ),
          ),
          const SizedBox(width: 16),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'service_required'.tr(context),
                  style: const TextStyle(
                    color: Colors.white,
                    fontSize: 16,
                    fontWeight: FontWeight.w700,
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  '$_kmSinceLastService km since last service',
                  style: TextStyle(
                    color: Colors.white.withOpacity(0.9),
                    fontSize: 13,
                    fontWeight: FontWeight.w500,
                  ),
                ),
              ],
            ),
          ),
          IconButton(
            onPressed: _showRequestServiceDialog,
            icon: const Icon(Icons.arrow_forward_rounded, color: Colors.white),
          ),
        ],
      ),
    );
  }

  Widget _buildRequestsTab() {
    if (_myRequests.isEmpty) {
      return _buildEmptyState(
        icon: Icons.build_circle_outlined,
        title: 'no_service_requests'.tr(context),
        subtitle: 'request_service_when_needed'.tr(context),
      );
    }

    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: _myRequests.length,
      itemBuilder: (context, index) {
        final request = _myRequests[index];
        return _buildRequestCard(request);
      },
    );
  }

  Widget _buildHistoryTab() {
    if (_serviceHistory.isEmpty) {
      return _buildEmptyState(
        icon: Icons.history,
        title: 'no_service_history'.tr(context),
        subtitle: 'service_history_will_appear_here'.tr(context),
      );
    }

    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: _serviceHistory.length,
      itemBuilder: (context, index) {
        final service = _serviceHistory[index];
        return _buildHistoryCard(service);
      },
    );
  }

  Widget _buildEmptyState({required IconData icon, required String title, required String subtitle}) {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(icon, size: 80, color: _kTextMid.withOpacity(0.5)),
          const SizedBox(height: 16),
          Text(
            title,
            style: TextStyle(
              fontSize: 16,
              fontWeight: FontWeight.w500,
              color: _kTextMid,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            subtitle,
            style: TextStyle(
              fontSize: 14,
              fontWeight: FontWeight.w400,
              color: _kTextMid.withOpacity(0.7),
            ),
            textAlign: TextAlign.center,
          ),
        ],
      ),
    );
  }

  Widget _buildRequestCard(Map<String, dynamic> request) {
    final status = request['status'];
    final urgency = request['urgency'];
    
    Color statusColor;
    Color urgencyColor;
    
    switch (status) {
      case 'Pending':
        statusColor = const Color(0xFFF59E0B);
        break;
      case 'Approved':
        statusColor = const Color(0xFF10B981);
        break;
      case 'Rejected':
        statusColor = const Color(0xFFEF4444);
        break;
      default:
        statusColor = _kTextMid;
    }
    
    switch (urgency) {
      case 'High':
        urgencyColor = const Color(0xFFEF4444);
        break;
      case 'Medium':
        urgencyColor = const Color(0xFFF59E0B);
        break;
      case 'Low':
        urgencyColor = const Color(0xFF10B981);
        break;
      default:
        urgencyColor = _kTextMid;
    }
    
    return Container(
      margin: const EdgeInsets.only(bottom: 16),
      decoration: BoxDecoration(
        color: _kCard,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: statusColor.withOpacity(0.3), width: 1.5),
        boxShadow: [
          BoxShadow(
            color: statusColor.withOpacity(0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          borderRadius: BorderRadius.circular(16),
          onTap: () => _showRequestDetails(request),
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            request['serviceType'],
                            style: const TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.w700,
                              color: _kTextDark,
                            ),
                          ),
                          const SizedBox(height: 4),
                          Row(
                            children: [
                              Icon(Icons.directions_car, size: 14, color: _kTextMid),
                              const SizedBox(width: 4),
                              Text(
                                request['vehicleNumber'],
                                style: TextStyle(
                                  fontSize: 13,
                                  fontWeight: FontWeight.w500,
                                  color: _kTextMid,
                                ),
                              ),
                            ],
                          ),
                        ],
                      ),
                    ),
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.end,
                      children: [
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                          decoration: BoxDecoration(
                            color: statusColor.withOpacity(0.1),
                            borderRadius: BorderRadius.circular(6),
                          ),
                          child: Text(
                            status,
                            style: TextStyle(
                              fontSize: 11,
                              fontWeight: FontWeight.w700,
                              color: statusColor,
                            ),
                          ),
                        ),
                        const SizedBox(height: 6),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                          decoration: BoxDecoration(
                            color: urgencyColor.withOpacity(0.1),
                            borderRadius: BorderRadius.circular(6),
                          ),
                          child: Row(
                            children: [
                              Icon(Icons.priority_high, size: 12, color: urgencyColor),
                              const SizedBox(width: 4),
                              Text(
                                urgency,
                                style: TextStyle(
                                  fontSize: 11,
                                  fontWeight: FontWeight.w700,
                                  color: urgencyColor,
                                ),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
                const SizedBox(height: 12),
                Text(
                  request['reason'],
                  style: TextStyle(
                    fontSize: 14,
                    fontWeight: FontWeight.w500,
                    color: _kTextDark,
                  ),
                ),
                const SizedBox(height: 12),
                Divider(color: _kTextMid.withOpacity(0.2), height: 1),
                const SizedBox(height: 12),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    _buildInfoItem(Icons.calendar_today_rounded, request['requestDate']),
                    _buildInfoItem(Icons.speed, '${request['currentKm']} km'),
                  ],
                ),
                if (status == 'Approved') ...[
                  const SizedBox(height: 8),
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: const Color(0xFF10B981).withOpacity(0.1),
                      borderRadius: BorderRadius.circular(8),
                    ),
                    child: Row(
                      children: [
                        const Icon(Icons.check_circle, color: Color(0xFF10B981), size: 20),
                        const SizedBox(width: 8),
                        Expanded(
                          child: Text(
                            'Scheduled for ${request['scheduledDate']}',
                            style: const TextStyle(
                              fontSize: 13,
                              fontWeight: FontWeight.w600,
                              color: Color(0xFF10B981),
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
      ),
    );
  }

  Widget _buildHistoryCard(Map<String, dynamic> service) {
    return Container(
      margin: const EdgeInsets.only(bottom: 16),
      decoration: BoxDecoration(
        color: _kCard,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.05),
            blurRadius: 10,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        service['serviceType'],
                        style: const TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.w700,
                          color: _kTextDark,
                        ),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        service['mechanic'],
                        style: TextStyle(
                          fontSize: 13,
                          fontWeight: FontWeight.w500,
                          color: _kTextMid,
                        ),
                      ),
                    ],
                  ),
                ),
                Text(
                  'Rs. ${service['cost']}',
                  style: const TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.w700,
                    color: Color(0xFF10B981),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 12),
            Divider(color: _kTextMid.withOpacity(0.2), height: 1),
            const SizedBox(height: 12),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                _buildInfoItem(Icons.calendar_today_rounded, service['date']),
                _buildInfoItem(Icons.speed, '${service['km']} km'),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildInfoItem(IconData icon, String text, {Color? color}) {
    return Row(
      children: [
        Icon(icon, size: 14, color: color ?? _kTextMid),
        const SizedBox(width: 4),
        Text(
          text,
          style: TextStyle(
            fontSize: 12,
            fontWeight: FontWeight.w500,
            color: color ?? _kTextMid,
          ),
        ),
      ],
    );
  }

  void _showRequestDetails(Map<String, dynamic> request) {
    showModalBottomSheet(
      context: context,
      backgroundColor: Colors.transparent,
      isScrollControlled: true,
      builder: (context) => Container(
        decoration: const BoxDecoration(
          color: _kCard,
          borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
        ),
        padding: const EdgeInsets.all(24),
        child: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(
                    'request_details'.tr(context),
                    style: const TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.w700,
                      color: _kTextDark,
                    ),
                  ),
                  IconButton(
                    icon: const Icon(Icons.close_rounded),
                    onPressed: () => Navigator.pop(context),
                  ),
                ],
              ),
              const SizedBox(height: 20),
              _buildDetailRow('Service Type', request['serviceType']),
              _buildDetailRow('Vehicle', request['vehicleNumber']),
              _buildDetailRow('Request Date', request['requestDate']),
              _buildDetailRow('Current KM', request['currentKm']),
              _buildDetailRow('Last Service KM', request['lastServiceKm']),
              _buildDetailRow('Urgency', request['urgency']),
              _buildDetailRow('Reason', request['reason']),
              _buildDetailRow('Status', request['status']),
              if (request['status'] == 'Approved') ...[
                _buildDetailRow('Approved Date', request['approvedDate']),
                _buildDetailRow('Scheduled Date', request['scheduledDate']),
              ],
              _buildDetailRow('Notes', request['notes']),
              const SizedBox(height: 20),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildDetailRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 130,
            child: Text(
              label,
              style: TextStyle(
                fontSize: 14,
                fontWeight: FontWeight.w600,
                color: _kTextMid,
              ),
            ),
          ),
          Expanded(
            child: Text(
              value,
              style: const TextStyle(
                fontSize: 14,
                fontWeight: FontWeight.w500,
                color: _kTextDark,
              ),
            ),
          ),
        ],
      ),
    );
  }

  void _showRequestServiceDialog() {
    final TextEditingController serviceTypeController = TextEditingController();
    final TextEditingController reasonController = TextEditingController();
    final TextEditingController notesController = TextEditingController();
    String selectedUrgency = _needsService ? 'High' : 'Medium';

    showDialog(
      context: context,
      builder: (context) => Dialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        child: SingleChildScrollView(
          child: Padding(
            padding: const EdgeInsets.all(24),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'request_service'.tr(context),
                  style: const TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.w700,
                    color: _kTextDark,
                  ),
                ),
                const SizedBox(height: 20),
                
                // Vehicle Info
                Container(
                  padding: const EdgeInsets.all(12),
                  decoration: BoxDecoration(
                    color: _kLightBlue,
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Column(
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text('Vehicle:', style: TextStyle(fontWeight: FontWeight.w600)),
                          Text(_vehicleNumber, style: TextStyle(fontWeight: FontWeight.w700)),
                        ],
                      ),
                      const SizedBox(height: 8),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text('Current KM:', style: TextStyle(fontWeight: FontWeight.w600)),
                          Text('$_currentKm km', style: TextStyle(fontWeight: FontWeight.w700)),
                        ],
                      ),
                      const SizedBox(height: 8),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text('KM since service:', style: TextStyle(fontWeight: FontWeight.w600)),
                          Text(
                            '$_kmSinceLastService km',
                            style: TextStyle(
                              fontWeight: FontWeight.w700,
                              color: _needsService ? const Color(0xFFEF4444) : _kTextDark,
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
                
                const SizedBox(height: 16),
                
                TextField(
                  controller: serviceTypeController,
                  decoration: InputDecoration(
                    labelText: 'Service Type *',
                    hintText: 'e.g., Oil Change, Brake Check',
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(8)),
                  ),
                ),
                const SizedBox(height: 16),
                
                StatefulBuilder(
                  builder: (context, setState) => DropdownButtonFormField<String>(
                    value: selectedUrgency,
                    decoration: InputDecoration(
                      labelText: 'Urgency',
                      border: OutlineInputBorder(borderRadius: BorderRadius.circular(8)),
                    ),
                    items: ['Low', 'Medium', 'High'].map((String value) {
                      return DropdownMenuItem<String>(
                        value: value,
                        child: Text(value),
                      );
                    }).toList(),
                    onChanged: (String? newValue) {
                      if (newValue != null) {
                        setState(() {
                          selectedUrgency = newValue;
                        });
                      }
                    },
                  ),
                ),
                
                const SizedBox(height: 16),
                
                TextField(
                  controller: reasonController,
                  decoration: InputDecoration(
                    labelText: 'Reason *',
                    hintText: 'Why is this service needed?',
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(8)),
                  ),
                  maxLines: 2,
                ),
                const SizedBox(height: 16),
                
                TextField(
                  controller: notesController,
                  decoration: InputDecoration(
                    labelText: 'Additional Notes',
                    hintText: 'Any additional information',
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(8)),
                  ),
                  maxLines: 3,
                ),
                
                const SizedBox(height: 24),
                
                Row(
                  children: [
                    Expanded(
                      child: ElevatedButton(
                        onPressed: () {
                          // Submit request
                          Navigator.pop(context);
                          ScaffoldMessenger.of(context).showSnackBar(
                            SnackBar(
                              content: Text('service_request_submitted'.tr(context)),
                              backgroundColor: const Color(0xFF10B981),
                            ),
                          );
                        },
                        style: ElevatedButton.styleFrom(
                          backgroundColor: _kDarkBg,
                          padding: const EdgeInsets.symmetric(vertical: 14),
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(8),
                          ),
                        ),
                        child: Text(
                          'submit_request'.tr(context),
                          style: const TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w600,
                          ),
                        ),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Expanded(
                      child: TextButton(
                        onPressed: () => Navigator.pop(context),
                        style: TextButton.styleFrom(
                          padding: const EdgeInsets.symmetric(vertical: 14),
                        ),
                        child: Text(
                          'cancel'.tr(context),
                          style: const TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w600,
                          ),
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
    );
  }
}
