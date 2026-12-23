class UserModel {
  final int id;
  final String name;
  final String email;
  final String? phone;
  final String? phoneNumbers; // longtext field from DB
  final String? licenseNumber;
  final String? licenseCategory;
  final int? licenseStage;
  final String? gender;
  final String? companyName;
  final String? profilePhoto;
  final bool available;
  final int? assignedCarId;
  final String? token;

  const UserModel({
    required this.id,
    required this.name,
    required this.email,
    this.phone,
    this.phoneNumbers,
    this.licenseNumber,
    this.licenseCategory,
    this.licenseStage,
    this.gender,
    this.companyName,
    this.profilePhoto,
    this.available = true,
    this.assignedCarId,
    this.token,
  });

  factory UserModel.fromJson(Map<String, dynamic> json, {String? token}) {
    // Handle nested 'user' or 'driver' object if returned inside API response
    final userData = json.containsKey('user') && json['user'] is Map<String, dynamic>
        ? json['user'] as Map<String, dynamic>
        : json.containsKey('driver') && json['driver'] is Map<String, dynamic>
            ? json['driver'] as Map<String, dynamic>
            : json;

    return UserModel(
      id: userData['id'] is int
          ? userData['id']
          : int.tryParse(userData['id']?.toString() ?? '0') ?? 0,
      name: userData['name']?.toString() ?? 'Driver',
      email: userData['email']?.toString() ?? '',
      phone: userData['phone']?.toString(),
      phoneNumbers: userData['phone_numbers']?.toString(),
      licenseNumber: userData['license_number']?.toString(),
      licenseCategory: userData['license_category']?.toString(),
      licenseStage: userData['license_stage'] is int 
          ? userData['license_stage'] 
          : int.tryParse(userData['license_stage']?.toString() ?? '1'),
      gender: userData['gender']?.toString(),
      companyName: userData['company_name']?.toString(),
      profilePhoto: userData['profile_photo']?.toString(),
      available: userData['available'] == 1 || userData['available'] == true || userData['available'] == '1',
      assignedCarId: userData['assigned_car_id'] is int
          ? userData['assigned_car_id']
          : int.tryParse(userData['assigned_car_id']?.toString() ?? ''),
      token: token ?? json['token']?.toString() ?? json['access_token']?.toString(),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'phone': phone,
      'phone_numbers': phoneNumbers,
      'license_number': licenseNumber,
      'license_category': licenseCategory,
      'license_stage': licenseStage,
      'gender': gender,
      'company_name': companyName,
      'profile_photo': profilePhoto,
      'available': available ? 1 : 0,
      'assigned_car_id': assignedCarId,
      'token': token,
    };
  }

  UserModel copyWith({
    int? id,
    String? name,
    String? email,
    String? phone,
    String? phoneNumbers,
    String? licenseNumber,
    String? licenseCategory,
    int? licenseStage,
    String? gender,
    String? companyName,
    String? profilePhoto,
    bool? available,
    int? assignedCarId,
    String? token,
  }) {
    return UserModel(
      id: id ?? this.id,
      name: name ?? this.name,
      email: email ?? this.email,
      phone: phone ?? this.phone,
      phoneNumbers: phoneNumbers ?? this.phoneNumbers,
      licenseNumber: licenseNumber ?? this.licenseNumber,
      licenseCategory: licenseCategory ?? this.licenseCategory,
      licenseStage: licenseStage ?? this.licenseStage,
      gender: gender ?? this.gender,
      companyName: companyName ?? this.companyName,
      profilePhoto: profilePhoto ?? this.profilePhoto,
      available: available ?? this.available,
      assignedCarId: assignedCarId ?? this.assignedCarId,
      token: token ?? this.token,
    );
  }

  // Helper to get display phone number
  String get displayPhone => phone ?? phoneNumbers ?? 'N/A';
  
  // Helper to check if driver has assigned car
  bool get hasAssignedCar => assignedCarId != null && assignedCarId! > 0;
  
  // Helper for vehicle display
  String get vehicleDisplay => hasAssignedCar ? 'Car #$assignedCarId' : 'No Vehicle';
  
  // Helper to get full profile photo URL
  String? get profilePhotoUrl {
    if (profilePhoto == null || profilePhoto!.isEmpty) {
      // Generate a placeholder avatar from name using UI Avatars service
      return 'https://ui-avatars.com/api/?name=${Uri.encodeComponent(name)}&background=4C3E9F&color=fff&bold=true&size=200';
    }
    
    // Return the URL as-is (backend now returns full URLs)
    return profilePhoto;
  }
}
