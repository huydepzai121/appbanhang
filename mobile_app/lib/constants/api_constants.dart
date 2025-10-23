class ApiConstants {
  // ============================================
  // BACKEND SELECTION
  // ============================================
  // Toggle between Node.js and PHP backend
  // false = Node.js (port 3000)
  // true  = PHP (port 8000)
  static const bool _usePhpBackend = false;

  // ============================================
  // DEVICE TYPE SELECTION
  // ============================================
  // Toggle between Emulator and Real Device
  // false = Emulator (10.0.2.2)
  // true  = Real Device (use computer's IP)
  static const bool _useRealDevice = false;  // ← ĐỔI THÀNH true ĐỂ DÙNG THIẾT BỊ THẬT

  // ============================================
  // BACKEND URLs
  // ============================================
  // Computer's IP address (for real device)
  static const String _computerIp = '192.168.11.104';  // ← THAY ĐỔI IP NÀY BẰNG IP MÁY TÍNH CỦA BẠN

  // Node.js Backend URLs
  static const String _nodeJsUrlEmulator = 'http://localhost:3000/api';  // Dùng với adb reverse
  static const String _nodeJsUrlRealDevice = 'http://$_computerIp:3000/api';
  static const String _nodeJsUrl = _useRealDevice ? _nodeJsUrlRealDevice : _nodeJsUrlEmulator;

  // PHP Backend URLs
  static const String _phpUrlEmulator = 'http://10.0.2.2:8000/api';
  static const String _phpUrlRealDevice = 'http://$_computerIp:8000/api';
  static const String _phpUrl = _useRealDevice ? _phpUrlRealDevice : _phpUrlEmulator;

  // Auto-select based on toggle
  static const String baseUrl = _usePhpBackend ? _phpUrl : _nodeJsUrl;

  // ============================================
  // HƯỚNG DẪN SỬ DỤNG
  // ============================================
  //
  // 1. DÙNG EMULATOR (Android/iOS Simulator):
  //    - Đổi: _useRealDevice = false
  //    - App sẽ dùng: http://10.0.2.2:3000/api
  //
  // 2. DÙNG THIẾT BỊ THẬT (Real Device):
  //    - Đổi: _useRealDevice = true
  //    - Cập nhật _computerIp với IP máy tính (dùng lệnh: ipconfig)
  //    - App sẽ dùng: http://192.168.11.104:3000/api
  //    - Đảm bảo điện thoại và máy tính cùng mạng WiFi!
  //
  // 3. CHUYỂN BACKEND:
  //    - Node.js: _usePhpBackend = false
  //    - PHP: _usePhpBackend = true
  //
  // 4. LẤY IP MÁY TÍNH:
  //    - Windows: Mở CMD → gõ: ipconfig
  //    - Mac/Linux: Mở Terminal → gõ: ifconfig
  //    - Tìm "IPv4 Address" hoặc "inet"
  //    - Ví dụ: 192.168.11.104
  //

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
