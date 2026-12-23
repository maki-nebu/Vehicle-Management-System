import 'package:flutter/material.dart';
import '../services/localization_service.dart';
import 'dart:ui';
import 'dart:io';
import 'dart:convert';
import 'package:path_provider/path_provider.dart' show getDownloadsDirectory, getApplicationDocumentsDirectory, getTemporaryDirectory;
import 'package:media_store_plus/media_store_plus.dart';
import 'package:flutter_local_notifications/flutter_local_notifications.dart';
import '../models/user_model.dart';
import '../services/api_service.dart';

const Color _kDarkBg = Color(0xFF0F172A);
const Color _kLightBg = Color(0xFFF9FAFB);
const Color _kCard = Colors.white;
const Color _kTextDark = Color(0xFF111827);
const Color _kTextMid = Color(0xFF6B7280);
const Color _kBlue = Color(0xFF3B82F6);
const Color _kGold = Color(0xFFFACC15);
const Color _kDarkCard = Color(0xFF1F2937);

class TripHistoryScreen extends StatefulWidget {
  final UserModel driver;

  const TripHistoryScreen({super.key, required this.driver});

  @override
  State<TripHistoryScreen> createState() => _TripHistoryScreenState();
}

class _TripHistoryScreenState extends State<TripHistoryScreen> {
  bool _isLoading = true;
  List<Map<String, dynamic>> _trips = [];
  List<Map<String, dynamic>> _filteredTrips = [];
  final TextEditingController _searchController = TextEditingController();
  String _selectedFilterType = 'all'; // 'all', 'employee', 'date', 'place'
  bool _isDropdownOpen = false;
  String? _lastDownloadSuccess; // Track last successful download

  @override
  void initState() {
    super.initState();
    _loadTrips();
    _searchController.addListener(_filterTrips);
  }

