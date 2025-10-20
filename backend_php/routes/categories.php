<?php
/**
 * Categories Routes - PHP Version
 * Category management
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
$basePath = '/api/categories';
$route = str_replace($basePath, '', $path);

try {
    // Route: GET /api/categories
    if ($method === 'GET' && $route === '') {
        getAllCategories($db);
    }
    // Route: GET /api/categories/:id
    elseif ($method === 'GET' && preg_match('/^\/(\d+)$/', $route, $matches)) {
        getCategoryById($db, $matches[1]);
    }
    // Route: POST /api/categories (Admin only)
    elseif ($method === 'POST' && $route === '') {
        $user = authenticateToken();
        requireAdmin($user);
        createCategory($db);
    }
    else {
        errorResponse('Route not found', 404);
    }
    
} catch (Exception $e) {
    error_log('Category route error: ' . $e->getMessage());
    errorResponse($e->getMessage(), $e->getCode() ?: 500);
}

/**
 * Get all categories
 */
function getAllCategories($db) {
    try {
        $stmt = $db->query("
            SELECT c.*, COUNT(p.id) as product_count
            FROM categories c
            LEFT JOIN products p ON c.id = p.category_id AND p.is_active = 1
            GROUP BY c.id
            ORDER BY c.name
        ");
        
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        successResponse($categories, 'Categories retrieved successfully');
        
    } catch (PDOException $e) {
        error_log('Get categories error: ' . $e->getMessage());
        errorResponse('Failed to get categories', 500);
    }
}

/**
 * Get category by ID
 */
function getCategoryById($db, $categoryId) {
    try {
        $stmt = $db->prepare('SELECT * FROM categories WHERE id = ?');
        $stmt->execute([$categoryId]);
        $category = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$category) {
            errorResponse('Category not found', 404);
            return;
        }
        
        successResponse($category, 'Category retrieved successfully');
        
    } catch (PDOException $e) {
        error_log('Get category error: ' . $e->getMessage());
        errorResponse('Failed to get category', 500);
    }
}

/**
 * Create category (Admin only)
 */
function createCategory($db) {
    try {
        $body = getRequestBody();
        
        $name = sanitizeString($body['name'] ?? '');
        $description = sanitizeString($body['description'] ?? '');
        $image = sanitizeString($body['image'] ?? '');
        
        // Validation
        if (strlen($name) < 2) {
            errorResponse('Category name must be at least 2 characters', 400);
            return;
        }
        
        // Insert category
        $stmt = $db->prepare("
            INSERT INTO categories (name, description, image) 
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$name, $description ?: null, $image ?: null]);
        
        $categoryId = $db->lastInsertId();
        
        // Get created category
        $stmt = $db->prepare('SELECT * FROM categories WHERE id = ?');
        $stmt->execute([$categoryId]);
        $category = $stmt->fetch(PDO::FETCH_ASSOC);
        
        successResponse($category, 'Category created successfully', 201);
        
    } catch (PDOException $e) {
        error_log('Create category error: ' . $e->getMessage());
        errorResponse('Failed to create category', 500);
    }
}

