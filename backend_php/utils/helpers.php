<?php
/**
 * Helper Functions - PHP Version
 * Utility functions for response handling and data sanitization
 */

/**
 * Send success response
 * 
 * @param mixed $data Response data
 * @param string $message Success message
 * @param int $statusCode HTTP status code
 * @return void
 */
function successResponse($data = null, $message = 'Success', $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    
    $response = [
        'success' => true,
        'message' => $message,
        'data' => $data
    ];
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

/**
 * Send error response
 * 
 * @param string $message Error message
 * @param int $statusCode HTTP status code
 * @param mixed $errors Additional error details
 * @return void
 */
function errorResponse($message = 'Error', $statusCode = 400, $errors = null) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    
    $response = [
        'success' => false,
        'message' => $message
    ];
    
    if ($errors !== null) {
        $response['errors'] = $errors;
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

/**
 * Sanitize user data (remove password)
 * 
 * @param array $user User data
 * @return array Sanitized user data
 */
function sanitizeUser($user) {
    if (is_array($user)) {
        unset($user['password']);
        return $user;
    }
    return $user;
}

/**
 * Sanitize multiple users
 * 
 * @param array $users Array of users
 * @return array Sanitized users
 */
function sanitizeUsers($users) {
    return array_map('sanitizeUser', $users);
}

/**
 * Validate email format
 * 
 * @param string $email Email address
 * @return bool
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate Vietnamese phone number
 * 
 * @param string $phone Phone number
 * @return bool
 */
function isValidPhone($phone) {
    // Vietnamese phone format: 0xxxxxxxxx (10 digits)
    return preg_match('/^0[0-9]{9}$/', $phone);
}

/**
 * Hash password using bcrypt
 * 
 * @param string $password Plain password
 * @return string Hashed password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
}

/**
 * Verify password against hash
 * 
 * @param string $password Plain password
 * @param string $hash Hashed password
 * @return bool
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate unique order number
 * 
 * @return string Order number (e.g., ORD-20231020-123456)
 */
function generateOrderNumber() {
    $date = date('Ymd');
    $random = mt_rand(100000, 999999);
    return "ORD-{$date}-{$random}";
}

/**
 * Format price to Vietnamese currency
 * 
 * @param float $price Price
 * @return string Formatted price
 */
function formatPrice($price) {
    return number_format($price, 0, ',', '.') . ' ₫';
}

/**
 * Validate required fields
 * 
 * @param array $data Input data
 * @param array $requiredFields Required field names
 * @return array|null Array of missing fields or null if all present
 */
function validateRequiredFields($data, $requiredFields) {
    $missing = [];
    
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || trim($data[$field]) === '') {
            $missing[] = $field;
        }
    }
    
    return empty($missing) ? null : $missing;
}

/**
 * Get request body as JSON
 * 
 * @return array Parsed JSON data
 */
function getRequestBody() {
    $json = file_get_contents('php://input');
    return json_decode($json, true) ?: [];
}

/**
 * Get query parameters
 * 
 * @return array Query parameters
 */
function getQueryParams() {
    return $_GET;
}

/**
 * Sanitize string input
 * 
 * @param string $input Input string
 * @return string Sanitized string
 */
function sanitizeString($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize integer input
 * 
 * @param mixed $input Input value
 * @return int|null Sanitized integer or null
 */
function sanitizeInt($input) {
    $value = filter_var($input, FILTER_VALIDATE_INT);
    return $value !== false ? $value : null;
}

/**
 * Sanitize float input
 * 
 * @param mixed $input Input value
 * @return float|null Sanitized float or null
 */
function sanitizeFloat($input) {
    $value = filter_var($input, FILTER_VALIDATE_FLOAT);
    return $value !== false ? $value : null;
}

/**
 * Upload file handler
 * 
 * @param array $file $_FILES array element
 * @param string $uploadDir Upload directory
 * @param array $allowedTypes Allowed MIME types
 * @param int $maxSize Max file size in bytes
 * @return string|false Uploaded file path or false on error
 */
function uploadFile($file, $uploadDir = 'uploads/', $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'], $maxSize = 5242880) {
    // Check if file was uploaded
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    // Check file size
    if ($file['size'] > $maxSize) {
        return false;
    }
    
    // Check file type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        return false;
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    // Create directory if not exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return $filepath;
    }
    
    return false;
}

/**
 * Enable CORS
 * 
 * @return void
 */
function enableCORS() {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    
    // Handle preflight requests
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}

/**
 * Log error to file
 * 
 * @param string $message Error message
 * @param string $logFile Log file path
 * @return void
 */
function logError($message, $logFile = 'logs/error.log') {
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[{$timestamp}] {$message}\n";
    
    $logDir = dirname($logFile);
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

