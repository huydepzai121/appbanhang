class ApiConstants {
  // ============================================
  // BACKEND SELECTION
  // ============================================
  // Toggle between Node.js and PHP backend
  // false = Node.js (port 3000)
  // true  = PHP (port 8000)
  static const bool _usePhpBackend = false;

  // ============================================
  // BACKEND URLs
  // ============================================
  // Node.js Backend (Express)
  static const String _nodeJsUrl = 'http://10.0.2.2:3000/api';

  // PHP Backend
  static const String _phpUrl = 'http://10.0.2.2:8000/api';

  // Auto-select based on toggle
  static const String baseUrl = _usePhpBackend ? _phpUrl : _nodeJsUrl;

  // ============================================
  // ALTERNATIVE URLs (uncomment as needed)
  // ============================================
  // For Android Emulator: 'http://10.0.2.2:PORT/api' (special emulator IP)
  // For iOS Simulator: 'http://localhost:PORT/api' or 'http://127.0.0.1:PORT/api'
  // For Real Device: 'http://YOUR_COMPUTER_IP:PORT/api' (e.g., 'http://192.168.1.100:3000/api')

  // Node.js alternatives:
  // static const String _nodeJsUrl = 'http://192.168.1.59:3000/api'; // Real IP
  // static const String _nodeJsUrl = 'http://localhost:3000/api'; // iOS Simulator

  // PHP alternatives:
  // static const String _phpUrl = 'http://192.168.1.59:8000/api'; // Real IP
  // static const String _phpUrl = 'http://localhost:8000/api'; // iOS Simulator
  // static const String _phpUrl = 'http://localhost/backend_php/api'; // XAMPP/Apache

  // Auth endpoints
  static const String login = '$baseUrl/auth/login';
  static const String register = '$baseUrl/auth/register';
  static const String profile = '$baseUrl/auth/profile';
  static const String changePassword = '$baseUrl/auth/change-password';
  static const String verifyToken = '$baseUrl/auth/verify';

  // Products endpoints
  static const String products = '$baseUrl/products';

  // Categories endpoints
  static const String categories = '$baseUrl/categories';

  // Cart endpoints
  static const String cart = '$baseUrl/cart';
  static const String addToCart = '$baseUrl/cart/add';
  static String cartItem(int id) => '$baseUrl/cart/$id';

  static String get baseOrigin => baseUrl.replaceFirst('/api', '');

  // Orders endpoints
  static const String orders = '$baseUrl/orders';

  // Reviews endpoints
  static const String reviews = '$baseUrl/reviews';

  // Users endpoints (Admin)
  static const String users = '$baseUrl/users';

  // Admin endpoints
  static const String adminDashboard = '$baseUrl/admin/dashboard';
  static const String adminOrders = '$baseUrl/admin/orders';
  static const String adminUsers = '$baseUrl/admin/users';

  // Headers
  static Map<String, String> get headers => {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  };

  static Map<String, String> headersWithAuth(String token) => {
    ...headers,
    'Authorization': 'Bearer $token',
  };
}
