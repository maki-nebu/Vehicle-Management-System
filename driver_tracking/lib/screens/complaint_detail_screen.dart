import 'package:flutter/material.dart';
import '../models/user_model.dart';
import '../services/api_service.dart';
import '../services/localization_service.dart';

const Color _kDarkBg = Color(0xFF0F172A);
const Color _kLightBg = Color(0xFFF9FAFB);
const Color _kCard = Colors.white;
const Color _kTextDark = Color(0xFF111827);
const Color _kTextMid = Color(0xFF6B7280);
const Color _kBlue = Color(0xFFABCDEF);  // Your new blue
const Color _kGold = Color(0xFFBCD4E6);  // Your new light blue (replacing gold)
const Color _kYellow = Color(0xFFFBBF24);
const Color _kRed = Color(0xFFF43F5E);
const Color _kGreen = Color(0xFF22C55E);

class ComplaintDetailScreen extends StatefulWidget {
  final UserModel driver;
  final int complaintId;
  
  const ComplaintDetailScreen({
    super.key,
    required this.driver,
    required this.complaintId,
  });

  @override
  State<ComplaintDetailScreen> createState() => _ComplaintDetailScreenState();
}

class _ComplaintDetailScreenState extends State<ComplaintDetailScreen> with TickerProviderStateMixin {
  Map<String, dynamic>? _complaintData;
  bool _isLoading = true;
  final _messageController = TextEditingController();
  final _scrollController = ScrollController();
  bool _isSending = false;
  late AnimationController _fadeController;
  late Animation<double> _fadeAnimation;

  @override
  void initState() {
    super.initState();
    _fadeController = AnimationController(
      duration: const Duration(milliseconds: 600),
      vsync: this,
    );
    _fadeAnimation = CurvedAnimation(parent: _fadeController, curve: Curves.easeIn);
    _loadComplaintDetails();
  }

  @override
  void dispose() {
    _fadeController.dispose();
    _messageController.dispose();
    _scrollController.dispose();
    super.dispose();
  }

