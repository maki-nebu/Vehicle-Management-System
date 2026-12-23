class FuelRequest {
  final int id;
  final int driverId;
  final int carId;
  final double litersRequested;
  final double pricePerLiter;
  final double totalPrice;
  final double currentFuelLevel;
  final String reason;
  final String status;
  final DateTime createdAt;
  final DateTime updatedAt;
  final Car? car;

  FuelRequest({
    required this.id,
    required this.driverId,
    required this.carId,
    required this.litersRequested,
    required this.pricePerLiter,
    required this.totalPrice,
    required this.currentFuelLevel,
    required this.reason,
    required this.status,
    required this.createdAt,
    required this.updatedAt,
    this.car,
  });

  factory FuelRequest.fromJson(Map<String, dynamic> json) {
    return FuelRequest(
      id: json['id'],
      driverId: json['driver_id'],
      carId: json['car_id'],
      litersRequested: (json['liters_requested'] ?? 0).toDouble(),
      pricePerLiter: (json['price_per_liter'] ?? 0).toDouble(),
      totalPrice: (json['total_price'] ?? 0).toDouble(),
      currentFuelLevel: (json['current_fuel_level'] ?? 0).toDouble(),
      reason: json['reason'] ?? '',
      status: json['status'] ?? 'pending',
      createdAt: DateTime.parse(json['created_at']),
      updatedAt: DateTime.parse(json['updated_at']),
      car: json['car'] != null ? Car.fromJson(json['car']) : null,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'driver_id': driverId,
      'car_id': carId,
      'liters_requested': litersRequested,
      'price_per_liter': pricePerLiter,
      'total_price': totalPrice,
      'current_fuel_level': currentFuelLevel,
      'reason': reason,
      'status': status,
      'created_at': createdAt.toIso8601String(),
      'updated_at': updatedAt.toIso8601String(),
      'car': car?.toJson(),
    };
  }

  bool get isPending => status == 'pending';
  bool get isApproved => status == 'approved';
  bool get isRejected => status == 'rejected';
  bool get isCompleted => status == 'completed';

  String get statusDisplayName {
    switch (status) {
      case 'pending':
        return 'Pending Approval';
      case 'approved':
        return 'Approved';
      case 'rejected':
        return 'Rejected';
      case 'completed':
        return 'Completed';
      default:
        return 'Unknown';
    }
  }

  String get formattedTotalPrice {
    return '${totalPrice.toStringAsFixed(2)} ETB';
  }

  String get formattedLiters {
    return '${litersRequested.toStringAsFixed(1)}L';
  }

  String get formattedPricePerLiter {
    return '${pricePerLiter.toStringAsFixed(2)} ETB/L';
  }

  String get formattedFuelLevel {
    return '${currentFuelLevel.toStringAsFixed(0)}%';
  }

  String get vehicleInfo {
    return car != null ? '${car!.name} (${car!.plateNumber})' : 'Vehicle #$carId';
  }
}

// Import from job_model.dart
class Car {
  final int id;
  final String name;
  final String plateNumber;
  final String? model;
  final String? color;
  final String status;

  Car({
    required this.id,
    required this.name,
    required this.plateNumber,
    this.model,
    this.color,
    required this.status,
  });

  factory Car.fromJson(Map<String, dynamic> json) {
    return Car(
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

  String get displayName => '$name ($plateNumber)';
  bool get isAvailable => status == 'available';
  bool get isInUse => status == 'in_use';
  bool get isMaintenance => status == 'maintenance';
}