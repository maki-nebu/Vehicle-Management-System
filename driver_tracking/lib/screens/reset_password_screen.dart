import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../services/auth_service.dart';
import 'login_screen.dart';

const Color _kDarkBg = Color(0xFF0F172A);
const Color _kLightBg = Color(0xFFF9FAFB);
const Color _kCard = Colors.white;
const Color _kTextDark = Color(0xFF111827);
const Color _kTextMid = Color(0xFF6B7280);
const Color _kBlue = Color(0xFF3B82F6);
const Color _kGreen = Color(0xFF0F172A);

class ResetPasswordScreen extends StatefulWidget {
  final String email;
  const ResetPasswordScreen({super.key, required this.email});

  @override
  State<ResetPasswordScreen> createState() => _ResetPasswordScreenState();
}

class _ResetPasswordScreenState extends State<ResetPasswordScreen> {
  late String _email;
  final _emailController = TextEditingController();
  final _codeController = TextEditingController();
  final _newPasswordController = TextEditingController();
  final _confirmPasswordController = TextEditingController();
  
  bool _showNewPassword = false;
  bool _showConfirmPassword = false;
  bool _isLoading = false;
  int _resendCountdown = 0;
  bool _codeVerified = false;

  @override
  void initState() {
    super.initState();
    // Always start with empty email to show email input screen first
    _email = '';
    // But pre-fill the text field if email was provided
    if (widget.email.isNotEmpty) {
      _emailController.text = widget.email;
    }
  }

  @override
  void dispose() {
    _emailController.dispose();
    _codeController.dispose();
    _newPasswordController.dispose();
    _confirmPasswordController.dispose();
    super.dispose();
  }