  Future<void> _loadComplaintDetails() async {
    setState(() => _isLoading = true);
    try {
      final data = await ApiService.getComplaintDetails(widget.complaintId);
      if (mounted) {
        setState(() {
          _complaintData = data;
          _isLoading = false;
        });
        _fadeController.forward();
        // Scroll to bottom after loading
        Future.delayed(const Duration(milliseconds: 300), () {
          if (_scrollController.hasClients) {
            _scrollController.animateTo(
              _scrollController.position.maxScrollExtent,
              duration: const Duration(milliseconds: 300),
              curve: Curves.easeOut,
            );
          }
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error: ${e.toString()}'), backgroundColor: _kRed),
        );
      }
    }
  }

  Future<void> _sendReply() async {
    if (_messageController.text.trim().isEmpty) return;
    
    setState(() => _isSending = true);
    final message = _messageController.text.trim();
    _messageController.clear();

    try {
      final result = await ApiService.sendComplaintReply(
        complaintId: widget.complaintId,
        driverId: widget.driver.id,
        message: message,
      );

      if (mounted) {
        setState(() => _isSending = false);
        
        if (result['success'] == true) {
          // Reload to show new reply
          await _loadComplaintDetails();
        } else {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text(result['message']), backgroundColor: _kRed),
          );
        }
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isSending = false);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error sending reply'), backgroundColor: _kRed),
        );
      }
    }
  }

  Color _getStatusColor(String status) {
    switch (status.toLowerCase()) {
      case 'pending':
        return _kYellow;
      case 'in_progress':
        return _kBlue;
      case 'resolved':
        return _kGreen;
      case 'rejected':
        return _kRed;
      default:
        return _kBlue;
    }
  }

  Color _getPriorityColor(String priority) {
    switch (priority.toLowerCase()) {
      case 'high':
        return _kRed;
      case 'medium':
        return _kYellow;
      case 'low':
        return _kGreen;
      default:
        return _kYellow;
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
          child: const Text(
            'Complaint Details',
            style: TextStyle(color: Colors.white, fontWeight: FontWeight.w900, fontSize: 20, letterSpacing: -0.5),
          ),
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: _loadComplaintDetails,
          ),
        ],
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _complaintData == null
              ? Center(child: Text('Complaint not found', style: TextStyle(color: _kTextMid)))
              : Container(
                  color: const Color(0xFFF1F5F9),
                  child: Column(
                    children: [
                      // Simple Subject Header
                      Container(
                        margin: const EdgeInsets.all(16),
                        padding: const EdgeInsets.all(20),
                        decoration: BoxDecoration(
                          color: Colors.white,
                          borderRadius: BorderRadius.circular(16),
                          boxShadow: [
                            BoxShadow(
                              color: Colors.black.withOpacity(0.06),
                              blurRadius: 15,
                              offset: const Offset(0, 4),
                            ),
                          ],
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            // Subject
                            Text(
                              _complaintData!['subject'] ?? '',
                              style: const TextStyle(
                                fontSize: 20,
                                fontWeight: FontWeight.w900,
                                color: Color(0xFF111827),
                                height: 1.3,
                              ),
                            ),
                            const SizedBox(height: 14),
                            
                            // Status, Priority, Date Row
                            Row(
                              children: [
                                // Status Badge
                                Container(
                                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                                  decoration: BoxDecoration(
                                    color: _getStatusColor(_complaintData!['status'] ?? 'pending'),
                                    borderRadius: BorderRadius.circular(20),
                                  ),
                                  child: Text(
                                    (_complaintData!['status'] ?? 'pending').toUpperCase(),
                                    style: const TextStyle(
                                      fontSize: 11,
                                      fontWeight: FontWeight.w900,
                                      color: Colors.white,
                                      letterSpacing: 0.5,
                                    ),
                                  ),
                                ),
                                const SizedBox(width: 8),
                                
                                // Priority Badge
                                Container(
                                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                                  decoration: BoxDecoration(
                                    color: _getPriorityColor(_complaintData!['priority'] ?? 'medium'),
                                    borderRadius: BorderRadius.circular(20),
                                  ),
                                  child: Row(
                                    mainAxisSize: MainAxisSize.min,
                                    children: [
                                      const Icon(Icons.flag_rounded, color: Colors.white, size: 12),
                                      const SizedBox(width: 4),
                                      Text(
                                        (_complaintData!['priority'] ?? 'medium').toUpperCase(),
                                        style: const TextStyle(
                                          fontSize: 11,
                                          fontWeight: FontWeight.w900,
                                          color: Colors.white,
                                          letterSpacing: 0.5,
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                                const Spacer(),
                                
                                // Date
                                Row(
                                  children: [
                                    const Icon(Icons.access_time_rounded, color: Color(0xFF6B7280), size: 16),
                                    const SizedBox(width: 6),
                                    Text(
                                      _formatTime(_complaintData!['created_at'] ?? ''),
                                      style: const TextStyle(
                                        fontSize: 13,
                                        fontWeight: FontWeight.w600,
                                        color: Color(0xFF6B7280),
                                      ),
                                    ),
                                  ],
                                ),
                              ],
                            ),
                          ],
                        ),
                      ),

                      // Messages Area
                      Expanded(
                        child: FadeTransition(
                          opacity: _fadeAnimation,
                          child: ListView(
                            controller: _scrollController,
                            padding: const EdgeInsets.symmetric(horizontal: 16),
                            children: [
                              // Original complaint
                              _buildModernMessage(
                                message: _complaintData!['description'] ?? '',
                                senderName: widget.driver.name,
                                isDriver: true,
                                time: _complaintData!['created_at'] ?? '',
                                isFirst: true,
                              ),

                              // Replies
                              ...(_complaintData!['replies'] as List? ?? []).map((reply) {
                                return _buildModernMessage(
                                  message: reply['message'] ?? '',
                                  senderName: reply['replier_name'] ?? 'Unknown',
                                  isDriver: !reply['is_manager'],
                                  time: reply['created_at'] ?? '',
                                );
                              }).toList(),
                            ],
                          ),
                        ),
                      ),

                      // Message Input
                      if (_complaintData!['status'] != 'resolved')
                        Container(
                          padding: const EdgeInsets.all(16),
                          decoration: BoxDecoration(
                            color: Colors.white,
                            boxShadow: [
                              BoxShadow(
                                color: Colors.black.withOpacity(0.08),
                                blurRadius: 20,
                                offset: const Offset(0, -4),
                              ),
                            ],
                          ),
                          child: SafeArea(
                            child: Row(
                              children: [
                                Expanded(
                                  child: Container(
                                    decoration: BoxDecoration(
                                      color: const Color(0xFFF1F5F9),
                                      borderRadius: BorderRadius.circular(28),
                                      border: Border.all(color: const Color(0xFFE2E8F0), width: 1.5),
                                    ),
                                    child: TextField(
                                      controller: _messageController,
                                      decoration: InputDecoration(
                                        hintText: 'Type your message...',
                                        hintStyle: TextStyle(color: Colors.grey[500], fontSize: 15, fontWeight: FontWeight.w500),
                                        border: InputBorder.none,
                                        contentPadding: const EdgeInsets.symmetric(horizontal: 20, vertical: 14),
                                      ),
                                      maxLines: null,
                                      textCapitalization: TextCapitalization.sentences,
                                    ),
                                  ),
                                ),
                                const SizedBox(width: 12),
                                Container(
                                  width: 56,
                                  height: 56,
                                  decoration: BoxDecoration(
                                    color: const Color(0xFFABCDEF),  // Your new blue
                                    shape: BoxShape.circle,
                                    boxShadow: [
                                      BoxShadow(
                                        color: const Color(0xFFABCDEF).withOpacity(0.5),
                                        blurRadius: 15,
                                        offset: const Offset(0, 4),
                                      ),
                                    ],
                                  ),
                                  child: Material(
                                    color: Colors.transparent,
                                    child: InkWell(
                                      borderRadius: BorderRadius.circular(28),
                                      onTap: _isSending ? null : _sendReply,
                                      child: Center(
                                        child: _isSending
                                            ? const SizedBox(
                                                width: 24,
                                                height: 24,
                                                child: CircularProgressIndicator(
                                                  color: Colors.white,
                                                  strokeWidth: 2.5,
                                                ),
                                              )
                                            : const Icon(Icons.send_rounded, color: Colors.white, size: 24),
                                      ),
                                    ),
                                  ),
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

  Widget _buildModernBadge(String text, Color badgeColor, IconData badgeIcon) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
      decoration: BoxDecoration(
        gradient: LinearGradient(
          colors: [badgeColor, badgeColor.withOpacity(0.8)],
        ),
        borderRadius: BorderRadius.circular(20),
        boxShadow: [
          BoxShadow(
            color: badgeColor.withOpacity(0.3),
            blurRadius: 8,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(badgeIcon, size: 12, color: Colors.white),
          const SizedBox(width: 6),
          Text(
            text.toUpperCase(),
            style: const TextStyle(
              fontSize: 10,
              fontWeight: FontWeight.w900,
              color: Colors.white,
              letterSpacing: 0.5,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildModernMessage({
    required String message,
    required String senderName,
    required bool isDriver,
    required String time,
    bool isFirst = false,
  }) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 20),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.end,
        mainAxisAlignment: isDriver ? MainAxisAlignment.end : MainAxisAlignment.start,
        children: [
          // Left side: Management avatar
          if (!isDriver) ...[
            Container(
              width: 40,
              height: 40,
              decoration: BoxDecoration(
                color: const Color(0xFFABCDEF),  // Your new blue
                shape: BoxShape.circle,
                boxShadow: [
                  BoxShadow(
                    color: const Color(0xFFABCDEF).withOpacity(0.4),
                    blurRadius: 10,
                    offset: const Offset(0, 3),
                  ),
                ],
              ),
              child: Center(
                child: Text(
                  senderName[0].toUpperCase(),
                  style: const TextStyle(
                    color: Colors.white,
                    fontWeight: FontWeight.w900,
                    fontSize: 16,
                  ),
                ),
              ),
            ),
            const SizedBox(width: 10),
          ],
          
          // Message bubble
          Flexible(
            child: Column(
              crossAxisAlignment: isDriver ? CrossAxisAlignment.end : CrossAxisAlignment.start,
              children: [
                // Message bubble
                Container(
                  constraints: BoxConstraints(
                    maxWidth: MediaQuery.of(context).size.width * 0.70,
                  ),
                  padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                  decoration: BoxDecoration(
                    color: isDriver ? const Color(0xFFABCDEF) : Colors.white,  // Your new blue
                    borderRadius: BorderRadius.only(
                      topLeft: Radius.circular(isDriver ? 18 : 4),
                      topRight: Radius.circular(isDriver ? 4 : 18),
                      bottomLeft: const Radius.circular(18),
                      bottomRight: const Radius.circular(18),
                    ),
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withOpacity(0.08),
                        blurRadius: 10,
                        offset: const Offset(0, 2),
                      ),
                    ],
                    border: isDriver ? null : Border.all(color: const Color(0xFFE5E7EB), width: 1),
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        message,
                        style: TextStyle(
                          fontSize: 15,
                          fontWeight: FontWeight.w500,
                          color: isDriver ? Colors.white : const Color(0xFF111827),
                          height: 1.4,
                        ),
                      ),
                      const SizedBox(height: 6),
                      Text(
                        _formatTime(time),
                        style: TextStyle(
                          fontSize: 11,
                          fontWeight: FontWeight.w600,
                          color: isDriver ? Colors.white.withOpacity(0.8) : const Color(0xFF6B7280),
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
          
          // Right side: Driver avatar
          if (isDriver) ...[
            const SizedBox(width: 10),
            Container(
              width: 40,
              height: 40,
              decoration: BoxDecoration(
                color: const Color(0xFFBCD4E6),  // Your new light blue (replacing gold)
                shape: BoxShape.circle,
                boxShadow: [
                  BoxShadow(
                    color: const Color(0xFFBCD4E6).withOpacity(0.4),
                    blurRadius: 10,
                    offset: const Offset(0, 3),
                  ),
                ],
              ),
              child: Center(
                child: Text(
                  widget.driver.name[0].toUpperCase(),
                  style: const TextStyle(
                    color: Color(0xFF111827),
                    fontWeight: FontWeight.w900,
                    fontSize: 16,
                  ),
                ),
              ),
            ),
          ],
        ],
      ),
    );
  }

  String _formatTime(String time) {
    try {
      final dateTime = DateTime.parse(time);
      final now = DateTime.now();
      final difference = now.difference(dateTime);

      if (difference.inDays == 0) {
        return 'Today ${dateTime.hour.toString().padLeft(2, '0')}:${dateTime.minute.toString().padLeft(2, '0')}';
      } else if (difference.inDays == 1) {
        return 'Yesterday ${dateTime.hour.toString().padLeft(2, '0')}:${dateTime.minute.toString().padLeft(2, '0')}';
      } else {
        return '${dateTime.day}/${dateTime.month}/${dateTime.year}';
      }
    } catch (e) {
      return time;
    }
  }
}
