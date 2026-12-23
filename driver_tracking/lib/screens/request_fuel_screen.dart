import 'package:flutter/material.dart';
import '../models/user_model.dart';
import '../services/api_service.dart';
import '../services/localization_service.dart';

// Color Constants - matching trip history
const Color _kDarkBg = Color(0xFF0F172A);
const Color _kLightBg = Color(0xFFF9FAFB);
const Color _kCard = Colors.white;
const Color _kTextDark = Color(0xFF111827);
const Color _kTextMid = Color(0xFF6B7280);
const Color _kGreen = Color(0xFF0F172A);
const Color _kGold = Color(0xFFFACC15);
const Color _kBlue = Color(0xFF3B82F6);
const Color _kDarkCard = Color(0xFF1F2937);
const Color _kOrange = Color(0xFFF97316);

class RequestFuelScreen extends StatefulWidget {
  final UserModel driver;
  const RequestFuelScreen({super.key, required this.driver});

  @override
  State<RequestFuelScreen> createState() => _RequestFuelScreenState();
}

class _RequestFuelScreenState extends State<RequestFuelScreen> with TickerProviderStateMixin {
  bool _isLoading = false;
  List<Map<String, dynamic>> _vehicles = [];
  
  int? _selectedVehicleId;
  String? _selectedVehicleName;
  String? _selectedVehicleCode;
  String? _selectedVehiclePlate;
  int? _selectedVehicleMileage;
  
  int _fuelLevel = 50;
  double _litersRequested = 0;
  double _pricePerLiter = 12.0;
  int _currentMileage = 0;
  
  final TextEditingController _mileageController = TextEditingController();
  final TextEditingController _litersController = TextEditingController();
  final TextEditingController _priceController = TextEditingController();
  final TextEditingController _reasonController = TextEditingController();

  late AnimationController _fadeController;
  late AnimationController _slideController;
  late Animation<double> _fadeAnimation;
  late Animation<Offset> _slideAnimation;

  @override
  void initState() {
    super.initState();
    _fadeController = AnimationController(duration: const Duration(milliseconds: 600), vsync: this);
    _slideController = AnimationController(duration: const Duration(milliseconds: 700), vsync: this);
    _fadeAnimation = Tween<double>(begin: 0, end: 1).animate(CurvedAnimation(parent: _fadeController, curve: Curves.easeOut));
    _slideAnimation = Tween<Offset>(begin: const Offset(0, 0.3), end: Offset.zero).animate(CurvedAnimation(parent: _slideController, curve: Curves.easeOut));
    _fadeController.forward();
    _slideController.forward();
    _loadVehicles();
  }
  
  @override
  void dispose() {
    _reasonController.dispose();
    _mileageController.dispose();
    _litersController.dispose();
    _priceController.dispose();
    _fadeController.dispose();
    _slideController.dispose();
    super.dispose();
  }

