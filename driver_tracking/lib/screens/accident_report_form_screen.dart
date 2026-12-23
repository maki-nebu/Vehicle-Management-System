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

class AccidentReportFormScreen extends StatefulWidget {
  final UserModel driver;
  const AccidentReportFormScreen({super.key, required this.driver});

  @override
  State<AccidentReportFormScreen> createState() => _AccidentReportFormScreenState();
}

class _AccidentReportFormScreenState extends State<AccidentReportFormScreen> {
  final _formKey = GlobalKey<FormState>();
  
  // Form Controllers
  final TextEditingController _vehiclePlateController = TextEditingController();
  final TextEditingController _vehicleModelController = TextEditingController();
  final TextEditingController _driverNameController = TextEditingController();
  final TextEditingController _tripReferenceController = TextEditingController();
  final TextEditingController _accidentTimeController = TextEditingController();
  final TextEditingController _accidentLocationController = TextEditingController();
  final TextEditingController _accidentDescriptionController = TextEditingController();
  
  DateTime? _accidentDate;
  String? _selectedAccidentType;
  String? _selectedVehicleDamage;
  String _vehicleSafeToDrive = 'Not sure';
  String _otherVehiclesInvolved = 'No';

  final List<String> _accidentTypes = [
    'Collision with another vehicle',
    'Collision with fixed object',
    'Rollover',
    'Hit pedestrian',
    'Hit animal',
    'Single vehicle accident',
    'Other',
  ];

  final List<String> _damagelevels = [
    'No visible damage',
    'Minor damage (scratches, dents)',
    'Moderate damage (broken lights, mirrors)',
    'Major damage (structural damage)',
    'Severe damage (vehicle inoperable)',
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
    _tripReferenceController.dispose();
    _accidentTimeController.dispose();
    _accidentLocationController.dispose();
    _accidentDescriptionController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: _kLightBg,
      appBar: AppBar(
        backgroundColor: const Color(0xFFEF4444),
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_rounded, color: Colors.white),
          onPressed: () => Navigator.pop(context),
        ),
        title: const Text(
          'Vehicle Accident Report',
          style: TextStyle(
            color: Colors.white,
            fontSize: 18,
            fontWeight: FontWeight.w600,
          ),
        ),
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
                
