<?php
/**
 * Authentication Routes - PHP Version
 * Register, Login, Profile management
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../utils/helpers.php';

// Enable CORS
enableCORS();

// Get database connection
$db = Database::getInstance()->getConnection();

// Get request method and path
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove base path
$basePath = '/api/auth';
$route = str_replace($basePath, '', $path);

try {
    // Route: POST /api/auth/register
    if ($method === 'POST' && $route === '/register') {
        register($db);
    }
    // Route: POST /api/auth/login
    elseif ($method === 'POST' && $route === '/login') {
        login($db);
    }
    // Route: GET /api/auth/profile
    elseif ($method === 'GET' && $route === '/profile') {
        $user = authenticateToken();
        getProfile($db, $user);
    }
    // Route: PUT /api/auth/profile
    elseif ($method === 'PUT' && $route === '/profile') {
        $user = authenticateToken();
        updateProfile($db, $user);
    }
    // Route: PUT /api/auth/change-password
    elseif ($method === 'PUT' && $route === '/change-password') {
        $user = authenticateToken();
        changePassword($db, $user);
    }
    // Route: GET /api/auth/verify
    elseif ($method === 'GET' && $route === '/verify') {
        $user = authenticateToken();
        successResponse(['user' => $user], 'Token is valid');
    }
    else {
        errorResponse('Route not found', 404);
    }
    
} catch (Exception $e) {
    error_log('Auth route error: ' . $e->getMessage());
    errorResponse($e->getMessage(), $e->getCode() ?: 500);
}

/**
 * Register new user
 */
function register($db) {
    try {
        $body = getRequestBody();
        
        $name = sanitizeString($body['name'] ?? '');
        $email = sanitizeString($body['email'] ?? '');
        $password = $body['password'] ?? '';
        $phone = sanitizeString($body['phone'] ?? '');
        $address = sanitizeString($body['address'] ?? '');
        
        // Validation
        $errors = [];
        
        if (strlen($name) < 2) {
            $errors[] = ['field' => 'name', 'message' => 'Name must be at least 2 characters'];
        }
        
        if (!isValidEmail($email)) {
            $errors[] = ['field' => 'email', 'message' => 'Please provide a valid email'];
        }
        
        if (strlen($password) < 6) {
            $errors[] = ['field' => 'password', 'message' => 'Password must be at least 6 characters'];
        }
        
        if ($phone && !isValidPhone($phone)) {
            $errors[] = ['field' => 'phone', 'message' => 'Please provide a valid Vietnamese phone number'];
        }
        
        if (!empty($errors)) {
            errorResponse('Validation failed', 400, $errors);
            return;
        }
        
        // Check if user already exists
        $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            errorResponse('Email already registered', 409);
            return;
        }
        
        // Hash password
        $hashedPassword = hashPassword($password);
        
        // Insert new user
        $stmt = $db->prepare("
            INSERT INTO users (name, email, password, phone, address, role) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $email, $hashedPassword, $phone ?: null, $address ?: null, 'customer']);
        
        $userId = $db->lastInsertId();
        
        // Get created user
        $stmt = $db->prepare("
            SELECT id, name, email, phone, address, role, created_at 
            FROM users 
            WHERE id = ?
        ");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Generate token
        $token = generateToken([
            'id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role']
        ]);
        
        successResponse([
            'user' => sanitizeUser($user),
            'token' => $token
        ], 'User registered successfully', 201);
        
    } catch (PDOException $e) {
        error_log('Register error: ' . $e->getMessage());
        errorResponse('Registration failed', 500);
    }
}

/**
 * Login user
 */
function login($db) {
    try {
        $body = getRequestBody();
        error_log('Login request body: ' . json_encode($body));

        $email = sanitizeString($body['email'] ?? '');
        $password = $body['password'] ?? '';

        error_log("Login attempt - Email: $email, Password length: " . strlen($password));

        // Validation
        if (!isValidEmail($email)) {
            error_log("Invalid email: $email");
            errorResponse('Please provide a valid email', 400);
            return;
        }
        
        if (empty($password)) {
            errorResponse('Password is required', 400);
            return;
        }
        
        // Find user by email
        $stmt = $db->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            errorResponse('Invalid email or password', 401);
            return;
        }
        
        // Check password
        if (!verifyPassword($password, $user['password'])) {
            errorResponse('Invalid email or password', 401);
            return;
        }
        
        // Generate token
        $token = generateToken([
            'id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role']
        ]);
        
        successResponse([
            'user' => sanitizeUser($user),
            'token' => $token
        ], 'Login successful');
        
    } catch (PDOException $e) {
        error_log('Login error: ' . $e->getMessage());
        errorResponse('Login failed', 500);
    }
}

