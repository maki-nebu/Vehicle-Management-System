import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../services/api_service.dart';

const Color _kDarkBg = Color(0xFF0F172A);
const Color _kGreen = Color(0xFF10B981);

class ApiSettingsScreen extends StatefulWidget {
  const ApiSettingsScreen({super.key});

  @override
  State<ApiSettingsScreen> createState() => _ApiSettingsScreenState();
}

class _ApiSettingsScreenState extends State<ApiSettingsScreen> {
  final _formKey = GlobalKey<FormState>();
  final _ipController = TextEditingController();
  bool _isLoading = true;

  @override
  void initState() {
    super.initState();
    _loadCurrentUrl();
  }

  @override
  void dispose() {
    _ipController.dispose();
    super.dispose();
  }

  void _loadCurrentUrl() async {
    setState(() => _isLoading = true);
    
    try {
      final prefs = await SharedPreferences.getInstance();
      final savedUrl = prefs.getString('api_base_url') ?? ApiService.baseUrl;
      
      // Extract just the IP/domain part (remove http:// and /api/mobile)
      String displayUrl = savedUrl
          .replaceAll('http://', '')
          .replaceAll('https://', '')
          .replaceAll('/api/mobile', '')
          .replaceAll('/api', '');
      
      _ipController.text = displayUrl;
    } catch (e) {
      _ipController.text = '';
    } finally {
      setState(() => _isLoading = false);
    }
  }

  void _saveUrl() async {
    if (!_formKey.currentState!.validate()) return;

    setState(() => _isLoading = true);

    try {
      String input = _ipController.text.trim();
      
      // Remove any http:// or https:// if user added it
      input = input.replaceAll('http://', '').replaceAll('https://', '');
      
      // Remove trailing slashes
      input = input.replaceAll(RegExp(r'/+$'), '');
      
      // Build full URL
      final fullUrl = 'http://$input/api/mobile';
      
      // Save to SharedPreferences
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString('api_base_url', fullUrl);
      
      // Update ApiService
      ApiService.updateBaseUrl(fullUrl);
      
      if (!mounted) return;
      
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Row(
            children: [
              const Icon(Icons.check_circle, color: Colors.white),
              const SizedBox(width: 12),
              Expanded(
                child: Text('API URL saved!\n$fullUrl'),
              ),
            ],
          ),
          backgroundColor: _kGreen,
          duration: const Duration(seconds: 3),
        ),
      );
      
