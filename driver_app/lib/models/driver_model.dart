class Driver {
  final int id;
  final String name;
  final String email;
  final String? phone;
  final String? profilePhoto;
  final String? companyName;
  final String status;
  final DateTime? emailVerifiedAt;
  final DateTime createdAt;
  final DateTime updatedAt;

  Driver({
    required this.id,
    required this.name,
    required this.email,
    this.phone,
    this.profilePhoto,
    this.companyName,
    required this.status,
    this.emailVerifiedAt,
    required this.createdAt,
    required this.updatedAt,
  });

  factory Driver.fromJson(Map<String, dynamic> json) {
    return Driver(
      id: json['id'],
      name: json['name'] ?? '',
      email: json['email'] ?? '',
      phone: json['phone'],
      profilePhoto: json['profile_photo'],
      companyName: json['company_name'],
      status: json['status'] ?? 'inactive',
      emailVerifiedAt: json['email_verified_at'] != null 
          ? DateTime.parse(json['email_verified_at'])
          : null,
      createdAt: DateTime.parse(json['created_at']),
      updatedAt: DateTime.parse(json['updated_at']),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'phone': phone,
      'profile_photo': profilePhoto,
      'company_name': companyName,
      'status': status,
      'email_verified_at': emailVerifiedAt?.toIso8601String(),
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt.toIso8601String(),
    };
  }

  Driver copyWith({
    int? id,
    String? name,
    String? email,
    String? phone,
    String? profilePhoto,
    String? companyName,
    String? status,
    DateTime? emailVerifiedAt,
    DateTime? createdAt,
    DateTime? updatedAt,
  }) {
    return Driver(
      id: id ?? this.id,
      name: name ?? this.name,
      email: email ?? this.email,
      phone: phone ?? this.phone,
      profilePhoto: profilePhoto ?? this.profilePhoto,
      companyName: companyName ?? this.companyName,
      status: status ?? this.status,
      emailVerifiedAt: emailVerifiedAt ?? this.emailVerifiedAt,
      createdAt: createdAt ?? this.createdAt,
      updatedAt: updatedAt ?? this.updatedAt,
    );
  }

  String get profilePhotoUrl {
    if (profilePhoto != null && profilePhoto!.isNotEmpty) {
      return 'http://127.0.0.1:8000/storage/$profilePhoto';
    }
    return '';
  }

  String get initials {
    List<String> nameParts = name.split(' ');
    if (nameParts.length >= 2) {
      return '${nameParts[0][0]}${nameParts[1][0]}'.toUpperCase();
    } else if (nameParts.length == 1 && nameParts[0].isNotEmpty) {
      return nameParts[0][0].toUpperCase();
    }
    return 'D';
  }

  bool get isActive => status == 'active' || status == 'available';
  bool get isBusy => status == 'busy';
  bool get isOffline => status == 'inactive' || status == 'offline';
}