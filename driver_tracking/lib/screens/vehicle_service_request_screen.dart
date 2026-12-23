import 'package:flutter/material.dart';
import 'dart:io';
import '../models/user_model.dart';
import '../services/localization_service.dart';
import '../services/service_request_api.dart';

const Color _kDarkBg = Color(0xFF0F172A);
const Color _kLightBg = Color(0xFFF5F6F8);
const Color _kCard = Colors.white;
const Color _kTextDark = Color(0xFF111827);
const Color _kTextMid = Color(0xFF6B7280);
const Color _kLightBlue = Color(0xFFE0E7FF);

class VehicleServiceRequestScreen extends StatefulWidget {
  final UserModel driver;
  const VehicleServiceRequestScreen({super.key, required this.driver});

  @override
  State<VehicleServiceRequestScreen> createState() => _VehicleServiceRequestScreenState();
}

class _VehicleServiceRequestScreenState extends State<VehicleServiceRequestScreen> {
  final _formKey = GlobalKey<FormState>();
  
  // Form Controllers
  final TextEditingController _vehiclePlateController = TextEditingController();
  final TextEditingController _vehicleModelController = TextEditingController();
  final TextEditingController _driverNameController = TextEditingController();
  final TextEditingController _problemDescriptionController = TextEditingController();
  final TextEditingController _currentMileageController = TextEditingController();
  final TextEditingController _additionalCommentsController = TextEditingController();
  
  String? _selectedServiceCategory;
  DateTime? _requestDate;
  String _selectedPriority = 'Medium';
  List<File> _uploadedPhotos = [];

  final List<String> _serviceCategories = [
    'Engine Problem',
    'Brake Issue',
    'Electrical Problem',
    'Tire/Wheel Issue',
    'Transmission Problem',
    'Suspension Issue',
    'Body/Paint Damage',
    'Air Conditioning',
    'Oil Leak',
    'Strange Noise',
    'Other',
  ];

  @override
  void initState() {
    super.initState();
    _driverNameController.text = widget.driver.name;
  }

  @override
  void dispose() {
    _vehiclePlateController.dispose();
    _vehicleModelController.dispose();
    _driverNameController.dispose();
    _problemDescriptionController.dispose();
    _currentMileageController.dispose();
    _additionalCommentsController.dispose();
    super.dispose();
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
        title: const Text(
          'Vehicle Service Request',
          style: TextStyle(
            color: Colors.white,
            fontSize: 18,
            fontWeight: FontWeight.w600,
          ),
        ),
        centerTitle: true,
      ),
      body: SingleChildScrollView(
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Form(
            key: _formKey,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Header Card
                _buildHeaderCard(),
                const SizedBox(height: 20),
                
                // A. Vehicle Information
                _buildSectionCard(
                  'A. Vehicle Information',
                  Icons.directions_car,
                  [
                    _buildTextField(
                      controller: _vehiclePlateController,
                      label: 'Vehicle Plate Number *',
                      icon: Icons.confirmation_number,
                      enabled: false,
                    ),
                    const SizedBox(height: 16),
                    _buildTextField(
                      controller: _vehicleModelController,
                      label: 'Vehicle Model *',
                      icon: Icons.car_rental,
                      enabled: false,
                    ),
                    const SizedBox(height: 16),
                    _buildTextField(
                      controller: _driverNameController,
                      label: 'Driver Name *',
                      icon: Icons.person,
                      enabled: false,
                    ),
                  ],
                ),
                const SizedBox(height: 20),

                // B. Service Information
                _buildSectionCard(
                  'B. Service Information',
                  Icons.build_circle,
                  [
                    _buildDropdownField(
                      label: 'Service Category *',
                      value: _selectedServiceCategory,
                      items: _serviceCategories,
                      icon: Icons.category,
                      onChanged: (value) {
                        setState(() {
                          _selectedServiceCategory = value;
                        });
                      },
                    ),
                    const SizedBox(height: 16),
                    _buildTextField(
                      controller: _problemDescriptionController,
                      label: 'Problem Description *',
                      icon: Icons.description,
                      maxLines: 4,
                      hint: 'Describe the problem in detail...',
                      validator: (value) {
                        if (value == null || value.isEmpty) {
                          return 'Please describe the problem';
                        }
                        return null;
                      },
                    ),
                    const SizedBox(height: 16),
                    _buildDateField(),
                    const SizedBox(height: 16),
                    _buildPriorityField(),
                  ],
                ),
                const SizedBox(height: 20),

                // C. Supporting Information
                _buildSectionCard(
                  'C. Supporting Information',
                  Icons.info,
                  [
                    _buildTextField(
                      controller: _currentMileageController,
                      label: 'Current Mileage (km) *',
                      icon: Icons.speed,
                      keyboardType: TextInputType.number,
                      validator: (value) {
                        if (value == null || value.isEmpty) {
                          return 'Please enter current mileage';
                        }
                        return null;
                      },
                    ),
                    const SizedBox(height: 16),
                    _buildPhotoUploadField(),
                    const SizedBox(height: 16),
                    _buildTextField(
                      controller: _additionalCommentsController,
                      label: 'Additional Comments',
                      icon: Icons.comment,
                      maxLines: 3,
                      hint: 'Any additional information...',
                    ),
                  ],
                ),
                const SizedBox(height: 30),

                // Submit Button
                SizedBox(
                  width: double.infinity,
                  height: 56,
                  child: ElevatedButton(
                    onPressed: _submitRequest,
                    style: ElevatedButton.styleFrom(
                      backgroundColor: _kDarkBg,
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                      ),
                      elevation: 4,
                    ),
                    child: const Text(
                      'Submit Service Request',
                      style: TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w700,
                        color: Colors.white,
                      ),
                    ),
                  ),
                ),
                const SizedBox(height: 20),