  void _loadVehicles() async {
    try {
      print('Loading vehicles for driver ${widget.driver.id}');
      final vehicles = await ApiService.getDriverVehicles(widget.driver.id);
      print('✓ Vehicles loaded: ${vehicles.length} vehicles');
      if (mounted) {
        setState(() {
          _vehicles = vehicles;
          if (vehicles.isNotEmpty) {
            _selectedVehicleId = vehicles[0]['id'];
            _selectedVehicleName = vehicles[0]['name'];
            _selectedVehicleCode = vehicles[0]['code'];
            _selectedVehiclePlate = vehicles[0]['plate_number'];
            _selectedVehicleMileage = vehicles[0]['mileage'] ?? 0;
            _currentMileage = vehicles[0]['mileage'] ?? 0;
            _mileageController.text = _currentMileage.toString();
            print('✓ Auto-selected: $_selectedVehicleName');
          }
        });
      }
    } catch (e) {
      print('✗ Error loading vehicles: $e');
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _submitFuelRequest() async {
    if (_selectedVehicleId == null || _litersRequested <= 0) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please fill all required fields')));
      return;
    }

    setState(() => _isLoading = true);

    try {
      final selectedCar = _vehicles.firstWhere((v) => v['id'] == _selectedVehicleId);
      final editableMileage = int.tryParse(_mileageController.text) ?? _currentMileage;
      
      await ApiService.submitFuelRequest(
        driverId: widget.driver.id,
        driverName: widget.driver.name,
        carId: _selectedVehicleId!,
        carName: selectedCar['name'] ?? 'Vehicle',
        carCode: selectedCar['code'] ?? 'N/A',
        currentFuelLevel: _fuelLevel,
        currentMileage: editableMileage,
        liters: _litersRequested,
        pricePerLiter: _pricePerLiter,
        totalPrice: _litersRequested * _pricePerLiter,
        reason: _reasonController.text.trim(),
      );

      if (!mounted) return;
      setState(() => _isLoading = false);

      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('✓ Fuel request submitted!'), backgroundColor: _kGreen, duration: Duration(seconds: 3)),
      );

      Future.delayed(const Duration(seconds: 2), () {
        if (mounted) Navigator.pop(context);
      });
    } catch (e) {
      if (!mounted) return;
      setState(() => _isLoading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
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
          child: Text('request_fuel'.tr(context), style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w900, fontSize: 22, letterSpacing: -0.5)),
        ),
      ),
      body: FadeTransition(
        opacity: _fadeAnimation,
        child: SlideTransition(
          position: _slideAnimation,
          child: SafeArea(
            child: SingleChildScrollView(
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Vehicle Card
                  _buildVehicleCard(),
                  const SizedBox(height: 28),

                  // Fuel Level Section
                  _buildFuelLevelSection(),
                  const SizedBox(height: 28),

                  // Mileage
                  _buildSectionLabel('Current Mileage', 'km'),
                  const SizedBox(height: 10),
                  _buildInputField(_mileageController, 'Enter mileage', TextInputType.number, Icons.speed),
                  const SizedBox(height: 24),

                  // Liters
                  _buildSectionLabel('Liters Requested', 'L'),
                  const SizedBox(height: 10),
                  _buildInputField(_litersController, 'How many liters?', TextInputType.number, Icons.local_gas_station,
                    onChanged: (v) => setState(() => _litersRequested = double.tryParse(v) ?? 0)),
                  const SizedBox(height: 24),

                  // Price
                  _buildSectionLabel('Price Per Liter', '\$'),
                  const SizedBox(height: 10),
                  _buildInputField(_priceController, '12.0', TextInputType.number, Icons.attach_money,
                    onChanged: (v) => setState(() => _pricePerLiter = double.tryParse(v) ?? 12.0)),
                  const SizedBox(height: 24),

                  // Reason
                  _buildSectionLabel('Reason', 'optional'),
                  const SizedBox(height: 10),
                  _buildReasonField(),
                  const SizedBox(height: 24),

                  // Total
                  _buildTotalCard(),
                  const SizedBox(height: 32),

                  // Submit Button
                  _buildSubmitButton(),
                  const SizedBox(height: 20),
                ],
              ),
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildVehicleCard() {
    return _selectedVehicleId == null
        ? SizedBox(height: 120, child: Center(child: CircularProgressIndicator(color: _kBlue)))
        : Container(
            padding: const EdgeInsets.all(18),
            decoration: BoxDecoration(
              gradient: LinearGradient(
                colors: [_kBlue.withOpacity(0.12), _kBlue.withOpacity(0.06)],
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
              ),
              borderRadius: BorderRadius.circular(20),
              border: Border.all(color: _kBlue.withOpacity(0.25), width: 1.5),
              boxShadow: [BoxShadow(color: _kBlue.withOpacity(0.12), blurRadius: 24, offset: const Offset(0, 8))],
            ),
            child: Row(
              children: [
                Container(
                  width: 70,
                  height: 70,
                  decoration: BoxDecoration(
                    gradient: LinearGradient(colors: [_kBlue, _kBlue.withOpacity(0.7)]),
                    borderRadius: BorderRadius.circular(16),
                    boxShadow: [BoxShadow(color: _kBlue.withOpacity(0.3), blurRadius: 12, offset: const Offset(0, 4))],
                  ),
                  child: const Icon(Icons.local_shipping, color: Colors.white, size: 40),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(_selectedVehicleName ?? 'Vehicle', style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: _kTextDark), maxLines: 1, overflow: TextOverflow.ellipsis),
                      const SizedBox(height: 8),
                      Row(
                        children: [
                          _buildBadge(_selectedVehicleCode ?? 'N/A', Colors.grey[200]!),
                          const SizedBox(width: 8),
                          Expanded(child: _buildBadge(_selectedVehiclePlate ?? "N/A", _kBlue.withOpacity(0.1))),
                        ],
                      ),
                    ],
                  ),
                ),
              ],
            ),
          );
  }

  Widget _buildBadge(String text, Color bgColor) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
      decoration: BoxDecoration(
        color: bgColor,
        borderRadius: BorderRadius.circular(8),
        border: Border.all(color: Colors.grey[300]!, width: 0.8),
      ),
      child: Text(text, style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w700, color: _kTextDark), maxLines: 1, overflow: TextOverflow.ellipsis),
    );
  }

  Widget _buildFuelLevelSection() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _buildSectionLabel('Current Fuel Level', '%'),
        const SizedBox(height: 14),
        Container(
          padding: const EdgeInsets.all(20),
          decoration: BoxDecoration(
            color: _kCard,
            borderRadius: BorderRadius.circular(18),
            border: Border.all(color: Colors.grey[200]!, width: 1),
            boxShadow: [BoxShadow(color: Colors.black.withOpacity(0.04), blurRadius: 12, offset: const Offset(0, 4))],
          ),
          child: Column(
            children: [
              SliderTheme(
                data: SliderThemeData(
                  trackHeight: 8,
                  thumbShape: const RoundSliderThumbShape(elevation: 4, enabledThumbRadius: 14, pressedElevation: 8),
                  overlayShape: const RoundSliderOverlayShape(overlayRadius: 20),
                ),
                child: Slider(
                  value: _fuelLevel.toDouble(),
                  min: 0,
                  max: 100,
                  divisions: 100,
                  activeColor: _kGreen,
                  inactiveColor: Colors.grey[300],
                  onChanged: (value) => setState(() => _fuelLevel = value.toInt()),
                ),
              ),
              const SizedBox(height: 16),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
                decoration: BoxDecoration(
                  gradient: LinearGradient(colors: [_kGreen.withOpacity(0.15), _kGreen.withOpacity(0.08)]),
                  borderRadius: BorderRadius.circular(12),
                  border: Border.all(color: _kGreen.withOpacity(0.3), width: 1.5),
                ),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    const Icon(Icons.local_gas_station, color: _kGreen, size: 24),
                    const SizedBox(width: 10),
                    Text('$_fuelLevel%', style: const TextStyle(fontSize: 24, fontWeight: FontWeight.w900, color: _kGreen)),
                    const SizedBox(width: 10),
                    Text(_getFuelStatus(_fuelLevel), style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: _kTextMid)),
                  ],
                ),
              ),
            ],
          ),
        ),
      ],
    );
  }

  String _getFuelStatus(int level) {
    if (level <= 25) return '🔴 Low';
    if (level <= 50) return '🟡 Medium';
    if (level <= 75) return '🟢 Good';
    return '✅ Full';
  }

  Widget _buildSectionLabel(String title, String unit) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(title, style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w800, color: _kTextDark, letterSpacing: 0.3)),
        Container(
          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
          decoration: BoxDecoration(color: _kBlue.withOpacity(0.1), borderRadius: BorderRadius.circular(6)),
          child: Text(unit, style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w700, color: _kBlue)),
        ),
      ],
    );
  }

  Widget _buildInputField(TextEditingController controller, String hint, TextInputType type, IconData icon, {Function(String)? onChanged}) {
    return Container(
      decoration: BoxDecoration(
        color: _kCard,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: Colors.grey[200]!, width: 1),
        boxShadow: [BoxShadow(color: Colors.black.withOpacity(0.04), blurRadius: 12, offset: const Offset(0, 4))],
      ),
      child: TextField(
        controller: controller,
        keyboardType: type,
        onChanged: onChanged,
        style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w700, color: _kTextDark),
        decoration: InputDecoration(
          contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
          prefixIcon: Icon(icon, color: _kBlue, size: 22),
          border: InputBorder.none,
          hintText: hint,
          hintStyle: TextStyle(color: _kTextMid.withOpacity(0.5), fontWeight: FontWeight.w500, fontSize: 14),
        ),
      ),
    );
  }

  Widget _buildReasonField() {
    return Container(
      decoration: BoxDecoration(
        color: _kCard,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: Colors.grey[200]!, width: 1),
        boxShadow: [BoxShadow(color: Colors.black.withOpacity(0.04), blurRadius: 12, offset: const Offset(0, 4))],
      ),
      child: TextField(
        controller: _reasonController,
        maxLines: 3,
        style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w600, color: _kTextDark),
        decoration: InputDecoration(
          contentPadding: const EdgeInsets.all(16),
          prefixIcon: Padding(
            padding: const EdgeInsets.only(bottom: 50),
            child: Icon(Icons.note_outlined, color: _kBlue, size: 22),
          ),
          border: InputBorder.none,
          hintText: 'Enter reason for fuel request...',
          hintStyle: TextStyle(color: _kTextMid.withOpacity(0.5), fontWeight: FontWeight.w500),
        ),
      ),
    );
  }

  Widget _buildTotalCard() {
    final totalAmount = _litersRequested * _pricePerLiter;
    final color = totalAmount > 500 ? _kOrange : _kGreen;

    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        gradient: LinearGradient(colors: [color.withOpacity(0.12), color.withOpacity(0.06)], begin: Alignment.topLeft, end: Alignment.bottomRight),
        borderRadius: BorderRadius.circular(18),
        border: Border.all(color: color.withOpacity(0.3), width: 1.5),
        boxShadow: [BoxShadow(color: color.withOpacity(0.1), blurRadius: 16, offset: const Offset(0, 4))],
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text('Total Amount', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w700, color: _kTextMid, letterSpacing: 0.5)),
              const SizedBox(height: 6),
              Text('$_litersRequested L × \$${_pricePerLiter.toStringAsFixed(2)}', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: _kTextMid.withOpacity(0.7))),
            ],
          ),
          Text('\$${totalAmount.toStringAsFixed(2)}', style: TextStyle(fontSize: 28, fontWeight: FontWeight.w900, color: color)),
        ],
      ),
    );
  }

  Widget _buildSubmitButton() {
    return SizedBox(
      width: double.infinity,
      height: 56,
      child: Container(
        decoration: BoxDecoration(
          borderRadius: BorderRadius.circular(16),
          boxShadow: [BoxShadow(color: _kGreen.withOpacity(0.35), blurRadius: 20, offset: const Offset(0, 8), spreadRadius: 2)],
        ),
        child: ElevatedButton.icon(
          onPressed: _isLoading ? null : _submitFuelRequest,
          icon: _isLoading
              ? SizedBox(width: 20, height: 20, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2.5))
              : const Icon(Icons.local_gas_station, size: 24),
          label: Text(_isLoading ? 'Submitting...' : 'SUBMIT REQUEST', style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w900, letterSpacing: 0.8)),
          style: ElevatedButton.styleFrom(
            backgroundColor: _kGreen,
            foregroundColor: Colors.white,
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
            elevation: 0,
            disabledBackgroundColor: Colors.grey[400],
          ),
        ),
      ),
    );
  }
}
