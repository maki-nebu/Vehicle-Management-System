import 'package:flutter/material.dart';
import '../services/localization_service.dart';
import '../models/user_model.dart';
import '../services/api_service.dart';
import 'change_password_screen.dart';
import 'reset_password_screen.dart';

const Color _kDarkBg = Color(0xFF0F172A);
const Color _kLightBg = Color(0xFFF9FAFB);
const Color _kCard = Colors.white;
const Color _kTextDark = Color(0xFF111827);
const Color _kTextMid = Color(0xFF6B7280);
const Color _kBlue = Color(0xFF3B82F6);
const Color _kGold = Color(0xFFFACC15);

class ProfileScreen extends StatefulWidget {
  final UserModel driver;
  const ProfileScreen({super.key, required this.driver});

  @override
  State<ProfileScreen> createState() => _ProfileScreenState();
}

class _ProfileScreenState extends State<ProfileScreen> with TickerProviderStateMixin {
  int _selectedSection = 0; // 0: Personal, 1: License, 2: Password
  late AnimationController _fadeController;
  late Animation<double> _fadeAnimation;

  @override
  void initState() {
    super.initState();
    _fadeController = AnimationController(duration: const Duration(milliseconds: 400), vsync: this);
    _fadeAnimation = Tween<double>(begin: 0, end: 1).animate(CurvedAnimation(parent: _fadeController, curve: Curves.easeOut));
    _fadeController.forward();
  }

