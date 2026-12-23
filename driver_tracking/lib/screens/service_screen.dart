import 'package:flutter/material.dart';
import '../models/user_model.dart';
import '../services/localization_service.dart';

const Color _kDarkBg = Color(0xFF0F172A);
const Color _kLightBg = Color(0xFFF5F6F8);
const Color _kCard = Colors.white;
const Color _kTextDark = Color(0xFF111827);
const Color _kTextMid = Color(0xFF6B7280);
const Color _kLightBlue = Color(0xFFE0E7FF);

class ServiceScreen extends StatefulWidget {
  final UserModel driver;
  const ServiceScreen({super.key, required this.driver});

  @override
  State<ServiceScreen> createState() => _ServiceScreenState();
}

class _ServiceScreenState extends State<ServiceScreen> {
  bool _isLoading = true;
  List<Map<String, dynamic>> _serviceRecords = [];

  @override
  void initState() {
    super.initState();
    _loadServiceRecords();
  }

  void _loadServiceRecords() async {
    // Simulate loading service records
    await Future.delayed(const Duration(seconds: 1));
    
    if (mounted) {
      setState(() {
        // Sample service records - replace with actual API call
        _serviceRecords = [
          {
            'id': '1',
            'vehicleNumber': 'ABC-1234',
            'serviceType': 'Oil Change',
            'date': '2024-01-15',
            'cost': '5000',
            'status': 'Completed',
            'mechanic': 'John Doe',
            'notes': 'Regular maintenance service',
          },
          {
            'id': '2',
            'vehicleNumber': 'ABC-1234',
            'serviceType': 'Tire Replacement',
            'date': '2024-01-10',
            'cost': '12000',
            'status': 'Completed',
            'mechanic': 'Mike Smith',
            'notes': 'Replaced all four tires',
          },
          {
            'id': '3',
            'vehicleNumber': 'ABC-1234',
            'serviceType': 'Brake Inspection',
            'date': '2024-01-05',
            'cost': '3000',
            'status': 'Scheduled',
            'mechanic': 'Sarah Johnson',
            'notes': 'Routine brake check',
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
          'service_records'.tr(context),
          style: const TextStyle(
            color: Colors.white,
            fontSize: 18,
            fontWeight: FontWeight.w600,
          ),
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.add_rounded, color: Colors.white),
            onPressed: _showAddServiceDialog,
          ),
        ],
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _serviceRecords.isEmpty
              ? _buildEmptyState()
              : ListView.builder(
                  padding: const EdgeInsets.all(16),
                  itemCount: _serviceRecords.length,
                  itemBuilder: (context, index) {
                    final service = _serviceRecords[index];
                    return _buildServiceCard(service);
                  },
                ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(Icons.build_outlined, size: 80, color: _kTextMid.withOpacity(0.5)),
          const SizedBox(height: 16),
          Text(
            'no_service_records'.tr(context),
            style: TextStyle(
              fontSize: 16,
              fontWeight: FontWeight.w500,
              color: _kTextMid,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildServiceCard(Map<String, dynamic> service) {
    final isCompleted = service['status'] == 'Completed';
    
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
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          borderRadius: BorderRadius.circular(16),
          onTap: () => _showServiceDetails(service),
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
                          Row(
                            children: [
                              Icon(Icons.directions_car, size: 14, color: _kTextMid),
                              const SizedBox(width: 4),
                              Text(
                                service['vehicleNumber'],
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
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                      decoration: BoxDecoration(
                        color: isCompleted
                            ? const Color(0xFF10B981).withOpacity(0.1)
                            : const Color(0xFFF59E0B).withOpacity(0.1),
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: Text(
                        service['status'],
                        style: TextStyle(
                          fontSize: 12,
                          fontWeight: FontWeight.w600,
                          color: isCompleted
                              ? const Color(0xFF10B981)
                              : const Color(0xFFF59E0B),
                        ),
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
                    _buildInfoItem(Icons.person_outline, service['mechanic']),
                    _buildInfoItem(
                      Icons.payments_outlined,
                      'Rs. ${service['cost']}',
                      color: const Color(0xFF10B981),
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

  void _showServiceDetails(Map<String, dynamic> service) {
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
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  'service_details'.tr(context),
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
            _buildDetailRow('Service Type', service['serviceType']),
            _buildDetailRow('Vehicle', service['vehicleNumber']),
            _buildDetailRow('Date', service['date']),
            _buildDetailRow('Mechanic', service['mechanic']),
            _buildDetailRow('Cost', 'Rs. ${service['cost']}'),
            _buildDetailRow('Status', service['status']),
            _buildDetailRow('Notes', service['notes']),
            const SizedBox(height: 20),
          ],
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
            width: 100,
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

  void _showAddServiceDialog() {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: Text('add_service'.tr(context)),
        content: Text('add_service_feature'.tr(context)),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: Text('ok'.tr(context)),
          ),
        ],
      ),
    );
  }
}
