class TripModel {
  final int id;
  final String? employeeName;
  final String? employeeId;
  final String fromLocation;
  final String toLocation;
  final String? purpose;
  final DateTime tripDate;
  final String? vehicleName;
  final int? vehicleId;
  final int? driverId;
  final String status; // pending, started, completed, cancelled
  final DateTime? startTime;
  final DateTime? endTime;
  final double? distanceKm;
  final String? notes;
  final DateTime createdAt;
  final DateTime? updatedAt;

  const TripModel({
    required this.id,
    this.employeeName,
    this.employeeId,
    required this.fromLocation,
    required this.toLocation,
    this.purpose,
    required this.tripDate,
    this.vehicleName,
    this.vehicleId,
    this.driverId,
    required this.status,
    this.startTime,
    this.endTime,
    this.distanceKm,
    this.notes,
    required this.createdAt,
    this.updatedAt,
  });

  factory TripModel.fromJson(Map<String, dynamic> json) {
    return TripModel(
      id: json['id'] is int
          ? json['id']
          : int.tryParse(json['id']?.toString() ?? '0') ?? 0,
      employeeName: json['employee_name']?.toString() ?? json['employee']?.toString(),
      employeeId: json['employee_id']?.toString(),
      fromLocation: json['from_location']?.toString() ?? json['from']?.toString() ?? '',
      toLocation: json['to_location']?.toString() ?? json['to']?.toString() ?? '',
      purpose: json['purpose']?.toString() ?? json['reason']?.toString(),
      tripDate: json['trip_date'] != null
          ? DateTime.tryParse(json['trip_date'].toString()) ?? DateTime.now()
          : DateTime.now(),
      vehicleName: json['vehicle_name']?.toString() ?? json['vehicle']?.toString(),
      vehicleId: json['vehicle_id'] is int
          ? json['vehicle_id']
          : int.tryParse(json['vehicle_id']?.toString() ?? ''),
      driverId: json['driver_id'] is int
          ? json['driver_id']
          : int.tryParse(json['driver_id']?.toString() ?? ''),
      status: json['status']?.toString().toLowerCase() ?? 'pending',
      startTime: json['start_time'] != null
          ? DateTime.tryParse(json['start_time'].toString())
          : null,
      endTime: json['end_time'] != null
          ? DateTime.tryParse(json['end_time'].toString())
          : null,
      distanceKm: json['distance_km'] != null
          ? double.tryParse(json['distance_km'].toString())
          : null,
      notes: json['notes']?.toString(),
      createdAt: json['created_at'] != null
          ? DateTime.tryParse(json['created_at'].toString()) ?? DateTime.now()
          : DateTime.now(),
      updatedAt: json['updated_at'] != null
          ? DateTime.tryParse(json['updated_at'].toString())
          : null,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'employee_name': employeeName,
      'employee_id': employeeId,
      'from_location': fromLocation,
      'to_location': toLocation,
      'purpose': purpose,
      'trip_date': tripDate.toIso8601String(),
      'vehicle_name': vehicleName,
      'vehicle_id': vehicleId,
      'driver_id': driverId,
      'status': status,
      'start_time': startTime?.toIso8601String(),
      'end_time': endTime?.toIso8601String(),
      'distance_km': distanceKm,
      'notes': notes,
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt?.toIso8601String(),
    };
  }

  TripModel copyWith({
    int? id,
    String? employeeName,
    String? employeeId,
    String? fromLocation,
    String? toLocation,
    String? purpose,
    DateTime? tripDate,
    String? vehicleName,
    int? vehicleId,
    int? driverId,
    String? status,
    DateTime? startTime,
    DateTime? endTime,
    double? distanceKm,
    String? notes,
    DateTime? createdAt,
    DateTime? updatedAt,
  }) {
    return TripModel(
      id: id ?? this.id,
      employeeName: employeeName ?? this.employeeName,
      employeeId: employeeId ?? this.employeeId,
      fromLocation: fromLocation ?? this.fromLocation,
      toLocation: toLocation ?? this.toLocation,
      purpose: purpose ?? this.purpose,
      tripDate: tripDate ?? this.tripDate,
      vehicleName: vehicleName ?? this.vehicleName,
      vehicleId: vehicleId ?? this.vehicleId,
      driverId: driverId ?? this.driverId,
      status: status ?? this.status,
      startTime: startTime ?? this.startTime,
      endTime: endTime ?? this.endTime,
      distanceKm: distanceKm ?? this.distanceKm,
      notes: notes ?? this.notes,
      createdAt: createdAt ?? this.createdAt,
      updatedAt: updatedAt ?? this.updatedAt,
    );
  }

  // Helper methods
  bool get isPending => status == 'pending';
  bool get isStarted => status == 'started' || status == 'in_progress';
  bool get isCompleted => status == 'completed';
  bool get isCancelled => status == 'cancelled';

  bool get canStart => isPending;
  bool get canComplete => isStarted;

  String get statusDisplay {
    switch (status.toLowerCase()) {
      case 'pending':
        return 'Pending';
      case 'started':
      case 'in_progress':
        return 'In Progress';
      case 'completed':
        return 'Completed';
      case 'cancelled':
        return 'Cancelled';
      default:
        return 'Unknown';
    }
  }

  String get tripDateFormatted {
    final months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    return '${months[tripDate.month - 1]} ${tripDate.day.toString().padLeft(2, '0')} ${tripDate.year}';
  }

  String get routeDisplay => '$fromLocation → $toLocation';
}
