import 'job_model.dart';

class DashboardData {
  final int assignedTrips;
  final int completedTrips;
  final int pendingFuel;
  final int totalTrips;
  final int safetyScore;
  final List<Job> pendingJobs;
  final List<Vehicle> cars;

  DashboardData({
    required this.assignedTrips,
    required this.completedTrips,
    required this.pendingFuel,
    required this.totalTrips,
    required this.safetyScore,
    required this.pendingJobs,
    required this.cars,
  });

  factory DashboardData.fromJson(Map<String, dynamic> json) {
    return DashboardData(
      assignedTrips: json['assigned_trips'] ?? 0,
      completedTrips: json['completed_trips'] ?? 0,
      pendingFuel: json['pending_fuel'] ?? 0,
      totalTrips: json['total_trips'] ?? 0,
      safetyScore: json['safety_score'] ?? 0,
      pendingJobs: (json['pending_jobs'] as List<dynamic>?)
          ?.map((job) => Job.fromJson(job))
          .toList() ?? [],
      cars: (json['cars'] as List<dynamic>?)
          ?.map((car) => Vehicle.fromJson(car))
          .toList() ?? [],
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'assigned_trips': assignedTrips,
      'completed_trips': completedTrips,
      'pending_fuel': pendingFuel,
      'total_trips': totalTrips,
      'safety_score': safetyScore,
      'pending_jobs': pendingJobs.map((job) => job.toJson()).toList(),
      'cars': cars.map((car) => car.toJson()).toList(),
    };
  }

  double get completionRate {
    if (totalTrips == 0) return 0.0;
    return (completedTrips / totalTrips) * 100;
  }

  String get safetyScoreLabel {
    if (safetyScore >= 90) return 'Excellent';
    if (safetyScore >= 80) return 'Good';
    if (safetyScore >= 70) return 'Average';
    if (safetyScore >= 60) return 'Below Average';
    return 'Needs Improvement';
  }

  String get completionRateLabel {
    final rate = completionRate;
    if (rate >= 90) return 'Outstanding';
    if (rate >= 80) return 'Great';
    if (rate >= 70) return 'Good';
    if (rate >= 60) return 'Fair';
    return 'Needs Focus';
  }

  DashboardStats get stats {
    return DashboardStats(
      totalJobs: totalTrips,
      completedJobs: completedTrips,
      pendingJobs: assignedTrips,
      pendingFuelRequests: pendingFuel,
      safetyScore: safetyScore,
      completionRate: completionRate,
    );
  }
}

class DashboardStats {
  final int totalJobs;
  final int completedJobs;
  final int pendingJobs;
  final int pendingFuelRequests;
  final int safetyScore;
  final double completionRate;

  DashboardStats({
    required this.totalJobs,
    required this.completedJobs,
    required this.pendingJobs,
    required this.pendingFuelRequests,
    required this.safetyScore,
    required this.completionRate,
  });

  List<StatItem> get statItems {
    return [
      StatItem(
        title: 'Assigned Trips',
        value: pendingJobs.toString(),
        icon: 'assignment',
        color: 'primary',
        subtitle: 'Ready to start',
      ),
      StatItem(
        title: 'Completed',
        value: completedJobs.toString(),
        icon: 'check_circle',
        color: 'success',
        subtitle: 'Finished trips',
      ),
      StatItem(
        title: 'Fuel Requests',
        value: pendingFuelRequests.toString(),
        icon: 'local_gas_station',
        color: 'warning',
        subtitle: 'Pending approval',
      ),
      StatItem(
        title: 'Safety Score',
        value: '$safetyScore%',
        icon: 'shield',
        color: safetyScore >= 90 ? 'success' : (safetyScore >= 70 ? 'warning' : 'error'),
        subtitle: _getSafetyScoreLabel(safetyScore),
      ),
    ];
  }

  String _getSafetyScoreLabel(int score) {
    if (score >= 90) return 'Excellent';
    if (score >= 80) return 'Good';
    if (score >= 70) return 'Average';
    if (score >= 60) return 'Below Average';
    return 'Needs Improvement';
  }
}

class StatItem {
  final String title;
  final String value;
  final String icon;
  final String color;
  final String subtitle;

  StatItem({
    required this.title,
    required this.value,
    required this.icon,
    required this.color,
    required this.subtitle,
  });
}