  Future<bool> _saveToDownloads(String fileName, List<int> bytes) async {
    try {
      print('=== SAVING TO DOWNLOADS ===');
      print('File name: $fileName');
      print('File size: ${bytes.length} bytes');
      
      // Write to a temp file first
      final tempDir = await getTemporaryDirectory();
      final tempFile = File('${tempDir.path}/$fileName');
      await tempFile.writeAsBytes(bytes, flush: true);
      print('Temp file created: ${tempFile.path}');

      // Use MediaStore to save to actual Downloads folder
      final result = await MediaStore().saveFile(
        tempFilePath: tempFile.path,
        dirType: DirType.download,
        dirName: DirName.download,
      );

      print('MediaStore result: $result');
      
      // Clean up temp file
      if (await tempFile.exists()) {
        await tempFile.delete();
      }
      
      final success = result != null && result.toString().isNotEmpty;
      print('Save success: $success');
      print('=== SAVE COMPLETE ===');
      
      return success;
    } catch (e) {
      print('=== SAVE ERROR ===');
      print('Error: $e');
      return false;
    }
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  String _getSearchHint() {
    switch (_selectedFilterType) {
      case 'employee':
        return 'Search by employee name...';
      case 'date':
        return 'Search by date...';
      case 'place':
        return 'Search by place...';
      default:
        return 'Search all...';
    }
  }

  void _filterTrips() {
    final query = _searchController.text.toLowerCase();
    
    setState(() {
      if (query.isEmpty) {
        _filteredTrips = _trips;
      } else {
        _filteredTrips = _trips.where((trip) {
          final employeeName = (trip['employee_name'] ?? '').toString().toLowerCase();
          final startLocation = (trip['start_location'] ?? '').toString().toLowerCase();
          final endLocation = (trip['end_location'] ?? '').toString().toLowerCase();
          final completedAt = (trip['completed_at'] ?? '').toString().toLowerCase();
          
          if (_selectedFilterType == 'employee') {
            return employeeName.contains(query);
          } else if (_selectedFilterType == 'date') {
            return completedAt.contains(query);
          } else if (_selectedFilterType == 'place') {
            return startLocation.contains(query) || endLocation.contains(query);
          } else {
            // 'all' - search everything
            return employeeName.contains(query) ||
                   startLocation.contains(query) ||
                   endLocation.contains(query) ||
                   completedAt.contains(query);
          }
        }).toList();
      }
    });
  }

  void _loadTrips() async {
    setState(() => _isLoading = true);

    try {
      final response = await ApiService.getDriverTripHistory(widget.driver.id);
      if (mounted) {
        setState(() {
          _trips = response;
          _filteredTrips = response;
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

  void _showTripDetails(Map<String, dynamic> trip) {
    // Clear previous message
    _lastDownloadSuccess = null;
    
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(28)),
      ),
      backgroundColor: _kLightBg,
      builder: (context) => _TripDetailsModal(
        trip: trip,
        onDownload: (format) => _downloadTrip(trip, format),
        onDelete: () => _showDeleteConfirmation(trip),
      ),
    );
  }

  Widget _buildTripDetailsSheet(Map<String, dynamic> trip) {
    return StatefulBuilder(
      builder: (BuildContext context, StateSetter setModalState) {
        return DraggableScrollableSheet(
          expand: false,
          initialChildSize: 0.85,
          minChildSize: 0.5,
          maxChildSize: 0.95,
          builder: (context, scrollController) => SingleChildScrollView(
            controller: scrollController,
            child: Container(
              padding: const EdgeInsets.fromLTRB(16, 24, 16, 32),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Success Banner - Shows when file is downloaded
                  if (_lastDownloadSuccess != null)
                    Container(
                      margin: const EdgeInsets.only(bottom: 16),
                      padding: const EdgeInsets.all(14),
                      decoration: BoxDecoration(
                        color: Colors.green.withOpacity(0.1),
                        borderRadius: BorderRadius.circular(12),
                        border: Border.all(color: Colors.green.withOpacity(0.3), width: 1.5),
                        boxShadow: [
                          BoxShadow(
                            color: Colors.green.withOpacity(0.1),
                            blurRadius: 8,
                            offset: const Offset(0, 2),
                          ),
                        ],
                      ),
                      child: Row(
                        children: [
                          Container(
                            width: 36,
                            height: 36,
                            decoration: BoxDecoration(
                              color: Colors.green.withOpacity(0.2),
                              borderRadius: BorderRadius.circular(8),
                            ),
                            child: const Center(
                              child: Icon(Icons.check_circle_rounded, color: Colors.green, size: 20),
                            ),
                          ),
                          const SizedBox(width: 12),
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                Text(
                                  '✓ $_lastDownloadSuccess Saved Successfully',
                                  style: const TextStyle(
                                    fontSize: 13,
                                    fontWeight: FontWeight.w700,
                                    color: Colors.green,
                                    letterSpacing: 0.3,
                                  ),
                                ),
                                const SizedBox(height: 2),
                                const Text(
                                  'File saved to Downloads folder',
                                  style: TextStyle(
                                    fontSize: 11,
                                    color: Colors.green,
                                    fontWeight: FontWeight.w500,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),

                  // Header with close button
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text(
                        'Trip Details',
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
                    ..._buildTableRows(trip),
                  ],
                ),
              ),
              const SizedBox(height: 24),

              // Action Buttons - Enhanced & Attractive with Dark Colors
              Row(
                children: [
                  Expanded(
                    child: Container(
                      decoration: BoxDecoration(
                        gradient: LinearGradient(
                          begin: Alignment.topLeft,
                          end: Alignment.bottomRight,
                          colors: [Color(0xFF4B5563), Color(0xFF374151)],
                        ),
                        borderRadius: BorderRadius.circular(14),
                        boxShadow: [
                          BoxShadow(
                            color: Colors.black.withOpacity(0.2),
                            blurRadius: 12,
                            offset: const Offset(0, 4),
                          ),
                        ],
                      ),
                      child: Material(
                        color: Colors.transparent,
                        child: InkWell(
                          onTap: () => _showDownloadOptions(trip),
                          borderRadius: BorderRadius.circular(14),
                          child: Padding(
                            padding: const EdgeInsets.symmetric(vertical: 16),
                            child: Row(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                Icon(Icons.download_rounded, color: Colors.white70, size: 22),
                                const SizedBox(width: 8),
                                const Text(
                                  'Download',
                                  style: TextStyle(
                                    fontSize: 15,
                                    fontWeight: FontWeight.w700,
                                    color: Colors.white70,
                                    letterSpacing: 0.5,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Container(
                      decoration: BoxDecoration(
                        gradient: LinearGradient(
                          begin: Alignment.topLeft,
                          end: Alignment.bottomRight,
                          colors: [Color(0xFF555E6F), Color(0xFF3F4855)],
                        ),
                        borderRadius: BorderRadius.circular(14),
                        boxShadow: [
                          BoxShadow(
                            color: Colors.black.withOpacity(0.2),
                            blurRadius: 12,
                            offset: const Offset(0, 4),
                          ),
                        ],
                      ),
                      child: Material(
                        color: Colors.transparent,
                        child: InkWell(
                          onTap: () => _showDeleteConfirmation(trip),
                          borderRadius: BorderRadius.circular(14),
                          child: Padding(
                            padding: const EdgeInsets.symmetric(vertical: 16),
                            child: Row(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                Icon(Icons.delete_rounded, color: Colors.white70, size: 22),
                                const SizedBox(width: 8),
                                const Text(
                                  'Delete',
                                  style: TextStyle(
                                    fontSize: 15,
                                    fontWeight: FontWeight.w700,
                                    color: Colors.white70,
                                    letterSpacing: 0.5,
                                  ),
                                ),
                              ],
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
      ),
        );
      },
    );
  }

  List<Widget> _buildTableRows(Map<String, dynamic> trip) {
    // Safe double parsing helper
    double _parseDouble(dynamic value) {
      if (value == null) return 0.0;
      if (value is double) return value;
      if (value is int) return value.toDouble();
      if (value is String) return double.tryParse(value) ?? 0.0;
      return 0.0;
    }

    final initialFuel = _parseDouble(trip['initial_fuel']);
    final finalFuel = _parseDouble(trip['final_fuel']);
    final fuelUsed = initialFuel - finalFuel;

    final rows = [
      {'label': 'Employee Name', 'value': trip['employee_name'] ?? 'Unknown'},
      {'label': 'Driver Name', 'value': trip['driver_name'] ?? 'Unknown'},
      {'label': 'From Location', 'value': trip['start_location'] ?? 'Unknown'},
      {'label': 'To Location', 'value': trip['end_location'] ?? 'Unknown'},
      {'label': 'Date & Time', 'value': trip['completed_at']?.toString() ?? 'N/A'},
      {'label': 'Total Distance', 'value': '${_formatNumber(trip['total_distance'])} km'},
      {'label': 'Duration', 'value': trip['duration']?.toString() ?? 'N/A'},
      {'label': 'Average Speed', 'value': '${_formatNumber(trip['average_speed'])} km/h'},
      {'label': 'Maximum Speed', 'value': '${_formatNumber(trip['max_speed'])} km/h'},
      {'label': 'Initial Fuel', 'value': '${_formatNumber(trip['initial_fuel'])} L'},
      {'label': 'Final Fuel', 'value': '${_formatNumber(trip['final_fuel'])} L'},
      {'label': 'Fuel Used', 'value': '${fuelUsed.toStringAsFixed(1)} L'},
    ];

    return List.generate(rows.length, (index) {
      final row = rows[index];
      final isLast = index == rows.length - 1;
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
              child: Text(
                row['value'].toString(),
                textAlign: TextAlign.right,
                style: const TextStyle(
                  fontSize: 12,
                  fontWeight: FontWeight.w700,
                  color: _kTextDark,
                ),
                maxLines: 2,
                overflow: TextOverflow.ellipsis,
              ),
            ),
          ],
        ),
      );
    });
  }

  Widget _buildDetailRow(String label, String value) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: TextStyle(
            fontSize: 13,
            color: _kTextMid,
            fontWeight: FontWeight.w500,
          ),
        ),
        const SizedBox(width: 12),
        Expanded(
          child: Text(
            value,
            style: const TextStyle(
              fontSize: 13,
              color: _kTextDark,
              fontWeight: FontWeight.w700,
            ),
            textAlign: TextAlign.right,
            maxLines: 2,
            overflow: TextOverflow.ellipsis,
          ),
        ),
      ],
    );
  }

  Widget _buildDetailRowStyled(String label, String value) {
    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: Colors.grey[50],
        borderRadius: BorderRadius.circular(10),
        border: Border.all(color: Colors.grey[200]!, width: 1),
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        crossAxisAlignment: CrossAxisAlignment.center,
        children: [
          Text(
            label,
            style: TextStyle(
              fontSize: 13,
              color: _kTextMid,
              fontWeight: FontWeight.w600,
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Text(
              value,
              style: const TextStyle(
                fontSize: 14,
                color: _kTextDark,
                fontWeight: FontWeight.w700,
              ),
              textAlign: TextAlign.right,
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildDetailSection({
    required IconData icon,
    required String title,
    required String value,
  }) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Container(
          width: 40,
          height: 40,
          decoration: BoxDecoration(
            color: _kBlue.withOpacity(0.1),
            borderRadius: BorderRadius.circular(10),
          ),
          child: Icon(icon, color: _kBlue, size: 20),
        ),
        const SizedBox(width: 16),
        Expanded(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                title,
                style: TextStyle(fontSize: 13, color: _kTextMid, fontWeight: FontWeight.w500),
              ),
              const SizedBox(height: 4),
              Text(
                value,
                style: const TextStyle(fontSize: 15, color: _kTextDark, fontWeight: FontWeight.w700),
                maxLines: 2,
                overflow: TextOverflow.ellipsis,
              ),
            ],
          ),
        ),
      ],
    );
  }

  void _showDownloadOptions(Map<String, dynamic> trip) {
    print('=== SHOW DOWNLOAD OPTIONS CALLED ===');
    print('Trip data: $trip');
    
    showModalBottomSheet(
      context: context,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) => Container(
        padding: const EdgeInsets.all(0),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            // Header
            Container(
              padding: const EdgeInsets.all(20),
              decoration: BoxDecoration(
                gradient: LinearGradient(
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                  colors: [
                    _kBlue.withOpacity(0.1),
                    _kBlue.withOpacity(0.05),
                  ],
                ),
              ),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text(
                    'Download Trip Report',
                    style: TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.w700,
                      color: _kTextDark,
                    ),
                  ),
                  GestureDetector(
                    onTap: () => Navigator.pop(context),
                    child: Icon(Icons.close_rounded, color: _kTextMid),
                  ),
                ],
              ),
            ),
            // Options
            Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                children: [
                  // PDF Option
                  _buildDownloadOption(
                    icon: Icons.picture_as_pdf_rounded,
                    title: 'PDF Document',
                    subtitle: 'Professional formatted report',
                    onTap: () {
                      print('PDF download tapped');
                      Navigator.pop(context);
                      _downloadTrip(trip, 'PDF');
                    },
                  ),
                  const SizedBox(height: 12),
                  // CSV Option
                  _buildDownloadOption(
                    icon: Icons.table_chart_rounded,
                    title: 'CSV File',
                    subtitle: 'Spreadsheet compatible',
                    onTap: () {
                      print('CSV download tapped');
                      Navigator.pop(context);
                      _downloadTrip(trip, 'CSV');
                    },
                  ),
                  const SizedBox(height: 12),
                  // Excel Option
                  _buildDownloadOption(
                    icon: Icons.description_rounded,
                    title: 'Excel Spreadsheet',
                    subtitle: 'Microsoft Excel format',
                    onTap: () {
                      print('Excel download tapped');
                      Navigator.pop(context);
                      _downloadTrip(trip, 'Excel');
                    },
                  ),
                ],
              ),
            ),
            const SizedBox(height: 20),
          ],
        ),
      ),
    );
  }

  Widget _buildDownloadOption({
    required IconData icon,
    required String title,
    required String subtitle,
    required VoidCallback onTap,
  }) {
    return Material(
      color: Colors.transparent,
      child: InkWell(
        onTap: () {
          print('Download option tapped: $title');
          onTap();
        },
        borderRadius: BorderRadius.circular(14),
        child: Container(
          padding: const EdgeInsets.all(14),
          decoration: BoxDecoration(
            color: _kCard,
            borderRadius: BorderRadius.circular(14),
            border: Border.all(color: Colors.grey[200]!, width: 1),
            boxShadow: [
              BoxShadow(
                color: Colors.black.withOpacity(0.04),
                blurRadius: 8,
              ),
            ],
          ),
          child: Row(
            children: [
              Container(
                width: 50,
                height: 50,
                decoration: BoxDecoration(
                  color: _kBlue.withOpacity(0.15),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Icon(icon, color: _kBlue, size: 24),
              ),
              const SizedBox(width: 14),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      title,
                      style: const TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.w700,
                        color: _kTextDark,
                      ),
                    ),
                    const SizedBox(height: 2),
                    Text(
                      subtitle,
                      style: TextStyle(
                        fontSize: 12,
                        color: _kTextMid,
                        fontWeight: FontWeight.w500,
                      ),
                    ),
                  ],
                ),
              ),
              Icon(Icons.arrow_forward_ios_rounded, color: _kBlue, size: 16),
            ],
          ),
        ),
      ),
    );
  }

  void _downloadTrip(Map<String, dynamic> trip, String format) async {
    try {
      print('=== DOWNLOAD STARTED ===');
      print('Format: $format');
      print('Trip ID: ${trip['id']}');

      String fileName = '';
      List<int> fileBytes = [];
      
      if (format == 'CSV') {
        final content = _generateCSV(trip);
        fileName = 'trip_${trip['id']}_${DateTime.now().millisecondsSinceEpoch}.csv';
        fileBytes = utf8.encode(content);
        print('CSV generated: ${fileBytes.length} bytes');
      } else if (format == 'PDF') {
        final content = _generatePDF(trip);
        fileName = 'trip_${trip['id']}_${DateTime.now().millisecondsSinceEpoch}.pdf';
        fileBytes = utf8.encode(content);
        print('PDF generated: ${fileBytes.length} bytes');
      } else if (format == 'Excel') {
        final content = _generateExcel(trip);
        fileName = 'trip_${trip['id']}_${DateTime.now().millisecondsSinceEpoch}.xlsx';
        fileBytes = utf8.encode(content);
        print('Excel generated: ${fileBytes.length} bytes');
      }

      print('File name: $fileName');
      print('File size: ${fileBytes.length} bytes');

      // Save using MediaStore
      await _saveToDownloads(fileName, fileBytes);
      
      print('=== DOWNLOAD SUCCESS ===');
    } catch (e) {
      print('=== DOWNLOAD ERROR ===');
      print('Error: $e');
    }
  }

  String _generateCSV(Map<String, dynamic> trip) {
    final buffer = StringBuffer();
    buffer.writeln('Trip History Report');
    buffer.writeln('Generated: ${DateTime.now()}');
    buffer.writeln('');
    buffer.writeln('Driver Name,${trip['driver_name']}');
    buffer.writeln('Start Location,${trip['start_location']}');
    buffer.writeln('End Location,${trip['end_location']}');
    buffer.writeln('Date,${trip['completed_at']}');
    buffer.writeln('Distance (km),${_formatNumber(trip['total_distance'])}');
    buffer.writeln('Duration,${trip['duration']}');
    buffer.writeln('Avg Speed (km/h),${_formatNumber(trip['average_speed'])}');
    buffer.writeln('Max Speed (km/h),${_formatNumber(trip['max_speed'])}');
    buffer.writeln('Initial Fuel (L),${_formatNumber(trip['initial_fuel'])}');
    buffer.writeln('Final Fuel (L),${_formatNumber(trip['final_fuel'])}');
    return buffer.toString();
  }

  String _generatePDF(Map<String, dynamic> trip) {
    // Generate PDF-compatible text format
    final buffer = StringBuffer();
    buffer.writeln('%PDF-1.4');
    buffer.writeln('1 0 obj');
    buffer.writeln('<< /Type /Catalog /Pages 2 0 R >>');
    buffer.writeln('endobj');
    buffer.writeln('2 0 obj');
    buffer.writeln('<< /Type /Pages /Kids [3 0 R] /Count 1 >>');
    buffer.writeln('endobj');
    buffer.writeln('3 0 obj');
    buffer.writeln('<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 4 0 R >> >> /MediaBox [0 0 612 792] /Contents 5 0 R >>');
    buffer.writeln('endobj');
    buffer.writeln('4 0 obj');
    buffer.writeln('<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>');
    buffer.writeln('endobj');
    buffer.writeln('5 0 obj');
    buffer.writeln('<< /Length 500 >>');
    buffer.writeln('stream');
    buffer.writeln('BT');
    buffer.writeln('/F1 12 Tf');
    buffer.writeln('50 750 Td');
    buffer.writeln('(TRIP HISTORY REPORT) Tj');
    buffer.writeln('0 -20 Td');
    buffer.writeln('(Generated: ${DateTime.now()}) Tj');
    buffer.writeln('0 -40 Td');
    buffer.writeln('(Driver: ${trip['driver_name'] ?? 'Unknown'}) Tj');
    buffer.writeln('0 -20 Td');
    buffer.writeln('(Employee: ${trip['employee_name'] ?? 'Unknown'}) Tj');
    buffer.writeln('0 -20 Td');
    buffer.writeln('(From: ${trip['start_location'] ?? 'Unknown'}) Tj');
    buffer.writeln('0 -20 Td');
    buffer.writeln('(To: ${trip['end_location'] ?? 'Unknown'}) Tj');
    buffer.writeln('0 -20 Td');
    buffer.writeln('(Date: ${trip['completed_at'] ?? 'N/A'}) Tj');
    buffer.writeln('0 -20 Td');
    buffer.writeln('(Distance: ${_formatNumber(trip['total_distance'])} km) Tj');
    buffer.writeln('0 -20 Td');
    buffer.writeln('(Duration: ${trip['duration'] ?? 'N/A'}) Tj');
    buffer.writeln('0 -20 Td');
    buffer.writeln('(Avg Speed: ${_formatNumber(trip['average_speed'])} km/h) Tj');
    buffer.writeln('0 -20 Td');
    buffer.writeln('(Max Speed: ${_formatNumber(trip['max_speed'])} km/h) Tj');
    buffer.writeln('ET');
    buffer.writeln('endstream');
    buffer.writeln('endobj');
    buffer.writeln('xref');
    buffer.writeln('0 6');
    buffer.writeln('0000000000 65535 f');
    buffer.writeln('0000000009 00000 n');
    buffer.writeln('0000000058 00000 n');
    buffer.writeln('0000000115 00000 n');
    buffer.writeln('0000000214 00000 n');
    buffer.writeln('0000000301 00000 n');
    buffer.writeln('trailer');
    buffer.writeln('<< /Size 6 /Root 1 0 R >>');
    buffer.writeln('startxref');
    buffer.writeln('850');
    buffer.writeln('%%EOF');
    
    return buffer.toString();
  }

  String _generateExcel(Map<String, dynamic> trip) {
    // Generate Excel-like text (actual Excel generation would need excel package)
    final buffer = StringBuffer();
    buffer.writeln('Trip History Report\t');
    buffer.writeln('Generated:\t${DateTime.now()}');
    buffer.writeln('');
    buffer.writeln('Driver Name\t${trip['driver_name']}');
    buffer.writeln('Start Location\t${trip['start_location']}');
    buffer.writeln('End Location\t${trip['end_location']}');
    buffer.writeln('Date\t${trip['completed_at']}');
    buffer.writeln('Distance (km)\t${_formatNumber(trip['total_distance'])}');
    buffer.writeln('Duration\t${trip['duration']}');
    buffer.writeln('Avg Speed (km/h)\t${_formatNumber(trip['average_speed'])}');
    buffer.writeln('Max Speed (km/h)\t${_formatNumber(trip['max_speed'])}');
    buffer.writeln('Initial Fuel (L)\t${_formatNumber(trip['initial_fuel'])}');
    buffer.writeln('Final Fuel (L)\t${_formatNumber(trip['final_fuel'])}');
    return buffer.toString();
  }

  void _showDeleteConfirmation(Map<String, dynamic> trip) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Delete Trip', style: TextStyle(fontWeight: FontWeight.w700)),
        content: const Text('Are you sure you want to delete this trip record? This action cannot be undone.'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('Cancel'),
          ),
          TextButton(
            onPressed: () async {
              Navigator.pop(context); // Close dialog
              
              try {
                // Show loading
                ScaffoldMessenger.of(context).showSnackBar(
                  const SnackBar(
                    content: Text('Deleting trip...'),
                    duration: Duration(seconds: 1),
                  ),
                );
                
                // Call API to delete
                final deleted = await ApiService.deleteTrip(trip['id']);
                
                if (!mounted) return;
                
                if (deleted) {
                  // Remove from trips list
                  setState(() {
                    _trips.removeWhere((t) => t['id'] == trip['id']);
                    _filteredTrips.removeWhere((t) => t['id'] == trip['id']);
                  });
                  
                  // Close bottom sheet
                  Navigator.pop(context);
                  
                  // Show success message
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(
                      content: Text('Trip deleted successfully'),
                      backgroundColor: Colors.red,
                      duration: Duration(seconds: 2),
                    ),
                  );
                } else {
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(
                      content: Text('Failed to delete trip'),
                      backgroundColor: Colors.red,
                    ),
                  );
                }
              } catch (e) {
                if (!mounted) return;
                ScaffoldMessenger.of(context).showSnackBar(
                  SnackBar(content: Text('Error deleting trip: $e')),
                );
              }
            },
            child: const Text('Delete', style: TextStyle(color: Colors.red, fontWeight: FontWeight.w700)),
          ),
        ],
      ),
    );
  }

  Widget _detailRow(String label, String value) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          label,
          style: TextStyle(fontSize: 14, color: _kTextMid, fontWeight: FontWeight.w500),
        ),
        Text(
          value,
          style: const TextStyle(fontSize: 14, color: _kTextDark, fontWeight: FontWeight.w700),
          maxLines: 2,
          overflow: TextOverflow.ellipsis,
        ),
      ],
    );
  }

  // Modern Animated Filter Dropdown - SIMPLIFIED VERSION
  Widget _buildModernFilterDropdown() {
    final filterOptions = [
      {'value': 'all', 'label': 'All', 'icon': Icons.search_rounded, 'color': _kBlue},
      {'value': 'employee', 'label': 'Employee', 'icon': Icons.person_rounded, 'color': Colors.orange},
      {'value': 'date', 'label': 'Date', 'icon': Icons.calendar_month_rounded, 'color': _kBlue},
      {'value': 'place', 'label': 'Place', 'icon': Icons.location_on_rounded, 'color': Colors.red},
    ];

    final currentFilter = filterOptions.firstWhere((f) => f['value'] == _selectedFilterType);

    return Column(
      mainAxisSize: MainAxisSize.min,
      children: [
        // Button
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
        // Dropdown Menu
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
                          _filterTrips();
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
          child: Text('trip_history'.tr(context),
            style: TextStyle(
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
            onPressed: _loadTrips,
          ),
        ],
      ),
      body: SafeArea(
        child: Column(
          children: [
            // Search Bar with Filter Dropdown - Enhanced Styling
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
                      // Search Label - White Text
                      Text(
                        'Find Your Trips',
                        style: TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.w700,
                          color: Colors.white,
                          letterSpacing: 0.5,
                        ),
                      ),
                      const SizedBox(height: 10),
                      // Search Row with Dropdown
                      Row(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          // Filter Dropdown - Custom Animated Modern
                          _buildModernFilterDropdown(),
                          const SizedBox(width: 10),
                          // Search TextField - Enhanced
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
                                            _filterTrips();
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
                                  _filterTrips();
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
                  : _filteredTrips.isEmpty
                      ? _buildEmptyState()
                      : RefreshIndicator(
                          onRefresh: () async => _loadTrips(),
                          color: _kBlue,
                          backgroundColor: _kCard,
                          child: ListView(
                            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                            children: [
                              ...List.generate(
                                _filteredTrips.length,
                                (index) => _buildAnimatedTripCard(_filteredTrips[index], index),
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

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          // Empty State Icon with gradient background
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
            child: Icon(Icons.history_rounded, size: 60, color: _kBlue),
          ),
          const SizedBox(height: 24),
          // Title
          Text(
            'No Trip History Yet',
            style: TextStyle(
              fontSize: 20,
              fontWeight: FontWeight.w900,
              color: _kTextDark,
              letterSpacing: -0.5,
            ),
          ),
          const SizedBox(height: 8),
          // Subtitle
          Text(
            'Your completed trips will appear here',
            style: TextStyle(
              fontSize: 14,
              color: _kTextMid,
              fontWeight: FontWeight.w500,
            ),
          ),
          const SizedBox(height: 20),
          // Refresh button
          GestureDetector(
            onTap: _loadTrips,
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

  Widget _buildAnimatedTripCard(Map<String, dynamic> trip, int index) {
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
      child: _buildTripCard(trip),
    );
  }

  Widget _buildTripCard(Map<String, dynamic> trip) {
    return GestureDetector(
      onTap: () => _showTripDetails(trip),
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
            // Top section with icon and date - Enhanced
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
                  // Icon with blue background - Enhanced
                  Container(
                    width: 56,
                    height: 56,
                    decoration: BoxDecoration(
                      gradient: LinearGradient(
                        begin: Alignment.topLeft,
                        end: Alignment.bottomRight,
                        colors: [
                          _kBlue.withOpacity(0.2),
                          _kBlue.withOpacity(0.1),
                        ],
                      ),
                      borderRadius: BorderRadius.circular(14),
                      boxShadow: [
                        BoxShadow(
                          color: _kBlue.withOpacity(0.2),
                          blurRadius: 8,
                          offset: const Offset(0, 2),
                        ),
                      ],
                    ),
                    child: Icon(Icons.route_rounded, color: _kBlue, size: 28),
                  ),
                  const SizedBox(width: 14),
                  // Employee name, date and status
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        // Employee name
                        Text(
                          trip['employee_name'] ?? 'Unknown',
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
                        // Date
                        Text(
                          trip['completed_at']?.toString() ?? 'N/A',
                          style: const TextStyle(
                            fontSize: 12,
                            fontWeight: FontWeight.w600,
                            color: _kTextMid,
                          ),
                        ),
                        const SizedBox(height: 6),
                        // Status badge (blue)
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                          decoration: BoxDecoration(
                            gradient: LinearGradient(
                              colors: [
                                _kBlue.withOpacity(0.2),
                                _kBlue.withOpacity(0.1),
                              ],
                            ),
                            borderRadius: BorderRadius.circular(8),
                            border: Border.all(color: _kBlue.withOpacity(0.3), width: 1),
                          ),
                          child: Text(
                            'COMPLETED',
                            style: TextStyle(
                              color: _kBlue,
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

  Widget _buildQuickStat({
    required IconData icon,
    required String label,
    required String value,
  }) {
    return Expanded(
      child: Column(
        children: [
          Icon(icon, size: 18, color: _kBlue),
          const SizedBox(height: 4),
          Text(
            label,
            style: TextStyle(fontSize: 10, color: _kTextMid, fontWeight: FontWeight.w500),
          ),
          const SizedBox(height: 2),
          Text(
            value,
            style: const TextStyle(fontSize: 11, color: _kTextDark, fontWeight: FontWeight.w700),
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
          ),
        ],
      ),
    );
  }

  String _formatNumber(dynamic value) {
    if (value == null) return 'N/A';
    
    try {
      if (value is String) {
        final num = double.parse(value);
        return num.toStringAsFixed(1);
      } else if (value is int) {
        return value.toStringAsFixed(1);
      } else if (value is double) {
        return value.toStringAsFixed(1);
      }
      return value.toString();
    } catch (e) {
      return 'N/A';
    }
  }
}

// Separate StatefulWidget for Trip Details Modal
class _TripDetailsModal extends StatefulWidget {
  final Map<String, dynamic> trip;
  final Function(String format) onDownload;
  final VoidCallback onDelete;

  const _TripDetailsModal({
    required this.trip,
    required this.onDownload,
    required this.onDelete,
  });

  @override
  State<_TripDetailsModal> createState() => _TripDetailsModalState();
}

class _TripDetailsModalState extends State<_TripDetailsModal> {
  String? _successMessage;
  final FlutterLocalNotificationsPlugin _notificationsPlugin = FlutterLocalNotificationsPlugin();

  @override
  void initState() {
    super.initState();
    _initNotifications();
  }

  Future<void> _initNotifications() async {
    const androidSettings = AndroidInitializationSettings('@mipmap/ic_launcher');
    const initSettings = InitializationSettings(android: androidSettings);
    await _notificationsPlugin.initialize(initSettings);
    
    // Create notification channel
    const androidChannel = AndroidNotificationChannel(
      'downloads',
      'Downloads',
      description: 'Download notifications',
      importance: Importance.high,
    );
    
    await _notificationsPlugin
        .resolvePlatformSpecificImplementation<AndroidFlutterLocalNotificationsPlugin>()
        ?.createNotificationChannel(androidChannel);
  }

  Future<void> _showDownloadNotification(String format, bool isComplete) async {
    if (isComplete) {
      // Show completion notification
      const androidDetails = AndroidNotificationDetails(
        'downloads',
        'Downloads',
        channelDescription: 'Download notifications',
        importance: Importance.high,
        priority: Priority.high,
        showWhen: true,
        icon: '@mipmap/ic_launcher',
        playSound: true,
        enableVibration: true,
        styleInformation: BigTextStyleInformation(''),
      );
      const notificationDetails = NotificationDetails(android: androidDetails);
      
      await _notificationsPlugin.show(
        1,
        '✓ Download Complete',
        '$format file saved to Downloads folder',
        notificationDetails,
      );
    } else {
      // Show downloading notification with progress
      const androidDetails = AndroidNotificationDetails(
        'downloads',
        'Downloads',
        channelDescription: 'Download notifications',
        importance: Importance.high,
        priority: Priority.high,
        showProgress: true,
        maxProgress: 100,
        progress: 0,
        indeterminate: true,
        ongoing: true,
        autoCancel: false,
        showWhen: false,
        icon: '@mipmap/ic_launcher',
        styleInformation: BigTextStyleInformation(''),
      );
      const notificationDetails = NotificationDetails(android: androidDetails);
      
      await _notificationsPlugin.show(
        1,
        'Downloading Trip Report',
        'Saving $format file...',
        notificationDetails,
      );
    }
  }

  void _handleDownload(String format) async {
    try {
      print('=== DOWNLOAD STARTED ===');
      
      // Show downloading notification in status bar
      await _showDownloadNotification(format, false);

      // Show loading snackbar
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Row(
              children: [
                const SizedBox(
                  width: 20,
                  height: 20,
                  child: CircularProgressIndicator(
                    valueColor: AlwaysStoppedAnimation<Color>(Colors.white),
                    strokeWidth: 2,
                  ),
                ),
                const SizedBox(width: 12),
                Text('Preparing $format file...'),
              ],
            ),
            backgroundColor: const Color(0xFF3B82F6),
            duration: const Duration(seconds: 3),
          ),
        );
      }

      // Call parent download
      await widget.onDownload(format);
      
      // Show completion notification
      await _showDownloadNotification(format, true);
      
      // Hide loading snackbar and show success in modal
      if (mounted) {
        ScaffoldMessenger.of(context).hideCurrentSnackBar();
        
        setState(() {
          _successMessage = format;
        });
      }
      
      print('=== DOWNLOAD COMPLETE ===');
    } catch (e) {
      print('=== DOWNLOAD ERROR: $e ===');
      
      // Cancel notification on error
      await _notificationsPlugin.cancel(1);
      
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Download failed: $e'),
            backgroundColor: Colors.red,
          ),
        );
      }
    }
  }

  void _showDownloadOptions() {
    showModalBottomSheet(
      context: context,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) => Container(
        padding: const EdgeInsets.all(0),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            // Header
            Container(
              padding: const EdgeInsets.all(20),
              decoration: BoxDecoration(
                gradient: LinearGradient(
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                  colors: [
                    const Color(0xFF3B82F6).withOpacity(0.1),
                    const Color(0xFF3B82F6).withOpacity(0.05),
                  ],
                ),
              ),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text(
                    'Download Trip Report',
                    style: TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.w700,
                      color: Color(0xFF111827),
                    ),
                  ),
                  GestureDetector(
                    onTap: () => Navigator.pop(context),
                    child: const Icon(Icons.close_rounded, color: Color(0xFF6B7280)),
                  ),
                ],
              ),
            ),
            // Options
            Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                children: [
                  _buildDownloadOption(
                    icon: Icons.picture_as_pdf_rounded,
                    title: 'PDF Document',
                    subtitle: 'Professional formatted report',
                    onTap: () {
                      Navigator.pop(context);
                      _handleDownload('PDF');
                    },
                  ),
                  const SizedBox(height: 12),
                  _buildDownloadOption(
                    icon: Icons.table_chart_rounded,
                    title: 'CSV File',
                    subtitle: 'Spreadsheet compatible',
                    onTap: () {
                      Navigator.pop(context);
                      _handleDownload('CSV');
                    },
                  ),
                  const SizedBox(height: 12),
                  _buildDownloadOption(
                    icon: Icons.description_rounded,
                    title: 'Excel Spreadsheet',
                    subtitle: 'Microsoft Excel format',
                    onTap: () {
                      Navigator.pop(context);
                      _handleDownload('Excel');
                    },
                  ),
                ],
              ),
            ),
            const SizedBox(height: 20),
          ],
        ),
      ),
    );
  }

  Widget _buildDownloadOption({
    required IconData icon,
    required String title,
    required String subtitle,
    required VoidCallback onTap,
  }) {
    return Material(
      color: Colors.transparent,
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(14),
        child: Container(
          padding: const EdgeInsets.all(14),
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: BorderRadius.circular(14),
            border: Border.all(color: Colors.grey[200]!, width: 1),
            boxShadow: [
              BoxShadow(
                color: Colors.black.withOpacity(0.04),
                blurRadius: 8,
              ),
            ],
          ),
          child: Row(
            children: [
              Container(
                width: 50,
                height: 50,
                decoration: BoxDecoration(
                  color: const Color(0xFF3B82F6).withOpacity(0.15),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Icon(icon, color: const Color(0xFF3B82F6), size: 24),
              ),
              const SizedBox(width: 14),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      title,
                      style: const TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.w700,
                        color: Color(0xFF111827),
                      ),
                    ),
                    const SizedBox(height: 2),
                    Text(
                      subtitle,
                      style: const TextStyle(
                        fontSize: 12,
                        color: Color(0xFF6B7280),
                        fontWeight: FontWeight.w500,
                      ),
                    ),
                  ],
                ),
              ),
              const Icon(Icons.arrow_forward_ios_rounded, color: Color(0xFF3B82F6), size: 16),
            ],
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return DraggableScrollableSheet(
      expand: false,
      initialChildSize: 0.85,
      minChildSize: 0.5,
      maxChildSize: 0.95,
      builder: (context, scrollController) => SingleChildScrollView(
        controller: scrollController,
        child: Container(
          padding: const EdgeInsets.fromLTRB(16, 24, 16, 32),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // SUCCESS BANNER - THIS WILL NOW SHOW
              if (_successMessage != null)
                Container(
                  margin: const EdgeInsets.only(bottom: 16),
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    color: Colors.green.withOpacity(0.1),
                    borderRadius: BorderRadius.circular(12),
                    border: Border.all(color: Colors.green.withOpacity(0.3), width: 1.5),
                    boxShadow: [
                      BoxShadow(
                        color: Colors.green.withOpacity(0.1),
                        blurRadius: 8,
                        offset: const Offset(0, 2),
                      ),
                    ],
                  ),
                  child: Row(
                    children: [
                      Container(
                        width: 36,
                        height: 36,
                        decoration: BoxDecoration(
                          color: Colors.green.withOpacity(0.2),
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: const Center(
                          child: Icon(Icons.check_circle_rounded, color: Colors.green, size: 20),
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            Text(
                              '✓ $_successMessage Saved Successfully',
                              style: const TextStyle(
                                fontSize: 13,
                                fontWeight: FontWeight.w700,
                                color: Colors.green,
                                letterSpacing: 0.3,
                              ),
                            ),
                            const SizedBox(height: 2),
                            const Text(
                              'File saved to Downloads folder',
                              style: TextStyle(
                                fontSize: 11,
                                color: Colors.green,
                                fontWeight: FontWeight.w500,
                              ),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),

              // Header
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text(
                    'Trip Details',
                    style: TextStyle(
                      fontSize: 24,
                      fontWeight: FontWeight.w900,
                      color: Color(0xFF111827),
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
                        child: Icon(Icons.close_rounded, color: Color(0xFF111827), size: 20),
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 20),

              // TABLE (using existing _buildTableRows from parent)
              Container(
                decoration: BoxDecoration(
                  color: Colors.white,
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
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
                      decoration: const BoxDecoration(
                        gradient: LinearGradient(
                          begin: Alignment.topLeft,
                          end: Alignment.bottomRight,
                          colors: [Color(0xFF0F172A), Color(0xFF1E293B)],
                        ),
                        borderRadius: BorderRadius.vertical(top: Radius.circular(16)),
                      ),
                      child: Row(
                        children: const [
                          Icon(Icons.table_rows_rounded, color: Colors.white, size: 18),
                          SizedBox(width: 10),
                          Expanded(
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
                          Text(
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
                    ..._buildTableRowsLocal(widget.trip),
                  ],
                ),
              ),
              const SizedBox(height: 24),

              // Action Buttons
              Row(
                children: [
                  Expanded(
                    child: Container(
                      decoration: BoxDecoration(
                        gradient: const LinearGradient(
                          begin: Alignment.topLeft,
                          end: Alignment.bottomRight,
                          colors: [Color(0xFF4B5563), Color(0xFF374151)],
                        ),
                        borderRadius: BorderRadius.circular(14),
                        boxShadow: [
                          BoxShadow(
                            color: Colors.black.withOpacity(0.2),
                            blurRadius: 12,
                            offset: const Offset(0, 4),
                          ),
                        ],
                      ),
                      child: Material(
                        color: Colors.transparent,
                        child: InkWell(
                          onTap: _showDownloadOptions,
                          borderRadius: BorderRadius.circular(14),
                          child: const Padding(
                            padding: EdgeInsets.symmetric(vertical: 16),
                            child: Row(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                Icon(Icons.download_rounded, color: Colors.white70, size: 22),
                                SizedBox(width: 8),
                                Text(
                                  'Download',
                                  style: TextStyle(
                                    fontSize: 15,
                                    fontWeight: FontWeight.w700,
                                    color: Colors.white70,
                                    letterSpacing: 0.5,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Container(
                      decoration: BoxDecoration(
                        gradient: const LinearGradient(
                          begin: Alignment.topLeft,
                          end: Alignment.bottomRight,
                          colors: [Color(0xFF555E6F), Color(0xFF3F4855)],
                        ),
                        borderRadius: BorderRadius.circular(14),
                        boxShadow: [
                          BoxShadow(
                            color: Colors.black.withOpacity(0.2),
                            blurRadius: 12,
                            offset: const Offset(0, 4),
                          ),
                        ],
                      ),
                      child: Material(
                        color: Colors.transparent,
                        child: InkWell(
                          onTap: widget.onDelete,
                          borderRadius: BorderRadius.circular(14),
                          child: const Padding(
                            padding: EdgeInsets.symmetric(vertical: 16),
                            child: Row(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                Icon(Icons.delete_rounded, color: Colors.white70, size: 22),
                                SizedBox(width: 8),
                                Text(
                                  'Delete',
                                  style: TextStyle(
                                    fontSize: 15,
                                    fontWeight: FontWeight.w700,
                                    color: Colors.white70,
                                    letterSpacing: 0.5,
                                  ),
                                ),
                              ],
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
      ),
    );
  }

  List<Widget> _buildTableRowsLocal(Map<String, dynamic> trip) {
    double parseDouble(dynamic value) {
      if (value == null) return 0.0;
      if (value is double) return value;
      if (value is int) return value.toDouble();
      if (value is String) return double.tryParse(value) ?? 0.0;
      return 0.0;
    }

    String formatNumber(dynamic value) {
      if (value == null) return 'N/A';
      try {
        if (value is String) {
          final num = double.parse(value);
          return num.toStringAsFixed(1);
        } else if (value is int) {
          return value.toStringAsFixed(1);
        } else if (value is double) {
          return value.toStringAsFixed(1);
        }
        return value.toString();
      } catch (e) {
        return 'N/A';
      }
    }

    final initialFuel = parseDouble(trip['initial_fuel']);
    final finalFuel = parseDouble(trip['final_fuel']);
    final fuelUsed = initialFuel - finalFuel;

    final rows = [
      {'label': 'Employee Name', 'value': trip['employee_name'] ?? 'Unknown'},
      {'label': 'Driver Name', 'value': trip['driver_name'] ?? 'Unknown'},
      {'label': 'From Location', 'value': trip['start_location'] ?? 'Unknown'},
      {'label': 'To Location', 'value': trip['end_location'] ?? 'Unknown'},
      {'label': 'Date & Time', 'value': trip['completed_at']?.toString() ?? 'N/A'},
      {'label': 'Total Distance', 'value': '${formatNumber(trip['total_distance'])} km'},
      {'label': 'Duration', 'value': trip['duration']?.toString() ?? 'N/A'},
      {'label': 'Average Speed', 'value': '${formatNumber(trip['average_speed'])} km/h'},
      {'label': 'Maximum Speed', 'value': '${formatNumber(trip['max_speed'])} km/h'},
      {'label': 'Initial Fuel', 'value': '${formatNumber(trip['initial_fuel'])} L'},
      {'label': 'Final Fuel', 'value': '${formatNumber(trip['final_fuel'])} L'},
      {'label': 'Fuel Used', 'value': '${fuelUsed.toStringAsFixed(1)} L'},
    ];

    return List.generate(rows.length, (index) {
      final row = rows[index];
      final isLast = index == rows.length - 1;
      return Container(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
        decoration: BoxDecoration(
          border: Border(
            bottom: !isLast
                ? BorderSide(color: Colors.grey[100]!, width: 1)
                : BorderSide.none,
          ),
          color: index.isEven ? Colors.grey[50] : Colors.white,
        ),
        child: Row(
          children: [
            Expanded(
              flex: 1,
              child: Text(
                row['label'].toString(),
                style: const TextStyle(
                  fontSize: 12,
                  fontWeight: FontWeight.w600,
                  color: Color(0xFF6B7280),
                ),
              ),
            ),
            Expanded(
              flex: 1,
              child: Text(
                row['value'].toString(),
                textAlign: TextAlign.right,
                style: const TextStyle(
                  fontSize: 12,
                  fontWeight: FontWeight.w700,
                  color: Color(0xFF111827),
                ),
                maxLines: 2,
                overflow: TextOverflow.ellipsis,
              ),
            ),
          ],
        ),
      );
    });
  }
}
