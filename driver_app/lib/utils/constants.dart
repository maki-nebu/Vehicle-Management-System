class AppConstants {
  // API Configuration - UPDATE THIS FOR PRODUCTION
  // For development: use 'http://10.0.2.2:8000' for Android emulator
  // For production: use your actual server URL like 'https://your-domain.com'
  static const String baseUrl = 'http://10.0.2.2:8000'; // Android emulator localhost
  // Alternative for physical device on same network: 'http://YOUR_COMPUTER_IP:8000'
  static const String apiUrl = '$baseUrl/api';
  
  // API Endpoints
  static const String loginEndpoint = '$apiUrl/driver/login';
  static const String dashboardEndpoint = '$apiUrl/driver/dashboard';
  static const String profileEndpoint = '$apiUrl/driver/profile';
  static const String updateLocationEndpoint = '$apiUrl/driver/location';
  static const String fuelRequestsEndpoint = '$apiUrl/driver/fuel-requests';
  static const String complaintsEndpoint = '$apiUrl/driver/complaints';
  static const String tripsEndpoint = '$apiUrl/driver/trips';
  static const String reportsEndpoint = '$apiUrl/driver/reports';
  static const String logoutEndpoint = '$apiUrl/driver/logout';
  
  // Storage Keys
  static const String authTokenKey = 'auth_token';
  static const String userDataKey = 'user_data';
  static const String isLoggedInKey = 'is_logged_in';
  
  // App Info
  static const String appName = 'VMS Driver';
  static const String appVersion = '1.0.0';
  
  // Default Values
  static const Duration apiTimeout = Duration(seconds: 30);
  static const Duration locationUpdateInterval = Duration(seconds: 30);
  static const int maxRetryAttempts = 3;
}

class AppStrings {
  // General
  static const String appTitle = 'VMS Driver';
  static const String loading = 'Loading...';
  static const String error = 'Error';
  static const String success = 'Success';
  static const String cancel = 'Cancel';
  static const String confirm = 'Confirm';
  static const String retry = 'Retry';
  static const String ok = 'OK';
  
  // Authentication
  static const String login = 'Login';
  static const String logout = 'Logout';
  static const String email = 'Email';
  static const String password = 'Password';
  static const String loginButton = 'Sign In';
  static const String loggingIn = 'Signing in...';
  static const String invalidCredentials = 'Invalid email or password';
  static const String loginSuccess = 'Login successful';
  static const String logoutConfirm = 'Are you sure you want to logout?';
  
  // Dashboard
  static const String dashboard = 'Dashboard';
  static const String welcome = 'Welcome back';
  static const String assignedTrips = 'Assigned Trips';
  static const String completedTrips = 'Completed Trips';
  static const String pendingFuel = 'Pending Fuel';
  static const String safetyScore = 'Safety Score';
  static const String pendingJobs = 'Pending Jobs';
  static const String noJobsAvailable = 'No jobs available';
  static const String refreshing = 'Refreshing...';
  
  // Jobs
  static const String startJob = 'Start Job';
  static const String stopJob = 'Stop Job';
  static const String jobStarted = 'Job started successfully';
  static const String jobStopped = 'Job completed successfully';
  static const String jobInProgress = 'In Progress';
  static const String jobCompleted = 'Completed';
  
  // Profile
  static const String profile = 'Profile';
  static const String editProfile = 'Edit Profile';
  static const String name = 'Name';
  static const String phone = 'Phone';
  static const String updateProfile = 'Update Profile';
  static const String profileUpdated = 'Profile updated successfully';
  
  // Fuel Requests
  static const String fuelRequests = 'Fuel Requests';
  static const String newFuelRequest = 'New Fuel Request';
  static const String litersRequested = 'Liters Requested';
  static const String pricePerLiter = 'Price per Liter';
  static const String currentFuelLevel = 'Current Fuel Level';
  static const String reason = 'Reason';
  static const String submitRequest = 'Submit Request';
  static const String fuelRequestSubmitted = 'Fuel request submitted successfully';
  
  // Complaints
  static const String complaints = 'Complaints';
  static const String newComplaint = 'New Complaint';
  static const String complaintTitle = 'Title';
  static const String complaintDescription = 'Description';
  static const String submitComplaint = 'Submit Complaint';
  static const String complaintSubmitted = 'Complaint submitted successfully';
  
  // Settings
  static const String settings = 'Settings';
  static const String notifications = 'Notifications';
  static const String locationServices = 'Location Services';
  static const String about = 'About';
  static const String version = 'Version';
  
  // Errors
  static const String networkError = 'Network connection error';
  static const String serverError = 'Server error occurred';
  static const String unknownError = 'An unknown error occurred';
  static const String noInternetConnection = 'No internet connection';
  static const String requestTimeout = 'Request timeout';
  static const String locationPermissionDenied = 'Location permission denied';
  static const String locationServiceDisabled = 'Location service is disabled';
}