                // Disclaimer
                _buildDisclaimer(),
                const SizedBox(height: 40),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildHeaderCard() {
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        gradient: LinearGradient(
          colors: [_kDarkBg, const Color(0xFF1e293b)],
        ),
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: _kDarkBg.withOpacity(0.3),
            blurRadius: 12,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Column(
        children: [
          const Icon(
            Icons.business,
            color: Color(0xFFfacc15),
            size: 40,
          ),
          const SizedBox(height: 12),
          const Text(
            'Government Vehicle',
            style: TextStyle(
              color: Colors.white,
              fontSize: 20,
              fontWeight: FontWeight.w700,
            ),
          ),
          const SizedBox(height: 4),
          const Text(
            'Management System',
            style: TextStyle(
              color: Colors.white70,
              fontSize: 16,
              fontWeight: FontWeight.w500,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildSectionCard(String title, IconData icon, List<Widget> children) {
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: _kCard,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: Colors.grey[200]!, width: 1),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.08),
            blurRadius: 15,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            padding: const EdgeInsets.symmetric(vertical: 12, horizontal: 16),
            decoration: BoxDecoration(
              gradient: LinearGradient(
                colors: [_kDarkBg, const Color(0xFF1e293b)],
              ),
              borderRadius: BorderRadius.circular(10),
            ),
            child: Row(
              children: [
                Icon(icon, color: const Color(0xFFfacc15), size: 24),
                const SizedBox(width: 12),
                Expanded(
                  child: Text(
                    title,
                    style: const TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.w700,
                      color: Colors.white,
                    ),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 20),
          ...children,
        ],
      ),
    );
  }

  Widget _buildTextField({
    required TextEditingController controller,
    required String label,
    required IconData icon,
    int maxLines = 1,
    String? hint,
    bool enabled = true,
    TextInputType? keyboardType,
    String? Function(String?)? validator,
  }) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: const TextStyle(
            fontSize: 14,
            fontWeight: FontWeight.w600,
            color: _kTextDark,
          ),
        ),
        const SizedBox(height: 8),
        TextFormField(
          controller: controller,
          enabled: enabled,
          maxLines: maxLines,
          keyboardType: keyboardType,
          validator: validator,
          style: TextStyle(
            fontSize: 15,
            fontWeight: FontWeight.w500,
            color: enabled ? _kTextDark : _kTextMid,
          ),
          decoration: InputDecoration(
            hintText: hint,
            prefixIcon: Icon(icon, color: enabled ? _kDarkBg : _kTextMid, size: 20),
            filled: true,
            fillColor: enabled ? Colors.white : Colors.grey[50],
            contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: BorderSide(color: Colors.grey[300]!, width: 1.5),
            ),
            enabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: BorderSide(color: Colors.grey[300]!, width: 1.5),
            ),
            focusedBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: BorderSide(color: _kDarkBg, width: 2),
            ),
            disabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: BorderSide(color: Colors.grey[200]!, width: 1),
            ),
            errorBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: const BorderSide(color: Color(0xFFEF4444), width: 1.5),
            ),
            focusedErrorBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: const BorderSide(color: Color(0xFFEF4444), width: 2),
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildDropdownField({
    required String label,
    required String? value,
    required List<String> items,
    required IconData icon,
    required void Function(String?) onChanged,
  }) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: const TextStyle(
            fontSize: 14,
            fontWeight: FontWeight.w600,
            color: _kTextDark,
          ),
        ),
        const SizedBox(height: 8),
        DropdownButtonFormField<String>(
          value: value,
          decoration: InputDecoration(
            hintText: 'Select option',
            prefixIcon: Icon(icon, color: _kDarkBg, size: 20),
            filled: true,
            fillColor: Colors.white,
            contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: BorderSide(color: Colors.grey[300]!, width: 1.5),
            ),
            enabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: BorderSide(color: Colors.grey[300]!, width: 1.5),
            ),
            focusedBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: BorderSide(color: _kDarkBg, width: 2),
            ),
            errorBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: const BorderSide(color: Color(0xFFEF4444), width: 1.5),
            ),
          ),
          validator: (value) {
            if (value == null || value.isEmpty) {
              return 'Please select a service category';
            }
            return null;
          },
          items: items.map((String item) {
            return DropdownMenuItem<String>(
              value: item,
              child: Text(
                item,
                style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w500),
              ),
            );
          }).toList(),
          onChanged: onChanged,
        ),
      ],
    );
  }

  Widget _buildDateField() {
    return InkWell(
      onTap: () async {
        final DateTime? picked = await showDatePicker(
          context: context,
          initialDate: _requestDate ?? DateTime.now(),
          firstDate: DateTime.now().subtract(const Duration(days: 7)),
          lastDate: DateTime.now(),
        );
        if (picked != null) {
          setState(() {
            _requestDate = picked;
          });
        }
      },
      child: InputDecorator(
        decoration: InputDecoration(
          labelText: 'Request Date *',
          prefixIcon: const Icon(Icons.calendar_today, color: _kDarkBg),
          filled: true,
          fillColor: Colors.white,
          border: OutlineInputBorder(
            borderRadius: BorderRadius.circular(12),
            borderSide: BorderSide(color: Colors.grey[300]!),
          ),
          enabledBorder: OutlineInputBorder(
            borderRadius: BorderRadius.circular(12),
            borderSide: BorderSide(color: Colors.grey[300]!),
          ),
        ),
        child: Text(
          _requestDate != null
              ? '${_requestDate!.day}/${_requestDate!.month}/${_requestDate!.year}'
              : 'Select date...',
          style: TextStyle(
            fontSize: 15,
            fontWeight: FontWeight.w500,
            color: _requestDate != null ? _kTextDark : _kTextMid,
          ),
        ),
      ),
    );
  }

  Widget _buildPriorityField() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          children: [
            const Icon(Icons.priority_high, color: _kDarkBg),
            const SizedBox(width: 8),
            const Text(
              'Priority *',
              style: TextStyle(
                fontSize: 15,
                fontWeight: FontWeight.w600,
                color: _kTextDark,
              ),
            ),
          ],
        ),
        const SizedBox(height: 12),
        _buildRadioOption('Normal', 'Normal', const Color(0xFF10B981)),
        _buildRadioOption('Urgent', 'Urgent', const Color(0xFFF59E0B)),
        _buildRadioOption('Critical – vehicle unsafe to drive', 'Critical', const Color(0xFFEF4444)),
      ],
    );
  }

  Widget _buildRadioOption(String title, String value, Color color) {
    return Container(
      margin: const EdgeInsets.only(bottom: 8),
      decoration: BoxDecoration(
        color: _selectedPriority == value ? color.withOpacity(0.1) : Colors.grey[50],
        borderRadius: BorderRadius.circular(12),
        border: Border.all(
          color: _selectedPriority == value ? color : Colors.grey[300]!,
          width: _selectedPriority == value ? 2 : 1,
        ),
      ),
      child: RadioListTile<String>(
        title: Text(
          title,
          style: TextStyle(
            fontSize: 14,
            fontWeight: _selectedPriority == value ? FontWeight.w600 : FontWeight.w500,
            color: _selectedPriority == value ? color : _kTextDark,
          ),
        ),
        value: value,
        groupValue: _selectedPriority,
        activeColor: color,
        onChanged: (String? newValue) {
          setState(() {
            _selectedPriority = newValue!;
          });
        },
      ),
    );
  }

  Widget _buildPhotoUploadField() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          children: [
            const Icon(Icons.photo_camera, color: _kDarkBg),
            const SizedBox(width: 8),
            const Text(
              'Upload Photo',
              style: TextStyle(
                fontSize: 15,
                fontWeight: FontWeight.w600,
                color: _kTextDark,
              ),
            ),
          ],
        ),
        const SizedBox(height: 12),
        InkWell(
          onTap: () {
            // Simulate photo upload
            ScaffoldMessenger.of(context).showSnackBar(
              const SnackBar(
                content: Text('Photo upload feature will be available soon'),
                backgroundColor: Color(0xFF3b82f6),
              ),
            );
          },
          child: Container(
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: _kLightBlue,
              borderRadius: BorderRadius.circular(12),
              border: Border.all(color: _kDarkBg.withOpacity(0.3), width: 2, style: BorderStyle.solid),
            ),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Icon(Icons.cloud_upload, color: _kDarkBg),
                const SizedBox(width: 12),
                Text(
                  'Attach vehicle problem photo',
                  style: TextStyle(
                    fontSize: 14,
                    fontWeight: FontWeight.w600,
                    color: _kDarkBg,
                  ),
                ),
              ],
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildDisclaimer() {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.blue[50],
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: Colors.blue[200]!),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Icon(Icons.info_outline, color: Colors.blue[700], size: 20),
          const SizedBox(width: 12),
          Expanded(
            child: Text(
              'After submission: The Vehicle Manager receives the request and reviews it.',
              style: TextStyle(
                fontSize: 13,
                fontWeight: FontWeight.w500,
                color: Colors.blue[900],
              ),
            ),
          ),
        ],
      ),
    );
  }

  void _submitRequest() async {
    if (_formKey.currentState!.validate()) {
      if (_selectedServiceCategory == null) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Please select a service category'),
            backgroundColor: Color(0xFFEF4444),
          ),
        );
        return;
      }

      // Show loading indicator
      showDialog(
        context: context,
        barrierDismissible: false,
        builder: (context) => const Center(
          child: CircularProgressIndicator(color: Colors.white),
        ),
      );

      try {
        // Prepare data for API
        final requestData = {
          'vehicle_plate_number': _vehiclePlateController.text,
          'vehicle_model': _vehicleModelController.text,
          'driver_id': widget.driver.id,
          'driver_name': _driverNameController.text,
          'service_category': _selectedServiceCategory,
          'problem_description': _problemDescriptionController.text,
          'request_date': _requestDate?.toIso8601String(),
          'priority': _selectedPriority,
          'current_mileage': int.tryParse(_currentMileageController.text) ?? 0,
          'additional_comments': _additionalCommentsController.text,
          'status': 'Pending',
        };

        // TODO: Uncomment when API is ready
        // final response = await ServiceRequestApi.submitServiceRequest(requestData);
        
        // Simulate API call for now
        await Future.delayed(const Duration(seconds: 1));
        
        // Close loading
        if (mounted) Navigator.pop(context);

        // Show success dialog
        if (mounted) {
          showDialog(
            context: context,
            barrierDismissible: false,
            builder: (context) => AlertDialog(
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
              title: Row(
                children: [
                  Container(
                    padding: const EdgeInsets.all(8),
                    decoration: BoxDecoration(
                      color: const Color(0xFF10B981).withOpacity(0.1),
                      shape: BoxShape.circle,
                    ),
                    child: const Icon(Icons.check_circle, color: Color(0xFF10B981), size: 32),
                  ),
                  const SizedBox(width: 12),
                  const Expanded(
                    child: Text(
                      'Request Submitted',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.w700),
                    ),
                  ),
                ],
              ),
              content: Column(
                mainAxisSize: MainAxisSize.min,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    'Your vehicle service request has been submitted successfully.',
                    style: TextStyle(fontSize: 14, height: 1.5),
                  ),
                  const SizedBox(height: 16),
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: Colors.blue[50],
                      borderRadius: BorderRadius.circular(8),
                      border: Border.all(color: Colors.blue[200]!),
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          children: [
                            Icon(Icons.info_outline, size: 16, color: Colors.blue[700]),
                            const SizedBox(width: 8),
                            Text(
                              'Request Details',
                              style: TextStyle(
                                fontWeight: FontWeight.w600,
                                color: Colors.blue[900],
                                fontSize: 13,
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 8),
                        _buildDetailText('Category', _selectedServiceCategory!),
                        _buildDetailText('Priority', _selectedPriority),
                        _buildDetailText('Status', 'Pending Review'),
                      ],
                    ),
                  ),
                  const SizedBox(height: 12),
                  const Text(
                    'The Vehicle Manager will review your request shortly.',
                    style: TextStyle(fontSize: 13, color: Colors.grey, fontStyle: FontStyle.italic),
                  ),
                ],
              ),
              actions: [
                TextButton(
                  onPressed: () {
                    Navigator.pop(context); // Close dialog
                    Navigator.pop(context); // Go back to previous screen
                  },
                  child: const Text(
                    'OK',
                    style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600),
                  ),
                ),
              ],
            ),
          );
        }
      } catch (e) {
        // Close loading
        if (mounted) Navigator.pop(context);
        
        // Show error dialog
        if (mounted) {
          showDialog(
            context: context,
            builder: (context) => AlertDialog(
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
              title: Row(
                children: [
                  Container(
                    padding: const EdgeInsets.all(8),
                    decoration: BoxDecoration(
                      color: const Color(0xFFEF4444).withOpacity(0.1),
                      shape: BoxShape.circle,
                    ),
                    child: const Icon(Icons.error_outline, color: Color(0xFFEF4444), size: 32),
                  ),
                  const SizedBox(width: 12),
                  const Expanded(
                    child: Text(
                      'Submission Failed',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.w700),
                    ),
                  ),
                ],
              ),
              content: Text(
                'Failed to submit request. Please check your connection and try again.\n\nError: ${e.toString()}',
                style: const TextStyle(fontSize: 14, height: 1.5),
              ),
              actions: [
                TextButton(
                  onPressed: () => Navigator.pop(context),
                  child: const Text(
                    'OK',
                    style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600),
                  ),
                ),
              ],
            ),
          );
        }
      }
    }
  }

  Widget _buildDetailText(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 4),
      child: Row(
        children: [
          Text(
            '$label: ',
            style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w500, color: Colors.grey),
          ),
          Text(
            value,
            style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: Colors.black87),
          ),
        ],
      ),
    );
  }
}
