<?php
/**
 * Reviews Routes - PHP Version
 * Product review management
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
$basePath = '/api/reviews';
$route = str_replace($basePath, '', $path);

try {
    // Route: GET /api/reviews/product/:productId
    if ($method === 'GET' && preg_match('/^\/product\/(\d+)$/', $route, $matches)) {
        getProductReviews($db, $matches[1]);
    }
    // Route: POST /api/reviews
    elseif ($method === 'POST' && $route === '') {
        $user = authenticateToken();
        createReview($db, $user);
    }
    else {
        errorResponse('Route not found', 404);
    }
    
} catch (Exception $e) {
    error_log('Review route error: ' . $e->getMessage());
    errorResponse($e->getMessage(), $e->getCode() ?: 500);
}

/**
 * Get reviews for a product
 */
function getProductReviews($db, $productId) {
    try {
        $stmt = $db->prepare("
            SELECT
                r.id, r.rating, r.comment, r.images, r.created_at,
                u.name as user_name, u.avatar as user_avatar
            FROM reviews r
            JOIN users u ON r.user_id = u.id
            WHERE r.product_id = ?
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$productId]);
        $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Parse images JSON
        $formattedReviews = array_map(function($review) {
            $review['images'] = $review['images'] ? json_decode($review['images'], true) : [];
            return $review;
        }, $reviews);
        
        successResponse($formattedReviews, 'Reviews retrieved successfully');
        
    } catch (PDOException $e) {
        error_log('Get reviews error: ' . $e->getMessage());
        errorResponse('Failed to get reviews', 500);
    }
}

/**
 * Create review
 */
function createReview($db, $user) {
    try {
        $body = getRequestBody();
        
        $productId = sanitizeInt($body['product_id'] ?? null);
        $rating = sanitizeInt($body['rating'] ?? null);
        $comment = sanitizeString($body['comment'] ?? '');
        
        // Validation
        $errors = [];
        
        if (!$productId || $productId < 1) {
            $errors[] = ['field' => 'product_id', 'message' => 'Product ID is required'];
        }
        
        if (!$rating || $rating < 1 || $rating > 5) {
            $errors[] = ['field' => 'rating', 'message' => 'Rating must be between 1 and 5'];
        }
        
        if (strlen($comment) > 1000) {
            $errors[] = ['field' => 'comment', 'message' => 'Comment too long'];
        }
        
        if (!empty($errors)) {
            errorResponse('Validation failed', 400, $errors);
            return;
        }
        
        $userId = $user['id'];
        
        // Check if user has purchased this product
        $stmt = $db->prepare("
            SELECT 1 FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            WHERE o.user_id = ? AND oi.product_id = ? AND o.status = 'delivered'
            LIMIT 1
        ");
        $stmt->execute([$userId, $productId]);
        
        if (!$stmt->fetch()) {
            errorResponse('You can only review products you have purchased', 403);
            return;
        }
        
        // Check if user already reviewed this product
        $stmt = $db->prepare("
            SELECT id FROM reviews 
            WHERE user_id = ? AND product_id = ?
        ");
        $stmt->execute([$userId, $productId]);
        
        if ($stmt->fetch()) {
            errorResponse('You have already reviewed this product', 409);
            return;
        }
        
        // Create review
        $stmt = $db->prepare("
            INSERT INTO reviews (user_id, product_id, rating, comment) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$userId, $productId, $rating, $comment ?: null]);
        
        $reviewId = $db->lastInsertId();
        
        // Get created review
        $stmt = $db->prepare("
            SELECT
                r.*, u.name as user_name, u.avatar as user_avatar
            FROM reviews r
            JOIN users u ON r.user_id = u.id
            WHERE r.id = ?
        ");
        $stmt->execute([$reviewId]);
        $review = $stmt->fetch(PDO::FETCH_ASSOC);
        
        successResponse($review, 'Review created successfully', 201);
        
    } catch (PDOException $e) {
        error_log('Create review error: ' . $e->getMessage());
        errorResponse('Failed to create review', 500);
    }
}