  void _sendCode() async {
    if (_emailController.text.isEmpty) {
      _showError('Please enter your email');
      return;
    }
    
    if (!_emailController.text.contains('@')) {
      _showError('Please enter a valid email');
      return;
    }

    setState(() => _isLoading = true);
    try {
      final result = await ApiService.forgotPassword(_emailController.text);

      if (!mounted) return;

      if (result['success'] == true) {
        // Store email and reset countdown FIRST
        setState(() {
          _email = _emailController.text;
          _resendCountdown = 60;
          _isLoading = false;
        });

        // Show success message AFTER screen updates
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(result['message'] ?? '✓ Code sent to your email!'),
            backgroundColor: _kBlue,
            duration: const Duration(seconds: 2),
          ),
        );

        // Start countdown timer
        Future.delayed(const Duration(seconds: 1), _startCountdown);
      } else {
        setState(() => _isLoading = false);
        _showError(result['message'] ?? 'Failed to send code');
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        _showError(e.toString());
      }
    }
  }

  void _verifyCode() async {
    if (_codeController.text.isEmpty) {
      _showError('Please enter the verification code');
      return;
    }

    if (_codeController.text.length != 6) {
      _showError('Verification code must be 6 digits');
      return;
    }

    // Simple check: code must be numeric
    if (!RegExp(r'^\d{6}$').hasMatch(_codeController.text)) {
      _showError('Code must be 6 digits (numbers only)');
      return;
    }

    // Just validate format - backend will check if code is correct when resetting password
    setState(() {
      _isLoading = false;
      _codeVerified = true;
    });

    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(
      const SnackBar(
        content: Text('✓ Now create your new password.'),
        backgroundColor: _kBlue,
        duration: Duration(seconds: 2),
      ),
    );
  }

  void _resetPassword() async {
    if (_newPasswordController.text.isEmpty || _confirmPasswordController.text.isEmpty) {
      _showError('Please enter new password');
      return;
    }

    if (_newPasswordController.text != _confirmPasswordController.text) {
      _showError('Passwords do not match');
      return;
    }

    if (_newPasswordController.text.length < 6) {
      _showError('Password must be at least 6 characters');
      return;
    }

    setState(() => _isLoading = true);

    try {
      final result = await ApiService.resetPassword(
        email: _email,
        code: _codeController.text,
        newPassword: _newPasswordController.text,
      );

      if (!mounted) return;
      setState(() => _isLoading = false);

      if (result['success'] == true) {
        // Show success dialog
        showDialog(
          context: context,
          barrierDismissible: false,
          builder: (context) => AlertDialog(
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
            content: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                Container(
                  width: 80,
                  height: 80,
                  decoration: BoxDecoration(
                    gradient: LinearGradient(
                      colors: [_kGreen, _kGreen.withOpacity(0.7)],
                    ),
                    borderRadius: BorderRadius.circular(20),
                    boxShadow: [
                      BoxShadow(
                        color: _kGreen.withOpacity(0.3),
                        blurRadius: 20,
                        offset: const Offset(0, 8),
                      ),
                    ],
                  ),
                  child: const Icon(Icons.check_circle_rounded, color: Colors.white, size: 44),
                ),
                const SizedBox(height: 20),
                const Text(
                  'Password Reset Successful!',
                  style: TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.w900,
                    color: _kTextDark,
                  ),
                  textAlign: TextAlign.center,
                ),
                const SizedBox(height: 10),
                Text(
                  'Your password has been updated successfully. You can now login with your new password.',
                  style: TextStyle(
                    fontSize: 13,
                    color: _kTextMid,
                    height: 1.5,
                  ),
                  textAlign: TextAlign.center,
                ),
                const SizedBox(height: 24),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton(
                    onPressed: () async {
                      // Log out the user
                      await AuthService.logout();
                      
                      if (!mounted) return;
                      
                      // Go to LoginScreen
                      Navigator.of(context).pushAndRemoveUntil(
                        MaterialPageRoute(builder: (_) => const LoginScreen()),
                        (route) => false,
                      );
                    },
                    style: ElevatedButton.styleFrom(
                      backgroundColor: _kGreen,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(vertical: 12),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                    ),
                    child: const Text('Back to Login', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 14)),
                  ),
                ),
              ],
            ),
          ),
        );
      } else {
        // Show error from backend - this will tell user if code is wrong
        _showError(result['message'] ?? 'Failed to reset password');
        
        // If code is wrong, go back to code entry screen
        if (result['message']?.contains('code') == true || result['message']?.contains('Code') == true) {
          setState(() {
            _codeVerified = false;
            _codeController.clear();
          });
        }
      }
    } catch (e) {
      if (!mounted) return;
      setState(() => _isLoading = false);
      _showError(e.toString());
    }
  }

  void _resendCode() async {
    try {
      final result = await ApiService.forgotPassword(_email);
      
      if (result['success'] == true) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(result['message'] ?? '✓ Code sent to your email!'),
            backgroundColor: _kBlue,
            duration: const Duration(seconds: 3),
          ),
        );
        
        // Start countdown
        setState(() => _resendCountdown = 60);
        Future.delayed(const Duration(seconds: 1), _startCountdown);
      } else {
        _showError(result['message'] ?? 'Failed to send code');
      }
    } catch (e) {
      _showError(e.toString());
    }
  }

  void _startCountdown() {
    if (_resendCountdown > 0 && mounted) {
      setState(() => _resendCountdown--);
      Future.delayed(const Duration(seconds: 1), _startCountdown);
    }
  }

  void _showError(String message) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(message),
        backgroundColor: const Color(0xFFEF4444),
        duration: const Duration(seconds: 3),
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
            colors: [const Color(0xFFFFD700), Colors.white],
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
          ).createShader(bounds),
          child: const Text('Reset Password', style: TextStyle(color: Colors.white, fontWeight: FontWeight.w900, fontSize: 22, letterSpacing: -0.5)),
        ),
      ),
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(20),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.center,
            children: [
              const SizedBox(height: 20),
              
              // Icon - changes based on step
              Container(
                width: 80,
                height: 80,
                decoration: BoxDecoration(
                  gradient: LinearGradient(colors: [_codeVerified ? _kGreen : _kBlue, (_codeVerified ? _kGreen : _kBlue).withOpacity(0.7)]),
                  borderRadius: BorderRadius.circular(20),
                  boxShadow: [BoxShadow(color: (_codeVerified ? _kGreen : _kBlue).withOpacity(0.3), blurRadius: 20, offset: const Offset(0, 8))],
                ),
                child: Icon(
                  _codeVerified ? Icons.lock_open_rounded : (_email.isEmpty ? Icons.email_rounded : Icons.confirmation_num_rounded),
                  color: Colors.white,
                  size: 44,
                ),
              ),
              const SizedBox(height: 24),

              // Title - dynamic based on step
              Text(
                _codeVerified 
                    ? 'Create New Password' 
                    : _email.isEmpty 
                        ? 'Forgot Your Password?'
                        : 'Verify Your Email',
                style: const TextStyle(fontSize: 24, fontWeight: FontWeight.w900, color: _kTextDark),
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 8),

              // Subtitle
              Text(
                _codeVerified
                    ? 'Enter your new password'
                    : _email.isEmpty
                        ? 'Enter your email to receive a 6-digit code'
                        : 'Enter the code sent to $_email',
                style: TextStyle(fontSize: 14, color: _kTextMid, height: 1.5),
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 32),

              // ===== STEP 1: EMAIL INPUT =====
              if (_email.isEmpty && !_codeVerified) ...[
                _buildField(
                  label: 'Email Address',
                  controller: _emailController,
                  hint: 'Enter your email',
                  icon: Icons.email_rounded,
                  keyboardType: TextInputType.emailAddress,
                ),
                const SizedBox(height: 24),

                // Send Code Button
                SizedBox(
                  width: double.infinity,
                  height: 56,
                  child: Container(
                    decoration: BoxDecoration(
                      borderRadius: BorderRadius.circular(14),
                      boxShadow: [
                        BoxShadow(
                          color: _kBlue.withOpacity(0.35),
                          blurRadius: 20,
                          offset: const Offset(0, 8),
                          spreadRadius: 2,
                        ),
                      ],
                    ),
                    child: ElevatedButton(
                      onPressed: _isLoading ? null : _sendCode,
                      style: ElevatedButton.styleFrom(
                        backgroundColor: _kBlue,
                        foregroundColor: Colors.white,
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                        elevation: 0,
                        disabledBackgroundColor: Colors.grey[400],
                      ),
                      child: _isLoading
                          ? const SizedBox(
                              width: 24,
                              height: 24,
                              child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2.5),
                            )
                          : const Text(
                              'SEND CODE',
                              style: TextStyle(fontSize: 16, fontWeight: FontWeight.w900, letterSpacing: 0.8),
                            ),
                    ),
                  ),
                ),
              ]

              // ===== STEP 2: CODE VERIFICATION =====
              else if (_email.isNotEmpty && !_codeVerified) ...[
                _buildField(
                  label: 'Verification Code',
                  controller: _codeController,
                  hint: 'Enter 6-digit code',
                  icon: Icons.confirmation_num_rounded,
                  keyboardType: TextInputType.number,
                ),
                const SizedBox(height: 20),

                // Info box
                Container(
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    color: _kBlue.withOpacity(0.08),
                    borderRadius: BorderRadius.circular(10),
                    border: Border.all(color: _kBlue.withOpacity(0.2)),
                  ),
                  child: Row(
                    children: [
                      Icon(Icons.info_outline, color: _kBlue, size: 20),
                      const SizedBox(width: 10),
                      Expanded(
                        child: Text(
                          'Check your email for the 6-digit code.',
                          style: TextStyle(fontSize: 12, color: _kTextMid, height: 1.4),
                        ),
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 32),

                // Verify Button
                SizedBox(
                  width: double.infinity,
                  height: 56,
                  child: Container(
                    decoration: BoxDecoration(
                      borderRadius: BorderRadius.circular(14),
                      boxShadow: [
                        BoxShadow(
                          color: _kBlue.withOpacity(0.35),
                          blurRadius: 20,
                          offset: const Offset(0, 8),
                          spreadRadius: 2,
                        ),
                      ],
                    ),
                    child: ElevatedButton(
                      onPressed: _isLoading ? null : _verifyCode,
                      style: ElevatedButton.styleFrom(
                        backgroundColor: _kBlue,
                        foregroundColor: Colors.white,
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                        elevation: 0,
                        disabledBackgroundColor: Colors.grey[400],
                      ),
                      child: _isLoading
                          ? const SizedBox(
                              width: 24,
                              height: 24,
                              child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2.5),
                            )
                          : const Text(
                              'VERIFY CODE',
                              style: TextStyle(fontSize: 16, fontWeight: FontWeight.w900, letterSpacing: 0.8),
                            ),
                    ),
                  ),
                ),
                const SizedBox(height: 20),

                // Resend Code
                Container(
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    color: Colors.grey[100],
                    borderRadius: BorderRadius.circular(10),
                    border: Border.all(color: Colors.grey[300]!),
                  ),
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Text(
                        "Didn't receive the code? ",
                        style: TextStyle(fontSize: 13, color: _kTextMid),
                      ),
                      GestureDetector(
                        onTap: _resendCountdown == 0 ? _resendCode : null,
                        child: Text(
                          _resendCountdown > 0 ? 'Resend in ${_resendCountdown}s' : 'Resend',
                          style: TextStyle(
                            fontSize: 13,
                            fontWeight: FontWeight.w700,
                            color: _resendCountdown == 0 ? _kBlue : _kTextMid,
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ]

              // ===== STEP 3: PASSWORD RESET =====
              else if (_codeVerified) ...[
                _buildPasswordField(
                  label: 'New Password',
                  controller: _newPasswordController,
                  obscure: !_showNewPassword,
                  onToggleVisibility: () => setState(() => _showNewPassword = !_showNewPassword),
                  icon: Icons.lock_open_rounded,
                ),
                const SizedBox(height: 16),

                _buildPasswordField(
                  label: 'Confirm Password',
                  controller: _confirmPasswordController,
                  obscure: !_showConfirmPassword,
                  onToggleVisibility: () => setState(() => _showConfirmPassword = !_showConfirmPassword),
                  icon: Icons.check_circle_outline,
                ),
                const SizedBox(height: 20),

                // Password Requirements
                Container(
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    color: _kGreen.withOpacity(0.08),
                    borderRadius: BorderRadius.circular(10),
                    border: Border.all(color: _kGreen.withOpacity(0.2)),
                  ),
                  child: Row(
                    children: [
                      Icon(Icons.info_outline, color: _kGreen, size: 20),
                      const SizedBox(width: 10),
                      Expanded(
                        child: Text(
                          'Password must be at least 6 characters long.',
                          style: TextStyle(fontSize: 12, color: _kTextMid, height: 1.4),
                        ),
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 32),

                // Reset Button
                SizedBox(
                  width: double.infinity,
                  height: 56,
                  child: Container(
                    decoration: BoxDecoration(
                      borderRadius: BorderRadius.circular(14),
                      boxShadow: [
                        BoxShadow(
                          color: _kGreen.withOpacity(0.35),
                          blurRadius: 20,
                          offset: const Offset(0, 8),
                          spreadRadius: 2,
                        ),
                      ],
                    ),
                    child: ElevatedButton(
                      onPressed: _isLoading ? null : _resetPassword,
                      style: ElevatedButton.styleFrom(
                        backgroundColor: _kGreen,
                        foregroundColor: Colors.white,
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                        elevation: 0,
                        disabledBackgroundColor: Colors.grey[400],
                      ),
                      child: _isLoading
                          ? const SizedBox(
                              width: 24,
                              height: 24,
                              child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2.5),
                            )
                          : const Text(
                              'RESET PASSWORD',
                              style: TextStyle(fontSize: 16, fontWeight: FontWeight.w900, letterSpacing: 0.8),
                            ),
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

  Widget _buildField({
    required String label,
    required TextEditingController controller,
    required String hint,
    required IconData icon,
    TextInputType keyboardType = TextInputType.text,
  }) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w700, color: _kTextDark),
        ),
        const SizedBox(height: 8),
        Container(
          decoration: BoxDecoration(
            color: _kCard,
            borderRadius: BorderRadius.circular(12),
            border: Border.all(color: Colors.grey[200]!, width: 1),
            boxShadow: [BoxShadow(color: Colors.black.withOpacity(0.04), blurRadius: 12, offset: const Offset(0, 4))],
          ),
          child: TextField(
            controller: controller,
            keyboardType: keyboardType,
            style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w600, color: _kTextDark),
            decoration: InputDecoration(
              contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
              prefixIcon: Icon(icon, color: _kBlue, size: 22),
              border: InputBorder.none,
              hintText: hint,
              hintStyle: TextStyle(color: _kTextMid.withOpacity(0.5), fontWeight: FontWeight.w500),
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildPasswordField({
    required String label,
    required TextEditingController controller,
    required bool obscure,
    required VoidCallback onToggleVisibility,
    required IconData icon,
  }) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w700, color: _kTextDark),
        ),
        const SizedBox(height: 8),
        Container(
          decoration: BoxDecoration(
            color: _kCard,
            borderRadius: BorderRadius.circular(12),
            border: Border.all(color: Colors.grey[200]!, width: 1),
            boxShadow: [BoxShadow(color: Colors.black.withOpacity(0.04), blurRadius: 12, offset: const Offset(0, 4))],
          ),
          child: TextField(
            controller: controller,
            obscureText: obscure,
            style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w600, color: _kTextDark),
            decoration: InputDecoration(
              contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
              prefixIcon: Icon(icon, color: _kBlue, size: 22),
              suffixIcon: GestureDetector(
                onTap: onToggleVisibility,
                child: Icon(
                  obscure ? Icons.visibility_off_rounded : Icons.visibility_rounded,
                  color: _kTextMid,
                  size: 20,
                ),
              ),
              border: InputBorder.none,
              hintText: 'Enter $label',
              hintStyle: TextStyle(color: _kTextMid.withOpacity(0.5), fontWeight: FontWeight.w500),
            ),
          ),
        ),
      ],
    );
  }
}
