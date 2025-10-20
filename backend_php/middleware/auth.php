<?php
/**
 * Authentication Middleware - PHP Version
 * JWT token authentication and authorization
 */

require_once __DIR__ . '/../vendor/autoload.php'; // For Firebase JWT library

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * Authenticate JWT token from request headers
 * 
 * @return array User data from token
 * @throws Exception If token is invalid or missing
 */
function authenticateToken() {
    // Get authorization header
    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? null;
    
    if (!$authHeader) {
        throw new Exception('Access token is required', 401);
    }
    
    // Extract token from "Bearer <token>"
    $parts = explode(' ', $authHeader);
    
    if (count($parts) !== 2 || $parts[0] !== 'Bearer') {
        throw new Exception('Invalid token format', 401);
    }
    
    $token = $parts[1];
    
    try {
        // Get JWT secret from environment
        $jwtSecret = getenv('JWT_SECRET') ?: 'your-super-secret-jwt-key-here-change-in-production';
        
        // Verify and decode token
        $decoded = JWT::decode($token, new Key($jwtSecret, 'HS256'));
        
        // Convert to array
        $user = (array) $decoded;
        
        return $user;
        
    } catch (Exception $e) {
        error_log('JWT verification failed: ' . $e->getMessage());
        throw new Exception('Invalid or expired token', 401);
    }
}

/**
 * Require admin role
 * 
 * @param array $user User data from token
 * @return void
 * @throws Exception If user is not admin
 */
function requireAdmin($user) {
    if (!isset($user['role']) || $user['role'] !== 'admin') {
        throw new Exception('Admin access required', 403);
    }
}

/**
 * Require customer role (or admin)
 * 
 * @param array $user User data from token
 * @return void
 * @throws Exception If user is not customer or admin
 */
function requireCustomer($user) {
    if (!isset($user['role']) || !in_array($user['role'], ['customer', 'admin'])) {
        throw new Exception('Customer access required', 403);
    }
}

/**
 * Check if user owns the resource
 * 
 * @param array $user User data from token
 * @param int $resourceUserId User ID of the resource owner
 * @return bool
 */
function isOwner($user, $resourceUserId) {
    return isset($user['id']) && $user['id'] == $resourceUserId;
}

/**
 * Require owner or admin
 * 
 * @param array $user User data from token
 * @param int $resourceUserId User ID of the resource owner
 * @return void
 * @throws Exception If user is not owner or admin
 */
function requireOwnerOrAdmin($user, $resourceUserId) {
    if ($user['role'] !== 'admin' && !isOwner($user, $resourceUserId)) {
        throw new Exception('Access denied', 403);
    }
}

/**
 * Generate JWT token
 * 
 * @param array $payload Token payload (user data)
 * @param string $expiresIn Expiration time (e.g., '7d', '1h')
 * @return string JWT token
 */
function generateToken($payload, $expiresIn = '7d') {
    $jwtSecret = getenv('JWT_SECRET') ?: 'your-super-secret-jwt-key-here-change-in-production';
    
    // Convert expiration time to seconds
    $expirationSeconds = parseExpirationTime($expiresIn);
    
    // Add standard claims
    $payload['iat'] = time(); // Issued at
    $payload['exp'] = time() + $expirationSeconds; // Expiration
    
    return JWT::encode($payload, $jwtSecret, 'HS256');
}

/**
 * Parse expiration time string to seconds
 * 
 * @param string $time Time string (e.g., '7d', '24h', '60m')
 * @return int Seconds
 */
function parseExpirationTime($time) {
    $unit = substr($time, -1);
    $value = (int) substr($time, 0, -1);
    
    switch ($unit) {
        case 'd': // days
            return $value * 24 * 60 * 60;
        case 'h': // hours
            return $value * 60 * 60;
        case 'm': // minutes
            return $value * 60;
        case 's': // seconds
            return $value;
        default:
            return 7 * 24 * 60 * 60; // Default: 7 days
    }
}

