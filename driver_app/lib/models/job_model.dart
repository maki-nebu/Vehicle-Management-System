class Job {
  final int id;
  final String uniqueJobId;
  final String jobType; // 'vehicle' or 'employee'
  final String? purpose;
  final String? destination;
  final String? passengerName;
  final int? employeeId;
  final int? vehicleId;
  final int? driverId;
  final String status;
  final String? tripStatus;
  final DateTime? startAt;
  final DateTime? endAt;
  final DateTime? tripStartTime;
  final DateTime? tripEndTime;
  final DateTime createdAt;
  final DateTime updatedAt;
  final Vehicle? vehicle;
  final Employee? employee;
  final DepartmentHead? departmentHead;

  Job({
    required this.id,
    required this.uniqueJobId,
    required this.jobType,
    this.purpose,
    this.destination,
    this.passengerName,
    this.employeeId,
    this.vehicleId,
    this.driverId,
    required this.status,
    this.tripStatus,
    this.startAt,
    this.endAt,
    this.tripStartTime,
    this.tripEndTime,
    required this.createdAt,
    required this.updatedAt,
    this.vehicle,
    this.employee,
    this.departmentHead,
  });

  factory Job.fromJson(Map<String, dynamic> json) {
    return Job(
      id: json['id'],
      uniqueJobId: json['unique_job_id'] ?? 'job_${json['id']}',
      jobType: json['job_type'] ?? 'vehicle',
      purpose: json['purpose'],
      destination: json['destination'],
      passengerName: json['passenger_name'],
      employeeId: json['employee_id'],
      vehicleId: json['vehicle_id'],
      driverId: json['driver_id'],
      status: json['status'] ?? 'pending',
      tripStatus: json['trip_status'],
      startAt: json['start_at'] != null ? DateTime.parse(json['start_at']) : null,
      endAt: json['end_at'] != null ? DateTime.parse(json['end_at']) : null,
      tripStartTime: json['trip_start_time'] != null 
          ? DateTime.parse(json['trip_start_time']) : null,
      tripEndTime: json['trip_end_time'] != null 
          ? DateTime.parse(json['trip_end_time']) : null,
      createdAt: DateTime.parse(json['created_at']),
      updatedAt: DateTime.parse(json['updated_at']),
      vehicle: json['vehicle'] != null ? Vehicle.fromJson(json['vehicle']) : null,
      employee: json['employee'] != null ? Employee.fromJson(json['employee']) : null,
      departmentHead: json['department_head'] != null 
          ? DepartmentHead.fromJson(json['department_head']) : null,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'unique_job_id': uniqueJobId,
      'job_type': jobType,
      'purpose': purpose,
      'destination': destination,
      'passenger_name': passengerName,
      'employee_id': employeeId,
      'vehicle_id': vehicleId,
      'driver_id': driverId,
      'status': status,
      'trip_status': tripStatus,
      'start_at': startAt?.toIso8601String(),
      'end_at': endAt?.toIso8601String(),
      'trip_start_time': tripStartTime?.toIso8601String(),
      'trip_end_time': tripEndTime?.toIso8601String(),
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt.toIso8601String(),
      'vehicle': vehicle?.toJson(),
      'employee': employee?.toJson(),
      'department_head': departmentHead?.toJson(),
    };
  }

  String get displayTitle {
    if (jobType == 'employee' && employee != null) {
      return 'Employee Trip - ${employee!.name}';
    } else if (jobType == 'vehicle' && purpose != null) {
      return purpose!;
    }
    return 'Trip #$id';
  }

  String get displayDescription {
    List<String> details = [];
    
    if (destination != null && destination!.isNotEmpty) {
      details.add('To: $destination');
    }
    
    if (passengerName != null && passengerName!.isNotEmpty) {
      details.add('Passenger: $passengerName');
    }
    
    if (vehicle != null) {
      details.add('Vehicle: ${vehicle!.name}');
    }
    
    return details.join(' • ');
  }

  String get formattedDuration {
    if (startAt == null || endAt == null) return 'Not scheduled';
    
    final duration = endAt!.difference(startAt!);
    if (duration.inDays > 0) {
      return '${duration.inDays}d ${duration.inHours % 24}h';
    } else if (duration.inHours > 0) {
      return '${duration.inHours}h ${duration.inMinutes % 60}m';
    } else {
      return '${duration.inMinutes}m';
    }
  }

  bool get isApproved => status == 'approved';
  bool get isPending => status == 'pending';
  bool get isCompleted => status == 'completed';
  bool get isRejected => status == 'rejected';
  
  bool get canStart => isApproved && (tripStatus == null || tripStatus == 'not_started');
  bool get isInProgress => tripStatus == 'started';
  bool get isFinished => tripStatus == 'finished';
  
  JobStatusInfo get statusInfo {
    if (isFinished) {
      return JobStatusInfo('Completed', 'The trip has been completed', 'success');
    } else if (isInProgress) {
      return JobStatusInfo('In Progress', 'Trip is currently active', 'info');
    } else if (canStart) {
      return JobStatusInfo('Ready to Start', 'Tap to begin this trip', 'primary');
    } else if (isPending) {
      return JobStatusInfo('Pending', 'Waiting for approval', 'warning');
    } else if (isRejected) {
      return JobStatusInfo('Rejected', 'This request was rejected', 'error');
    } else {
      return JobStatusInfo('Unknown', 'Status not recognized', 'neutral');
    }
  }
}

class JobStatusInfo {
  final String label;
  final String description;
  final String type;

  JobStatusInfo(this.label, this.description, this.type);
}

class Vehicle {
  final int id;
  final String name;
  final String plateNumber;
  final String? model;
  final String? color;
  final String status;

  Vehicle({
    required this.id,
    required this.name,
    required this.plateNumber,
    this.model,
    this.color,
    required this.status,
  });

  factory Vehicle.fromJson(Map<String, dynamic> json) {
    return Vehicle(
      id: json['id'],
      name: json['name'] ?? '',
      plateNumber: json['plate_number'] ?? '',
      model: json['model'],
      color: json['color'],
      status: json['status'] ?? 'available',
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'plate_number': plateNumber,
      'model': model,
      'color': color,
      'status': status,
    };
  }
}

class Employee {
  final int id;
  final String name;
  final String email;
  final String? phone;
  final String? department;

  Employee({
    required this.id,
    required this.name,
    required this.email,
    this.phone,
    this.department,
  });

  factory Employee.fromJson(Map<String, dynamic> json) {
    return Employee(
      id: json['id'],
      name: json['name'] ?? '',
      email: json['email'] ?? '',
      phone: json['phone'],
      department: json['department'],
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'phone': phone,
      'department': department,
    };
  }
}

class DepartmentHead {
  final int id;
  final String name;
  final String email;
  final String? phone;
  final String? department;

  DepartmentHead({
    required this.id,
    required this.name,
    required this.email,
    this.phone,
    this.department,
  });

  factory DepartmentHead.fromJson(Map<String, dynamic> json) {
    return DepartmentHead(
      id: json['id'],
      name: json['name'] ?? '',
      email: json['email'] ?? '',
      phone: json['phone'],
      department: json['department'],
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'phone': phone,
      'department': department,
    };
  }
}