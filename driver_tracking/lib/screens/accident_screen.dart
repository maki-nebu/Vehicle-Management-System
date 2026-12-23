import 'package:flutter/material.dart';
import 'dart:io';
import '../models/user_model.dart';
import '../services/localization_service.dart';
import 'accident_report_form_screen.dart';

const Color _kDarkBg = Color(0xFF0F172A);
const Color _kLightBg = Color(0xFFF5F6F8);
const Color _kCard = Colors.white;
const Color _kTextDark = Color(0xFF111827);
const Color _kTextMid = Color(0xFF6B7280);
const Color _kLightBlue = Color(0xFFE0E7FF);

class AccidentScreen extends StatefulWidget {
  final UserModel driver;
  const AccidentScreen({super.key, required this.driver});

  @override
  State<AccidentScreen> createState() => _AccidentScreenState();
}

class _AccidentScreenState extends State<AccidentScreen> {
  bool _isLoading = true;
  List<Map<String, dynamic>> _accidentRecords = [];

  @override
  void initState() {
    super.initState();
    _loadAccidentRecords();
  }

  void _loadAccidentRecords() async {
    // Simulate loading accident records
    await Future.delayed(const Duration(seconds: 1));
    
    if (mounted) {
      setState(() {
        // Sample accident records - replace with actual API call
        _accidentRecords = [
          {
            'id': '1',
            'vehicleNumber': 'ABC-1234',
            'date': '2024-01-20',
            'time': '14:30',
            'location': 'Main Street, City Center',
            'severity': 'Minor',
            'description': 'Rear-end collision at traffic light',
            'damages': 'Rear bumper damage',
            'injuries': 'None',
            'policeReport': 'Yes',
            'reportNumber': 'PR-2024-001',
            'status': 'Under Investigation',
          },
          {
            'id': '2',
            'vehicleNumber': 'ABC-1234',
            'date': '2024-01-05',
            'time': '09:15',
            'location': 'Highway 101, Mile Marker 45',
            'severity': 'Major',
            'description': 'Side collision with another vehicle',
            'damages': 'Left side door and fender',
            'injuries': 'Driver minor injuries',
            'policeReport': 'Yes',
            'reportNumber': 'PR-2024-002',
            'status': 'Resolved',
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
          'accident_information'.tr(context),
          style: const TextStyle(
            color: Colors.white,
            fontSize: 18,
            fontWeight: FontWeight.w600,
          ),
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.add_rounded, color: Colors.white),
            onPressed: _showAddAccidentDialog,
          ),
        ],
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _accidentRecords.isEmpty
              ? _buildEmptyState()
              : ListView.builder(
                  padding: const EdgeInsets.all(16),
                  itemCount: _accidentRecords.length,
                  itemBuilder: (context, index) {
                    final accident = _accidentRecords[index];
                    return _buildAccidentCard(accident);
                  },
                ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(Icons.shield_outlined, size: 80, color: _kTextMid.withOpacity(0.5)),
          const SizedBox(height: 16),
          Text(
            'no_accident_records'.tr(context),
            style: TextStyle(
              fontSize: 16,
              fontWeight: FontWeight.w500,
              color: _kTextMid,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            'drive_safely'.tr(context),
            style: TextStyle(
              fontSize: 14,
              fontWeight: FontWeight.w400,
              color: _kTextMid.withOpacity(0.7),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildAccidentCard(Map<String, dynamic> accident) {
    final severityColor = _getSeverityColor(accident['severity']);
    final isResolved = accident['status'] == 'Resolved';
    
    return Container(
      margin: const EdgeInsets.only(bottom: 16),
      decoration: BoxDecoration(
        color: _kCard,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(
          color: severityColor.withOpacity(0.3),
          width: 1.5,
        ),
        boxShadow: [
          BoxShadow(
            color: severityColor.withOpacity(0.1),
            blurRadius: 12,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          borderRadius: BorderRadius.circular(16),
          onTap: () => _showAccidentDetails(accident),
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                      decoration: BoxDecoration(
                        color: severityColor.withOpacity(0.1),
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: Row(
                        children: [
                          Icon(Icons.warning_rounded, size: 16, color: severityColor),
                          const SizedBox(width: 6),
                          Text(
                            accident['severity'],
                            style: TextStyle(
                              fontSize: 13,
                              fontWeight: FontWeight.w700,
                              color: severityColor,
                            ),
                          ),
                        ],
                      ),
                    ),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                      decoration: BoxDecoration(
                        color: isResolved
                            ? const Color(0xFF10B981).withOpacity(0.1)
                            : const Color(0xFFF59E0B).withOpacity(0.1),
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: Text(
                        accident['status'],
                        style: TextStyle(
                          fontSize: 12,
                          fontWeight: FontWeight.w600,
                          color: isResolved
                              ? const Color(0xFF10B981)
                              : const Color(0xFFF59E0B),
                        ),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Icon(Icons.directions_car, size: 16, color: _kTextDark),
                    const SizedBox(width: 6),
                    Text(
                      accident['vehicleNumber'],
                      style: const TextStyle(
                        fontSize: 15,
                        fontWeight: FontWeight.w700,
                        color: _kTextDark,
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                Text(
                  accident['description'],
                  style: TextStyle(
                    fontSize: 14,
                    fontWeight: FontWeight.w500,
                    color: _kTextDark,
                  ),
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                ),
                const SizedBox(height: 12),
                Divider(color: _kTextMid.withOpacity(0.2), height: 1),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Expanded(
                      child: _buildInfoItem(Icons.calendar_today_rounded, accident['date']),
                    ),
                    Expanded(
                      child: _buildInfoItem(Icons.access_time_rounded, accident['time']),
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                _buildInfoItem(Icons.location_on_outlined, accident['location']),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Color _getSeverityColor(String severity) {
    switch (severity.toLowerCase()) {
      case 'minor':
        return const Color(0xFFF59E0B);
      case 'major':
        return const Color(0xFFEF4444);
      case 'critical':
        return const Color(0xFF991B1B);
      default:
        return _kTextMid;
    }
  }

  Widget _buildInfoItem(IconData icon, String text) {
    return Row(
      children: [
        Icon(icon, size: 14, color: _kTextMid),
        const SizedBox(width: 6),
        Expanded(
          child: Text(
            text,
            style: TextStyle(
              fontSize: 12,
              fontWeight: FontWeight.w500,
              color: _kTextMid,
            ),
            overflow: TextOverflow.ellipsis,
          ),
        ),
      ],
    );
  }

  void _showAccidentDetails(Map<String, dynamic> accident) {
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
                    'accident_details'.tr(context),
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
              _buildDetailRow('Vehicle', accident['vehicleNumber']),
              _buildDetailRow('Date', accident['date']),
              _buildDetailRow('Time', accident['time']),
              _buildDetailRow('Location', accident['location']),
              _buildDetailRow('Severity', accident['severity']),
              _buildDetailRow('Description', accident['description']),
              _buildDetailRow('Damages', accident['damages']),
              _buildDetailRow('Injuries', accident['injuries']),
              _buildDetailRow('Police Report', accident['policeReport']),
              if (accident['policeReport'] == 'Yes')
                _buildDetailRow('Report Number', accident['reportNumber']),
              _buildDetailRow('Status', accident['status']),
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
            width: 120,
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

  void _showAddAccidentDialog() {
    Navigator.push(
      context,
      MaterialPageRoute(
        builder: (_) => AccidentReportFormScreen(driver: widget.driver),
      ),
    );
  }
}