                // A. Vehicle and Driver Information
                _buildSectionCard(
                  'A. Vehicle and Driver Information',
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
                    const SizedBox(height: 16),
                    _buildTextField(
                      controller: _tripReferenceController,
                      label: 'Trip Reference Number',
                      icon: Icons.route,
                      enabled: false,
                    ),
                  ],
                ),
                const SizedBox(height: 20),

                // B. Accident Information
                _buildSectionCard(
                  'B. Accident Information',
                  Icons.warning,
                  [
                    _buildDateField(),
                    const SizedBox(height: 16),
                    _buildTimeField(),
                    const SizedBox(height: 16),
                    _buildTextField(
                      controller: _accidentLocationController,
                      label: 'Accident Location *',
                      icon: Icons.location_on,
                      hint: 'Enter exact location or nearest landmark',
                      validator: (value) {
                        if (value == null || value.isEmpty) {
                          return 'Please enter accident location';
                        }
                        return null;
                      },
                    ),
                    const SizedBox(height: 16),
                    _buildDropdownField(
                      label: 'Accident Type *',
                      value: _selectedAccidentType,
                      items: _accidentTypes,
                      icon: Icons.car_crash,
                      onChanged: (value) {
                        setState(() {
                          _selectedAccidentType = value;
                        });
                      },
                    ),
                    const SizedBox(height: 16),
                    _buildTextField(
                      controller: _accidentDescriptionController,
                      label: 'Accident Description *',
                      icon: Icons.description,
                      maxLines: 4,
                      hint: 'Describe what happened in detail...',
                      validator: (value) {
                        if (value == null || value.isEmpty) {
                          return 'Please describe the accident';
                        }
                        return null;
                      },
                    ),
                  ],
                ),
                const SizedBox(height: 20),

                // C. Damage and Safety Information
                _buildSectionCard(
                  'C. Damage and Safety Information',
                  Icons.build,
                  [
                    _buildDropdownField(
                      label: 'Vehicle Damage *',
                      value: _selectedVehicleDamage,
                      items: _damagelevels,
                      icon: Icons.broken_image,
                      onChanged: (value) {
                        setState(() {
                          _selectedVehicleDamage = value;
                        });
                      },
                    ),
                    const SizedBox(height: 20),
                    _buildVehicleSafetyField(),
                    const SizedBox(height: 20),
                    _buildOtherVehiclesField(),
                  ],
                ),
                const SizedBox(height: 20),

                // D. Supporting Documents
                _buildSectionCard(
                  'D. Supporting Documents',
                  Icons.attach_file,
                  [
                    _buildPhotoUploadField(
                      'Upload Accident Photos',
                      'Upload available accident photographs',
                      Icons.photo_camera,
                    ),
                    const SizedBox(height: 16),
                    _buildPhotoUploadField(
                      'Additional Documents',
                      'Upload police report or other documents, if available',
                      Icons.file_upload,
                    ),
                  ],
                ),
                const SizedBox(height: 30),

                // Submit Button
                SizedBox(
                  width: double.infinity,
                  height: 56,
                  child: ElevatedButton(
                    onPressed: _submitReport,
                    style: ElevatedButton.styleFrom(
                      backgroundColor: const Color(0xFFEF4444),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                      ),
                      elevation: 4,
                    ),
                    child: const Text(
                      'Submit Accident Report',
                      style: TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w700,
                        color: Colors.white,
                      ),
                    ),
                  ),
                ),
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
        gradient: const LinearGradient(
          colors: [Color(0xFFEF4444), Color(0xFFDC2626)],
        ),
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: const Color(0xFFEF4444).withOpacity(0.3),
            blurRadius: 12,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Column(
        children: [
          const Icon(
            Icons.business,
            color: Colors.white,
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
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.05),
            blurRadius: 10,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Container(
                padding: const EdgeInsets.all(8),
                decoration: BoxDecoration(
                  color: const Color(0xFFEF4444).withOpacity(0.1),
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Icon(icon, color: const Color(0xFFEF4444), size: 24),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Text(
                  title,
                  style: const TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.w700,
                    color: _kTextDark,
                  ),
                ),
              ),
            ],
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
    return TextFormField(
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
        labelText: label,
        hintText: hint,
        prefixIcon: Icon(icon, color: enabled ? const Color(0xFFEF4444) : _kTextMid),
        filled: true,
        fillColor: enabled ? Colors.white : Colors.grey[100],
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: BorderSide(color: Colors.grey[300]!),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: BorderSide(color: Colors.grey[300]!),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: const BorderSide(color: Color(0xFFEF4444), width: 2),
        ),
        disabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: BorderSide(color: Colors.grey[200]!),
        ),
      ),
    );
  }

  Widget _buildDropdownField({
    required String label,
    required String? value,
    required List<String> items,
    required IconData icon,
    required void Function(String?) onChanged,
  }) {
    return DropdownButtonFormField<String>(
      value: value,
      decoration: InputDecoration(
        labelText: label,
        prefixIcon: Icon(icon, color: const Color(0xFFEF4444)),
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
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: const BorderSide(color: Color(0xFFEF4444), width: 2),
        ),
      ),
      validator: (value) {
        if (value == null || value.isEmpty) {
          return 'Please select an option';
        }
        return null;
      },
      items: items.map((String item) {
        return DropdownMenuItem<String>(
          value: item,
          child: Text(item, style: const TextStyle(fontSize: 14)),
        );
      }).toList(),
      onChanged: onChanged,
    );
  }

  Widget _buildDateField() {
    return InkWell(
      onTap: () async {
        final DateTime? picked = await showDatePicker(
          context: context,
          initialDate: _accidentDate ?? DateTime.now(),
          firstDate: DateTime.now().subtract(const Duration(days: 30)),
          lastDate: DateTime.now(),
        );
        if (picked != null) {
          setState(() {
            _accidentDate = picked;
          });
        }
      },
      child: InputDecorator(
        decoration: InputDecoration(
          labelText: 'Accident Date *',
          prefixIcon: const Icon(Icons.calendar_today, color: Color(0xFFEF4444)),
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
          _accidentDate != null
              ? '${_accidentDate!.day}/${_accidentDate!.month}/${_accidentDate!.year}'
              : 'Select date...',
          style: TextStyle(
            fontSize: 15,
            fontWeight: FontWeight.w500,
            color: _accidentDate != null ? _kTextDark : _kTextMid,
          ),
        ),
      ),
    );
  }

  Widget _buildTimeField() {
    return InkWell(
      onTap: () async {
        final TimeOfDay? picked = await showTimePicker(
          context: context,
          initialTime: TimeOfDay.now(),
        );
        if (picked != null) {
          setState(() {
            _accidentTimeController.text = picked.format(context);
          });
        }
      },
      child: AbsorbPointer(
        child: _buildTextField(
          controller: _accidentTimeController,
          label: 'Accident Time *',
          icon: Icons.access_time,
          hint: 'Select time...',
          validator: (value) {
            if (value == null || value.isEmpty) {
              return 'Please select accident time';
            }
            return null;
          },
        ),
      ),
    );
  }

  Widget _buildVehicleSafetyField() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          children: [
            const Icon(Icons.verified_user, color: Color(0xFFEF4444)),
            const SizedBox(width: 8),
            const Expanded(
              child: Text(
                'Is the vehicle safe to drive? *',
                style: TextStyle(
                  fontSize: 15,
                  fontWeight: FontWeight.w600,
                  color: _kTextDark,
                ),
              ),
            ),
          ],
        ),
        const SizedBox(height: 12),
        _buildSafetyRadioOption('Yes – subject to required checks', 'Yes', const Color(0xFF10B981)),
        _buildSafetyRadioOption('No', 'No', const Color(0xFFEF4444)),
        _buildSafetyRadioOption('Not sure – requires inspection', 'Not sure', const Color(0xFFF59E0B)),
      ],
    );
  }

  Widget _buildSafetyRadioOption(String title, String value, Color color) {
    return Container(
      margin: const EdgeInsets.only(bottom: 8),
      decoration: BoxDecoration(
        color: _vehicleSafeToDrive == value ? color.withOpacity(0.1) : Colors.grey[50],
        borderRadius: BorderRadius.circular(12),
        border: Border.all(
          color: _vehicleSafeToDrive == value ? color : Colors.grey[300]!,
          width: _vehicleSafeToDrive == value ? 2 : 1,
        ),
      ),
      child: RadioListTile<String>(
        title: Text(
          title,
          style: TextStyle(
            fontSize: 14,
            fontWeight: _vehicleSafeToDrive == value ? FontWeight.w600 : FontWeight.w500,
            color: _vehicleSafeToDrive == value ? color : _kTextDark,
          ),
        ),
        value: value,
        groupValue: _vehicleSafeToDrive,
        activeColor: color,
        onChanged: (String? newValue) {
          setState(() {
            _vehicleSafeToDrive = newValue!;
          });
        },
      ),
    );
  }

  Widget _buildOtherVehiclesField() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          children: [
            const Icon(Icons.directions_car, color: Color(0xFFEF4444)),
            const SizedBox(width: 8),
            const Expanded(
              child: Text(
                'Were other vehicles or property involved? *',
                style: TextStyle(
                  fontSize: 15,
                  fontWeight: FontWeight.w600,
                  color: _kTextDark,
                ),
              ),
            ),
          ],
        ),
        const SizedBox(height: 12),
        Row(
          children: [
            Expanded(
              child: _buildYesNoOption('Yes', 'Yes'),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: _buildYesNoOption('No', 'No'),
            ),
          ],
        ),
      ],
    );
  }

  Widget _buildYesNoOption(String title, String value) {
    final isSelected = _otherVehiclesInvolved == value;
    final color = value == 'Yes' ? const Color(0xFFEF4444) : const Color(0xFF10B981);
    
    return GestureDetector(
      onTap: () {
        setState(() {
          _otherVehiclesInvolved = value;
        });
      },
      child: Container(
        padding: const EdgeInsets.symmetric(vertical: 16),
        decoration: BoxDecoration(
          color: isSelected ? color.withOpacity(0.1) : Colors.grey[50],
          borderRadius: BorderRadius.circular(12),
          border: Border.all(
            color: isSelected ? color : Colors.grey[300]!,
            width: isSelected ? 2 : 1,
          ),
        ),
        child: Center(
          child: Text(
            title,
            style: TextStyle(
              fontSize: 15,
              fontWeight: isSelected ? FontWeight.w700 : FontWeight.w500,
              color: isSelected ? color : _kTextDark,
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildPhotoUploadField(String title, String description, IconData icon) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          children: [
            Icon(icon, color: const Color(0xFFEF4444)),
            const SizedBox(width: 8),
            Text(
              title,
              style: const TextStyle(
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
            ScaffoldMessenger.of(context).showSnackBar(
              const SnackBar(
                content: Text('File upload feature will be available soon'),
                backgroundColor: Color(0xFF3b82f6),
              ),
            );
          },
          child: Container(
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: const Color(0xFFEF4444).withOpacity(0.1),
              borderRadius: BorderRadius.circular(12),
              border: Border.all(
                color: const Color(0xFFEF4444).withOpacity(0.3),
                width: 2,
                style: BorderStyle.solid,
              ),
            ),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                const Icon(Icons.cloud_upload, color: Color(0xFFEF4444)),
                const SizedBox(width: 12),
                Expanded(
                  child: Text(
                    description,
                    style: const TextStyle(
                      fontSize: 14,
                      fontWeight: FontWeight.w600,
                      color: Color(0xFFEF4444),
                    ),
                  ),
                ),
              ],
            ),
          ),
        ),
      ],
    );
  }

  void _submitReport() async {
    if (_formKey.currentState!.validate()) {
      if (_selectedAccidentType == null) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Please select accident type'),
            backgroundColor: Color(0xFFEF4444),
          ),
        );
        return;
      }
      
      if (_selectedVehicleDamage == null) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Please select vehicle damage level'),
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
        final reportData = {
          'vehicle_plate_number': _vehiclePlateController.text,
          'vehicle_model': _vehicleModelController.text,
          'driver_id': widget.driver.id,
          'driver_name': _driverNameController.text,
          'trip_reference_number': _tripReferenceController.text,
          'accident_date': _accidentDate?.toIso8601String(),
          'accident_time': _accidentTimeController.text,
          'accident_location': _accidentLocationController.text,
          'accident_type': _selectedAccidentType,
          'accident_description': _accidentDescriptionController.text,
          'vehicle_damage_level': _selectedVehicleDamage,
          'vehicle_safe_to_drive': _vehicleSafeToDrive,
          'other_vehicles_involved': _otherVehiclesInvolved,
          'investigation_status': 'Reported',
        };

        // TODO: Uncomment when API is ready
        // final response = await ServiceRequestApi.submitAccidentReport(reportData);
        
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
                      color: const Color(0xFFEF4444).withOpacity(0.1),
                      shape: BoxShape.circle,
                    ),
                    child: const Icon(Icons.warning, color: Color(0xFFEF4444), size: 32),
                  ),
                  const SizedBox(width: 12),
                  const Expanded(
                    child: Text(
                      'Report Submitted',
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
                    'Your accident report has been submitted successfully.',
                    style: TextStyle(fontSize: 14, height: 1.5, fontWeight: FontWeight.w600),
                  ),
                  const SizedBox(height: 16),
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: Colors.orange[50],
                      borderRadius: BorderRadius.circular(8),
                      border: Border.all(color: Colors.orange[200]!),
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          children: [
                            Icon(Icons.info_outline, size: 16, color: Colors.orange[700]),
                            const SizedBox(width: 8),
                            Text(
                              'Report Details',
                              style: TextStyle(
                                fontWeight: FontWeight.w600,
                                color: Colors.orange[900],
                                fontSize: 13,
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 8),
                        _buildDetailText('Accident Type', _selectedAccidentType!),
                        _buildDetailText('Damage Level', _selectedVehicleDamage!),
                        _buildDetailText('Safe to Drive', _vehicleSafeToDrive),
                        _buildDetailText('Status', 'Reported'),
                      ],
                    ),
                  ),
                  const SizedBox(height: 16),
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: Colors.red[50],
                      borderRadius: BorderRadius.circular(8),
                      border: Border.all(color: Colors.red[200]!),
                    ),
                    child: Row(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Icon(Icons.warning_amber_rounded, color: Colors.red[700], size: 20),
                        const SizedBox(width: 8),
                        Expanded(
                          child: Text(
                            'The Vehicle Manager will investigate this accident. Please ensure the vehicle is not used until cleared by management.',
                            style: TextStyle(
                              fontSize: 13,
                              color: Colors.red[900],
                              height: 1.4,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
              actions: [
                TextButton(
                  onPressed: () {
                    Navigator.pop(context); // Close dialog
                    Navigator.pop(context); // Go back to list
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
                'Failed to submit accident report. Please check your connection and try again.\n\nError: ${e.toString()}',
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
          Expanded(
            child: Text(
              value,
              style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: Colors.black87),
            ),
          ),
        ],
      ),
    );
  }
}
