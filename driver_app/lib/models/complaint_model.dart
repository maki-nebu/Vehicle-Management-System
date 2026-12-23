class Complaint {
  final int id;
  final String title;
  final String description;
  final int submittedBy;
  final String userRole;
  final String status;
  final String? response;
  final DateTime? responseDate;
  final DateTime createdAt;
  final DateTime updatedAt;

  Complaint({
    required this.id,
    required this.title,
    required this.description,
    required this.submittedBy,
    required this.userRole,
    required this.status,
    this.response,
    this.responseDate,
    required this.createdAt,
    required this.updatedAt,
  });

  factory Complaint.fromJson(Map<String, dynamic> json) {
    return Complaint(
      id: json['id'],
      title: json['title'] ?? '',
      description: json['description'] ?? '',
      submittedBy: json['submitted_by'],
      userRole: json['user_role'] ?? 'driver',
      status: json['status'] ?? 'pending',
      response: json['response'],
      responseDate: json['response_date'] != null 
          ? DateTime.parse(json['response_date'])
          : null,
      createdAt: DateTime.parse(json['created_at']),
      updatedAt: DateTime.parse(json['updated_at']),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'title': title,
      'description': description,
      'submitted_by': submittedBy,
      'user_role': userRole,
      'status': status,
      'response': response,
      'response_date': responseDate?.toIso8601String(),
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt.toIso8601String(),
    };
  }

  bool get isPending => status == 'pending';
  bool get isInProgress => status == 'in_progress';
  bool get isResolved => status == 'resolved';
  bool get isClosed => status == 'closed';

  String get statusDisplayName {
    switch (status) {
      case 'pending':
        return 'Pending Review';
      case 'in_progress':
        return 'In Progress';
      case 'resolved':
        return 'Resolved';
      case 'closed':
        return 'Closed';
      default:
        return 'Unknown';
    }
  }

  String get priorityLevel {
    // Simple logic based on keywords in title/description
    final content = '${title.toLowerCase()} ${description.toLowerCase()}';
    if (content.contains('urgent') || content.contains('emergency') || content.contains('accident')) {
      return 'High';
    } else if (content.contains('important') || content.contains('safety') || content.contains('fuel')) {
      return 'Medium';
    }
    return 'Low';
  }

  String get formattedCreatedDate {
    final now = DateTime.now();
    final difference = now.difference(createdAt);

    if (difference.inDays > 0) {
      return '${difference.inDays} day${difference.inDays == 1 ? '' : 's'} ago';
    } else if (difference.inHours > 0) {
      return '${difference.inHours} hour${difference.inHours == 1 ? '' : 's'} ago';
    } else if (difference.inMinutes > 0) {
      return '${difference.inMinutes} minute${difference.inMinutes == 1 ? '' : 's'} ago';
    } else {
      return 'Just now';
    }
  }

  bool get hasResponse => response != null && response!.isNotEmpty;

  ComplaintStatus get complaintStatus {
    return ComplaintStatus(
      label: statusDisplayName,
      priority: priorityLevel,
      hasResponse: hasResponse,
      daysOpen: DateTime.now().difference(createdAt).inDays,
    );
  }
}

class ComplaintStatus {
  final String label;
  final String priority;
  final bool hasResponse;
  final int daysOpen;

  ComplaintStatus({
    required this.label,
    required this.priority,
    required this.hasResponse,
    required this.daysOpen,
  });
}