  @override
  void dispose() {
    _fadeController.dispose();
    super.dispose();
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
          child: Text('my_profile'.tr(context), style: TextStyle(color: Colors.white, fontWeight: FontWeight.w900, fontSize: 22, letterSpacing: -0.5)),
        ),
      ),
      body: SafeArea(
        child: Column(
          children: [
            // Profile Header Card
            _buildProfileHeader(),
            const SizedBox(height: 20),

            // Tab Buttons
            _buildTabs(),
            const SizedBox(height: 20),

            // Content Area
            Expanded(
              child: FadeTransition(
                opacity: _fadeAnimation,
                child: SingleChildScrollView(
                  padding: const EdgeInsets.symmetric(horizontal: 16),
                  child: _buildContent(),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildProfileHeader() {
    return Container(
      margin: const EdgeInsets.all(16),
      padding: const EdgeInsets.all(20),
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
          // Profile Photo
          Container(
            width: 80,
            height: 80,
            decoration: BoxDecoration(
              gradient: LinearGradient(colors: [_kBlue, _kBlue.withOpacity(0.7)]),
              borderRadius: BorderRadius.circular(16),
              boxShadow: [BoxShadow(color: _kBlue.withOpacity(0.3), blurRadius: 12, offset: const Offset(0, 4))],
            ),
            child: ClipRRect(
              borderRadius: BorderRadius.circular(16),
              child: widget.driver.profilePhotoUrl != null
                  ? Image.network(widget.driver.profilePhotoUrl!, fit: BoxFit.cover, errorBuilder: (_, __, ___) => _buildInitials())
                  : _buildInitials(),
            ),
          ),
          const SizedBox(width: 16),
          // Profile Info
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  widget.driver.name,
                  style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: _kTextDark),
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                ),
                const SizedBox(height: 4),
                Row(
                  children: [
                    Icon(Icons.email, size: 14, color: _kTextMid),
                    const SizedBox(width: 4),
                    Expanded(
                      child: Text(
                        widget.driver.email,
                        style: TextStyle(fontSize: 12, color: _kTextMid),
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 4),
                Row(
                  children: [
                    Icon(Icons.phone, size: 14, color: _kTextMid),
                    const SizedBox(width: 4),
                    Text(
                      widget.driver.phone ?? 'N/A',
                      style: TextStyle(fontSize: 12, color: _kTextMid),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildInitials() {
    return Center(
      child: Text(
        widget.driver.name[0].toUpperCase(),
        style: const TextStyle(fontSize: 32, fontWeight: FontWeight.w900, color: Colors.white),
      ),
    );
  }

  Widget _buildTabs() {
    return Container(
      margin: const EdgeInsets.symmetric(horizontal: 16),
      decoration: BoxDecoration(
        color: _kCard,
        borderRadius: BorderRadius.circular(14),
        boxShadow: [BoxShadow(color: Colors.black.withOpacity(0.04), blurRadius: 12, offset: const Offset(0, 4))],
      ),
      padding: const EdgeInsets.all(4),
      child: Row(
        children: [
          _buildTabButton('Personal', 0),
          _buildTabButton('License', 1),
          _buildTabButton('Security', 2),
        ],
      ),
    );
  }

  Widget _buildTabButton(String label, int index) {
    final isActive = _selectedSection == index;
    return Expanded(
      child: GestureDetector(
        onTap: () {
          setState(() {
            _selectedSection = index;
            _fadeController.forward(from: 0);
          });
        },
        child: AnimatedContainer(
          duration: const Duration(milliseconds: 300),
          padding: const EdgeInsets.symmetric(vertical: 12),
          decoration: BoxDecoration(
            color: isActive ? _kBlue : Colors.transparent,
            borderRadius: BorderRadius.circular(10),
          ),
          child: Center(
            child: Text(
              label,
              style: TextStyle(
                fontSize: 13,
                fontWeight: isActive ? FontWeight.w700 : FontWeight.w600,
                color: isActive ? Colors.white : _kTextMid,
              ),
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildContent() {
    if (_selectedSection == 0) {
      return _buildPersonalInfo();
    } else if (_selectedSection == 1) {
      return _buildLicenseInfo();
    } else {
      return _buildSecurityInfo();
    }
  }

  Widget _buildPersonalInfo() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _buildInfoCard(
          title: 'Personal Information',
          icon: Icons.person,
          items: [
            ('Name', widget.driver.name),
            ('Email', widget.driver.email),
            ('Phone', widget.driver.phone?.isNotEmpty == true ? widget.driver.phone! : 'Not set'),
            ('Gender', widget.driver.gender?.isNotEmpty == true ? widget.driver.gender! : 'Not set'),
            ('Company', widget.driver.companyName?.isNotEmpty == true ? widget.driver.companyName! : 'Not set'),
          ],
        ),
        const SizedBox(height: 20),
      ],
    );
  }

  Widget _buildLicenseInfo() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _buildInfoCard(
          title: 'License Information',
          icon: Icons.card_membership,
          items: [
            ('License Number', widget.driver.licenseNumber ?? 'N/A'),
            ('License Category', widget.driver.licenseCategory ?? 'N/A'),
            ('License Stage', widget.driver.licenseStage?.toString() ?? 'N/A'),
          ],
        ),
        const SizedBox(height: 20),
      ],
    );
  }

  Widget _buildSecurityInfo() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        // Password Section
        Container(
          padding: const EdgeInsets.all(20),
          decoration: BoxDecoration(
            color: _kCard,
            borderRadius: BorderRadius.circular(16),
            border: Border.all(color: Colors.grey[200]!, width: 1),
            boxShadow: [BoxShadow(color: Colors.black.withOpacity(0.04), blurRadius: 12, offset: const Offset(0, 4))],
          ),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Container(
                    width: 48,
                    height: 48,
                    decoration: BoxDecoration(
                      color: _kBlue.withOpacity(0.1),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: const Icon(Icons.lock, color: _kBlue, size: 24),
                  ),
                  const SizedBox(width: 12),
                  Text(
                    'Change Password',
                    style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w700, color: _kTextDark),
                  ),
                ],
              ),
              const SizedBox(height: 14),
              Text(
                'Update your password to keep your account secure.',
                style: TextStyle(fontSize: 13, color: _kTextMid, height: 1.5),
              ),
              const SizedBox(height: 16),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: () {
                    Navigator.push(context, MaterialPageRoute(builder: (_) => ChangePasswordScreen(driver: widget.driver)));
                  },
                  style: ElevatedButton.styleFrom(
                    backgroundColor: _kBlue,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(vertical: 12),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                  ),
                  child: const Text('Change Password', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 14)),
                ),
              ),
            ],
          ),
        ),
        const SizedBox(height: 20),

        // Forgot Password Section
        Container(
          padding: const EdgeInsets.all(20),
          decoration: BoxDecoration(
            gradient: LinearGradient(colors: [_kGold.withOpacity(0.12), _kGold.withOpacity(0.06)]),
            borderRadius: BorderRadius.circular(16),
            border: Border.all(color: _kGold.withOpacity(0.3), width: 1.5),
          ),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Container(
                    width: 48,
                    height: 48,
                    decoration: BoxDecoration(
                      color: _kGold.withOpacity(0.1),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: const Icon(Icons.mail, color: _kGold, size: 24),
                  ),
                  const SizedBox(width: 12),
                  Text(
                    'Forgot Password?',
                    style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w700, color: _kTextDark),
                  ),
                ],
              ),
              const SizedBox(height: 14),
              Text(
                'Receive a password reset link via email.',
                style: TextStyle(fontSize: 13, color: _kTextMid, height: 1.5),
              ),
              const SizedBox(height: 16),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: () {
                    _showForgotPasswordDialog();
                  },
                  style: ElevatedButton.styleFrom(
                    backgroundColor: _kGold,
                    foregroundColor: _kDarkBg,
                    padding: const EdgeInsets.symmetric(vertical: 12),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                  ),
                  child: const Text('Send Reset Link', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 14)),
                ),
              ),
            ],
          ),
        ),
        const SizedBox(height: 20),
      ],
    );
  }

  Widget _buildInfoCard({required String title, required IconData icon, required List<(String, String)> items}) {
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: _kCard,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: Colors.grey[200]!, width: 1),
        boxShadow: [BoxShadow(color: Colors.black.withOpacity(0.04), blurRadius: 12, offset: const Offset(0, 4))],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Container(
                width: 48,
                height: 48,
                decoration: BoxDecoration(
                  color: _kBlue.withOpacity(0.1),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Icon(icon, color: _kBlue, size: 24),
              ),
              const SizedBox(width: 12),
              Text(
                title,
                style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w700, color: _kTextDark),
              ),
            ],
          ),
          const SizedBox(height: 20),
          ...items.asMap().entries.map((entry) {
            final isLast = entry.key == items.length - 1;
            return Column(
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      entry.value.$1,
                      style: TextStyle(fontSize: 13, color: _kTextMid, fontWeight: FontWeight.w600),
                    ),
                    Text(
                      entry.value.$2,
                      style: const TextStyle(fontSize: 13, color: _kTextDark, fontWeight: FontWeight.w700),
                    ),
                  ],
                ),
                if (!isLast) ...[
                  const SizedBox(height: 12),
                  Divider(color: Colors.grey[200], thickness: 1),
                  const SizedBox(height: 12),
                ],
              ],
            );
          }).toList(),
        ],
      ),
    );
  }

  void _showForgotPasswordDialog() {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: const Text('Reset Password', style: TextStyle(fontWeight: FontWeight.w700)),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'A verification code will be sent to:',
              style: TextStyle(fontSize: 13, color: _kTextMid),
            ),
            const SizedBox(height: 10),
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: _kLightBg,
                borderRadius: BorderRadius.circular(8),
                border: Border.all(color: Colors.grey[200]!),
              ),
              child: Text(
                widget.driver.email,
                style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w700, color: _kTextDark),
              ),
            ),
            const SizedBox(height: 14),
            Text(
              'Check your email for a 6-digit verification code, then use it to reset your password.',
              style: TextStyle(fontSize: 12, color: _kTextMid, height: 1.5),
            ),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('Cancel', style: TextStyle(color: _kTextMid, fontWeight: FontWeight.w600)),
          ),
          ElevatedButton(
            onPressed: () {
              Navigator.pop(context); // Close dialog
              // Navigate to reset password screen with email pre-filled
              Navigator.push(
                context,
                MaterialPageRoute(
                  builder: (_) => ResetPasswordScreen(email: widget.driver.email),
                ),
              );
            },
            style: ElevatedButton.styleFrom(backgroundColor: _kBlue, foregroundColor: Colors.white),
            child: const Text('Continue', style: TextStyle(fontWeight: FontWeight.w700)),
          ),
        ],
      ),
    );
  }
}