/**
 * Get current user profile
 */
function getProfile($db, $user) {
    try {
        $stmt = $db->prepare("
            SELECT id, name, email, phone, address, role, avatar, created_at 
            FROM users 
            WHERE id = ?
        ");
        $stmt->execute([$user['id']]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$userData) {
            errorResponse('User not found', 404);
            return;
        }
        
        successResponse(sanitizeUser($userData), 'Profile retrieved successfully');
        
    } catch (PDOException $e) {
        error_log('Get profile error: ' . $e->getMessage());
        errorResponse('Failed to get profile', 500);
    }
}

/**
 * Update user profile
 */
function updateProfile($db, $user) {
    try {
        $body = getRequestBody();
        
        $name = sanitizeString($body['name'] ?? '');
        $phone = sanitizeString($body['phone'] ?? '');
        $address = sanitizeString($body['address'] ?? '');
        
        // Validation
        $errors = [];
        
        if ($name && strlen($name) < 2) {
            $errors[] = ['field' => 'name', 'message' => 'Name must be at least 2 characters'];
        }
        
        if ($phone && !isValidPhone($phone)) {
            $errors[] = ['field' => 'phone', 'message' => 'Please provide a valid Vietnamese phone number'];
        }
        
        if (!empty($errors)) {
            errorResponse('Validation failed', 400, $errors);
            return;
        }
        
        $userId = $user['id'];
        
        // Update user profile
        $stmt = $db->prepare("
            UPDATE users 
            SET name = COALESCE(NULLIF(?, ''), name), 
                phone = COALESCE(NULLIF(?, ''), phone), 
                address = COALESCE(NULLIF(?, ''), address), 
                updated_at = CURRENT_TIMESTAMP 
            WHERE id = ?
        ");
        $stmt->execute([$name, $phone, $address, $userId]);
        
        // Get updated user
        $stmt = $db->prepare("
            SELECT id, name, email, phone, address, role, avatar, created_at, updated_at 
            FROM users 
            WHERE id = ?
        ");
        $stmt->execute([$userId]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);
        
        successResponse(sanitizeUser($userData), 'Profile updated successfully');
        
    } catch (PDOException $e) {
        error_log('Update profile error: ' . $e->getMessage());
        errorResponse('Failed to update profile', 500);
    }
}

/**
 * Change password
 */
function changePassword($db, $user) {
    try {
        $body = getRequestBody();
        
        $currentPassword = $body['currentPassword'] ?? '';
        $newPassword = $body['newPassword'] ?? '';
        
        // Validation
        if (empty($currentPassword)) {
            errorResponse('Current password is required', 400);
            return;
        }
        
        if (strlen($newPassword) < 6) {
            errorResponse('New password must be at least 6 characters', 400);
            return;
        }
        
        $userId = $user['id'];
        
        // Get current user with password
        $stmt = $db->prepare('SELECT password FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$userData) {
            errorResponse('User not found', 404);
            return;
        }
        
        // Verify current password
        if (!verifyPassword($currentPassword, $userData['password'])) {
            errorResponse('Current password is incorrect', 400);
            return;
        }
        
        // Hash new password
        $hashedNewPassword = hashPassword($newPassword);
        
        // Update password
        $stmt = $db->prepare("
            UPDATE users 
            SET password = ?, updated_at = CURRENT_TIMESTAMP 
            WHERE id = ?
        ");
        $stmt->execute([$hashedNewPassword, $userId]);
        
        successResponse(null, 'Password changed successfully');
        
    } catch (PDOException $e) {
        error_log('Change password error: ' . $e->getMessage());
        errorResponse('Failed to change password', 500);
    }
}

