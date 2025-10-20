<?php
/**
 * Main Entry Point - PHP Backend
 * Routes all API requests to appropriate handlers
 */

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Enable CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=UTF-8');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Get request path
$requestUri = $_SERVER['REQUEST_URI'];
$scriptName = dirname($_SERVER['SCRIPT_NAME']);
$path = str_replace($scriptName, '', $requestUri);
$path = parse_url($path, PHP_URL_PATH);

// Route to appropriate handler
try {
    if (strpos($path, '/api/auth') === 0) {
        require_once __DIR__ . '/routes/auth.php';
    }
    elseif (strpos($path, '/api/users') === 0) {
        require_once __DIR__ . '/routes/users.php';
    }
    elseif (strpos($path, '/api/categories') === 0) {
        require_once __DIR__ . '/routes/categories.php';
    }
    elseif (strpos($path, '/api/products') === 0) {
        require_once __DIR__ . '/routes/products.php';
    }
    elseif (strpos($path, '/api/cart') === 0) {
        require_once __DIR__ . '/routes/cart.php';
    }
    elseif (strpos($path, '/api/orders') === 0) {
        require_once __DIR__ . '/routes/orders.php';
    }
    elseif (strpos($path, '/api/reviews') === 0) {
        require_once __DIR__ . '/routes/reviews.php';
    }
    elseif (strpos($path, '/api/admin') === 0) {
        require_once __DIR__ . '/routes/admin.php';
    }
    elseif ($path === '/' || $path === '/api' || $path === '/api/') {
        // API root - show welcome message
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Phone Store API - PHP Version',
            'version' => '1.0.0',
            'endpoints' => [
                'auth' => '/api/auth',
                'users' => '/api/users',
                'categories' => '/api/categories',
                'products' => '/api/products',
                'cart' => '/api/cart',
                'orders' => '/api/orders',
                'reviews' => '/api/reviews',
                'admin' => '/api/admin'
            ],
            'documentation' => '/docs/API_DOCUMENTATION.md'
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
    else {
        // 404 Not Found
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Endpoint not found',
            'path' => $path
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
    
} catch (Exception $e) {
    // Global error handler
    error_log('Global error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Internal server error',
        'error' => $e->getMessage()
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}