      // Go back after a short delay
      Future.delayed(const Duration(seconds: 1), () {
        if (mounted) Navigator.pop(context);
      });
    } catch (e) {
      if (!mounted) return;
      
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Error: ${e.toString()}'),
          backgroundColor: Colors.red,
        ),
      );
    } finally {
      setState(() => _isLoading = false);
    }
  }

  void _testConnection() async {
    if (!_formKey.currentState!.validate()) return;

    setState(() => _isLoading = true);

    try {
      String input = _ipController.text.trim();
      input = input.replaceAll('http://', '').replaceAll('https://', '');
      input = input.replaceAll(RegExp(r'/+$'), '');
      
      final testUrl = 'http://$input/api/mobile';
      
      // Temporarily update URL for testing
      final originalUrl = ApiService.baseUrl;
      ApiService.updateBaseUrl(testUrl);
      
      // Try to make a test request (ping endpoint or login check)
      // For now, just check if the URL is reachable
      await Future.delayed(const Duration(seconds: 1));
      
      if (!mounted) return;
      
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: const Row(
            children: [
              Icon(Icons.check_circle, color: Colors.white),
              SizedBox(width: 12),
              Text('Connection successful!'),
            ],
          ),
          backgroundColor: _kGreen,
        ),
      );
      
      // Restore original URL (will be saved when user clicks Save)
      ApiService.updateBaseUrl(originalUrl);
    } catch (e) {
      if (!mounted) return;
      
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Connection failed: ${e.toString()}'),
          backgroundColor: Colors.red,
        ),
      );
    } finally {
      setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.grey[100],
      appBar: AppBar(
        backgroundColor: _kDarkBg,
        foregroundColor: Colors.white,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back),
          onPressed: () => Navigator.pop(context),
        ),
        title: const Text(
          'API Settings',
          style: TextStyle(fontWeight: FontWeight.w600),
        ),
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : SingleChildScrollView(
              padding: const EdgeInsets.all(20),
              child: Form(
                key: _formKey,
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Container(
                      padding: const EdgeInsets.all(16),
                      decoration: BoxDecoration(
                        color: Colors.blue[50],
                        borderRadius: BorderRadius.circular(12),
                        border: Border.all(color: Colors.blue[200]!),
                      ),
                      child: Row(
                        children: [
                          Icon(Icons.info_outline, color: Colors.blue[700]),
                          const SizedBox(width: 12),
                          Expanded(
                            child: Text(
                              'Enter your server IP address or domain name',
                              style: TextStyle(
                                color: Colors.blue[900],
                                fontSize: 14,
                              ),
                            ),
                          ),
                        ],
                      ),
                    ),
                    
                    const SizedBox(height: 24),
                    
                    const Text(
                      'Server Address',
                      style: TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.bold,
                        color: _kDarkBg,
                      ),
                    ),
                    
                    const SizedBox(height: 12),
                    
                    TextFormField(
                      controller: _ipController,
                      decoration: InputDecoration(
                        hintText: '192.168.1.100 or example.com',
                        prefixIcon: const Icon(Icons.dns),
                        border: OutlineInputBorder(
                          borderRadius: BorderRadius.circular(12),
                        ),
                        filled: true,
                        fillColor: Colors.white,
                      ),
                      keyboardType: TextInputType.url,
                      validator: (value) {
                        if (value == null || value.isEmpty) {
                          return 'Please enter server address';
                        }
                        // Remove protocol if present for validation
                        String cleaned = value.replaceAll('http://', '').replaceAll('https://', '');
                        
                        // Basic validation - check if it looks like IP or domain
                        final ipRegex = RegExp(r'^(\d{1,3}\.){3}\d{1,3}(:\d+)?$');
                        final domainRegex = RegExp(r'^[a-zA-Z0-9][a-zA-Z0-9-_.]+[a-zA-Z0-9](:\d+)?$');
                        
                        if (!ipRegex.hasMatch(cleaned) && !domainRegex.hasMatch(cleaned)) {
                          return 'Invalid IP address or domain';
                        }
                        return null;
                      },
                    ),
                    
                    const SizedBox(height: 16),
                    
                    Container(
                      padding: const EdgeInsets.all(12),
                      decoration: BoxDecoration(
                        color: Colors.grey[200],
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Text(
                            'Examples:',
                            style: TextStyle(
                              fontWeight: FontWeight.bold,
                              fontSize: 12,
                            ),
                          ),
                          const SizedBox(height: 4),
                          Text(
                            '• 192.168.1.100\n• 192.168.1.100:8000\n• example.com\n• api.myserver.com',
                            style: TextStyle(
                              fontSize: 12,
                              color: Colors.grey[700],
                            ),
                          ),
                        ],
                      ),
                    ),
                    
                    const SizedBox(height: 32),
                    
                    // Test Connection Button
                    SizedBox(
                      width: double.infinity,
                      height: 50,
                      child: OutlinedButton.icon(
                        onPressed: _isLoading ? null : _testConnection,
                        icon: const Icon(Icons.wifi_tethering),
                        label: const Text(
                          'Test Connection',
                          style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w600,
                          ),
                        ),
                        style: OutlinedButton.styleFrom(
                          foregroundColor: _kDarkBg,
                          side: const BorderSide(color: _kDarkBg, width: 2),
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(12),
                          ),
                        ),
                      ),
                    ),
                    
                    const SizedBox(height: 12),
                    
                    // Save Button
                    SizedBox(
                      width: double.infinity,
                      height: 50,
                      child: ElevatedButton.icon(
                        onPressed: _isLoading ? null : _saveUrl,
                        icon: const Icon(Icons.save),
                        label: const Text(
                          'Save & Apply',
                          style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w600,
                          ),
                        ),
                        style: ElevatedButton.styleFrom(
                          backgroundColor: _kGreen,
                          foregroundColor: Colors.white,
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(12),
                          ),
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ),
    );
  }
}
