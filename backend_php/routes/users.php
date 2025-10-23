<?php
/**
 * Users Routes - PHP Version
 * Converted from Node.js Express to PHP
 * Requires: PDO, JWT authentication middleware
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../utils/helpers.php';

// Get database connection
$db = Database::getInstance()->getConnection();

// Get request method and path
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove base path if exists (e.g., /api/users)
$basePath = '/api/users';
$route = str_replace($basePath, '', $path);

// Route handling
try {
    // Apply authentication middleware for all routes
    $user = authenticateToken();
    
    // Require admin role for all routes
    requireAdmin($user);
    
    // Route: GET /api/users - Get all users (Admin only)
    if ($method === 'GET' && $route === '') {
        getAllUsers($db);
    }
    // Route: GET /api/users/:id - Get user by ID (Admin only)
    elseif ($method === 'GET' && preg_match('/^\/(\d+)$/', $route, $matches)) {
        $userId = $matches[1];
        getUserById($db, $userId);
    }
    // Route not found
    else {
        errorResponse('Route not found', 404);
    }
    
} catch (Exception $e) {
    error_log('Route error: ' . $e->getMessage());
    errorResponse($e->getMessage(), $e->getCode() ?: 500);
}

/**
 * Get all users
 * 
 * @param PDO $db Database connection
 * @return void
 */
function getAllUsers($db) {
    try {
        // Get users with order statistics
        $stmt = $db->prepare("
            SELECT
                u.id,
                u.name,
                u.email,
                u.phone,
                u.address,
                u.role,
                u.avatar,
                u.created_at,
                u.updated_at,
                COUNT(DISTINCT o.id) as total_orders,
                COALESCE(SUM(CASE WHEN o.status != 'cancelled' THEN o.final_amount ELSE 0 END), 0) as total_spent
            FROM users u
            LEFT JOIN orders o ON u.id = o.user_id
            GROUP BY u.id, u.name, u.email, u.phone, u.address, u.role, u.avatar, u.created_at, u.updated_at
            ORDER BY u.created_at DESC
        ");

        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        successResponse($users, 'Users retrieved successfully');

    } catch (PDOException $e) {
        error_log('Get users error: ' . $e->getMessage());
        errorResponse('Failed to get users', 500);
    }
}

/**
 * Get user by ID
 * 
 * @param PDO $db Database connection
 * @param int $userId User ID
 * @return void
 */
function getUserById($db, $userId) {
    try {
        $stmt = $db->prepare("
            SELECT id, name, email, phone, address, role, avatar, created_at, updated_at
            FROM users
            WHERE id = ?
        ");
        
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            errorResponse('User not found', 404);
            return;
        }
        
        successResponse($user, 'User retrieved successfully');
        
    } catch (PDOException $e) {
        error_log('Get user error: ' . $e->getMessage());
        errorResponse('Failed to get user', 500);
    }
}

