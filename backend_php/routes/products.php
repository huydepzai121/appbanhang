<?php
/**
 * Products Routes - PHP Version
 * Product listing, details, and management (CRUD)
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
$basePath = '/api/products';
$route = str_replace($basePath, '', $path);

try {
    // Route: GET /api/products
    if ($method === 'GET' && $route === '') {
        getAllProducts($db);
    }
    // Route: GET /api/products/:id
    elseif ($method === 'GET' && preg_match('/^\/(\d+)$/', $route, $matches)) {
        getProductById($db, $matches[1]);
    }
    // Route: POST /api/products (Admin only)
    elseif ($method === 'POST' && $route === '') {
        $user = authenticateToken();
        requireAdmin($user);
        createProduct($db);
    }
    // Route: PUT /api/products/:id (Admin only)
    elseif ($method === 'PUT' && preg_match('/^\/(\d+)$/', $route, $matches)) {
        $user = authenticateToken();
        requireAdmin($user);
        updateProduct($db, $matches[1]);
    }
    // Route: DELETE /api/products/:id (Admin only)
    elseif ($method === 'DELETE' && preg_match('/^\/(\d+)$/', $route, $matches)) {
        $user = authenticateToken();
        requireAdmin($user);
        deleteProduct($db, $matches[1]);
    }
    else {
        errorResponse('Route not found', 404);
    }
    
} catch (Exception $e) {
    error_log('Product route error: ' . $e->getMessage());
    errorResponse($e->getMessage(), $e->getCode() ?: 500);
}

/**
 * Get all products with filters and pagination
 */
function getAllProducts($db) {
    try {
        $queryParams = getQueryParams();
        
        // Pagination
        $page = (int)($queryParams['page'] ?? 1);
        $limit = min((int)($queryParams['limit'] ?? 10), 100);
        $offset = ($page - 1) * $limit;
        
        // Filters
        $category = sanitizeInt($queryParams['category'] ?? null);
        $brand = sanitizeString($queryParams['brand'] ?? '');
        $minPrice = sanitizeFloat($queryParams['minPrice'] ?? null);
        $maxPrice = sanitizeFloat($queryParams['maxPrice'] ?? null);
        $search = sanitizeString($queryParams['search'] ?? '');
        $featured = $queryParams['featured'] ?? null;
        
        // Sorting
        $sortBy = $queryParams['sortBy'] ?? 'created_at';
        $sortOrder = strtoupper($queryParams['sortOrder'] ?? 'DESC');
        
        // Validate sort parameters
        $allowedSortFields = ['price', 'name', 'created_at'];
        if (!in_array($sortBy, $allowedSortFields)) {
            $sortBy = 'created_at';
        }
        
        if (!in_array($sortOrder, ['ASC', 'DESC'])) {
            $sortOrder = 'DESC';
        }
        
        // Build WHERE clause
        $whereConditions = ['p.is_active = 1'];
        $params = [];
        
        if ($category) {
            $whereConditions[] = 'p.category_id = ?';
            $params[] = $category;
        }
        
        if ($brand) {
            $whereConditions[] = 'p.brand = ?';
            $params[] = $brand;
        }
        
        if ($minPrice !== null) {
            $whereConditions[] = 'p.price >= ?';
            $params[] = $minPrice;
        }
        
        if ($maxPrice !== null) {
            $whereConditions[] = 'p.price <= ?';
            $params[] = $maxPrice;
        }
        
        if ($search) {
            $whereConditions[] = '(p.name LIKE ? OR p.description LIKE ? OR p.brand LIKE ?)';
            $searchTerm = "%{$search}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if ($featured === 'true') {
            $whereConditions[] = 'p.is_featured = 1';
        }
        
        $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);
        
        // Count total products
        $countQuery = "
            SELECT COUNT(*) as total
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            $whereClause
        ";
        
        $stmt = $db->prepare($countQuery);
        $stmt->execute($params);
        $totalItems = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Get products with pagination
        $productsQuery = "
            SELECT
                p.id, p.name, p.description, p.price, p.original_price,
                p.brand, p.model, p.color, p.storage, p.ram, p.screen_size,
                p.battery, p.camera, p.os, p.image, p.images,
                p.stock_quantity, p.is_featured, p.created_at,
                c.name as category_name,
                COALESCE(AVG(r.rating), 0) as average_rating,
                COUNT(r.id) as review_count
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN reviews r ON p.id = r.product_id
            $whereClause
            GROUP BY p.id
            ORDER BY p.$sortBy $sortOrder
            LIMIT ? OFFSET ?
        ";
        
        $stmt = $db->prepare($productsQuery);
        $stmt->execute([...$params, $limit, $offset]);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Format products
        $formattedProducts = array_map(function($product) {
            $product['images'] = $product['images'] ? json_decode($product['images'], true) : [];
            $product['average_rating'] = number_format((float)$product['average_rating'], 1);
            $product['review_count'] = (int)$product['review_count'];
            return $product;
        }, $products);
        
        $paginationData = [
            'products' => $formattedProducts,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => (int)$totalItems,
                'pages' => ceil($totalItems / $limit)
            ]
        ];
        
        successResponse($paginationData, 'Products retrieved successfully');
        
    } catch (PDOException $e) {
        error_log('Get products error: ' . $e->getMessage());
        errorResponse('Failed to get products', 500);
    }
}

/**
 * Get single product by ID
 */
function getProductById($db, $productId) {
    try {
        $stmt = $db->prepare("
            SELECT
                p.*,
                c.name as category_name,
                COALESCE(AVG(r.rating), 0) as average_rating,
                COUNT(r.id) as review_count
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN reviews r ON p.id = r.product_id
            WHERE p.id = ? AND p.is_active = 1
            GROUP BY p.id
        ");
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$product) {
            errorResponse('Product not found', 404);
            return;
        }
        
        // Parse images JSON
        $product['images'] = $product['images'] ? json_decode($product['images'], true) : [];
        $product['average_rating'] = number_format((float)$product['average_rating'], 1);
        $product['review_count'] = (int)$product['review_count'];
        
        // Get recent reviews
        $stmt = $db->prepare("
            SELECT
                r.id, r.rating, r.comment, r.images, r.created_at,
                u.name as user_name, u.avatar as user_avatar
            FROM reviews r
            JOIN users u ON r.user_id = u.id
            WHERE r.product_id = ?
            ORDER BY r.created_at DESC
            LIMIT 5
        ");
        $stmt->execute([$productId]);
        $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Parse review images
        $formattedReviews = array_map(function($review) {
            $review['images'] = $review['images'] ? json_decode($review['images'], true) : [];
            return $review;
        }, $reviews);
        
        $product['recent_reviews'] = $formattedReviews;
        
        successResponse($product, 'Product retrieved successfully');

    } catch (PDOException $e) {
        error_log('Get product error: ' . $e->getMessage());
        errorResponse('Failed to get product', 500);
    }
}

/**
 * Create new product (Admin only)
 */
function createProduct($db) {
    try {
        $body = getRequestBody();

        $name = sanitizeString($body['name'] ?? '');
        $description = sanitizeString($body['description'] ?? '');
        $price = sanitizeFloat($body['price'] ?? null);
        $originalPrice = sanitizeFloat($body['original_price'] ?? null);
        $brand = sanitizeString($body['brand'] ?? '');
        $model = sanitizeString($body['model'] ?? '');
        $color = sanitizeString($body['color'] ?? '');
        $storage = sanitizeString($body['storage'] ?? '');
        $ram = sanitizeString($body['ram'] ?? '');
        $screenSize = sanitizeString($body['screen_size'] ?? '');
        $battery = sanitizeString($body['battery'] ?? '');
        $camera = sanitizeString($body['camera'] ?? '');
        $os = sanitizeString($body['os'] ?? '');
        $image = sanitizeString($body['image'] ?? '');
        $images = $body['images'] ?? [];
        $categoryId = sanitizeInt($body['category_id'] ?? null);
        $stockQuantity = sanitizeInt($body['stock_quantity'] ?? 0);
        $isFeatured = (bool)($body['is_featured'] ?? false);

        // Validation
        $errors = [];

        if (strlen($name) < 2) {
            $errors[] = ['field' => 'name', 'message' => 'Product name must be at least 2 characters'];
        }

        if ($price === null || $price < 0) {
            $errors[] = ['field' => 'price', 'message' => 'Price must be a positive number'];
        }

        if (!$categoryId || $categoryId < 1) {
            $errors[] = ['field' => 'category_id', 'message' => 'Category ID is required'];
        }

        if ($stockQuantity < 0) {
            $errors[] = ['field' => 'stock_quantity', 'message' => 'Stock quantity must be non-negative'];
        }

        if (!empty($errors)) {
            errorResponse('Validation failed', 400, $errors);
            return;
        }

        // Insert product
        $stmt = $db->prepare("
            INSERT INTO products (
                name, description, price, original_price, brand, model, color,
                storage, ram, screen_size, battery, camera, os, image, images,
                category_id, stock_quantity, is_featured
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $name, $description, $price, $originalPrice, $brand ?: null,
            $model ?: null, $color ?: null, $storage ?: null, $ram ?: null,
            $screenSize ?: null, $battery ?: null, $camera ?: null, $os ?: null,
            $image ?: null, json_encode($images), $categoryId,
            $stockQuantity, $isFeatured ? 1 : 0
        ]);

        $productId = $db->lastInsertId();

        // Get created product
        $stmt = $db->prepare("
            SELECT p.*, c.name as category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.id = ?
        ");
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        $product['images'] = json_decode($product['images'] ?? '[]', true);

        successResponse($product, 'Product created successfully', 201);

    } catch (PDOException $e) {
        error_log('Create product error: ' . $e->getMessage());
        errorResponse('Failed to create product', 500);
    }
}

/**
 * Update product (Admin only)
 */
function updateProduct($db, $productId) {
    try {
        // Check if product exists
        $stmt = $db->prepare('SELECT id FROM products WHERE id = ?');
        $stmt->execute([$productId]);

        if (!$stmt->fetch()) {
            errorResponse('Product not found', 404);
            return;
        }

        $body = getRequestBody();

        $name = sanitizeString($body['name'] ?? '');
        $description = sanitizeString($body['description'] ?? '');
        $price = sanitizeFloat($body['price'] ?? null);
        $originalPrice = sanitizeFloat($body['original_price'] ?? null);
        $brand = sanitizeString($body['brand'] ?? '');
        $model = sanitizeString($body['model'] ?? '');
        $color = sanitizeString($body['color'] ?? '');
        $storage = sanitizeString($body['storage'] ?? '');
        $ram = sanitizeString($body['ram'] ?? '');
        $screenSize = sanitizeString($body['screen_size'] ?? '');
        $battery = sanitizeString($body['battery'] ?? '');
        $camera = sanitizeString($body['camera'] ?? '');
        $os = sanitizeString($body['os'] ?? '');
        $image = sanitizeString($body['image'] ?? '');
        $images = $body['images'] ?? null;
        $categoryId = sanitizeInt($body['category_id'] ?? null);
        $stockQuantity = sanitizeInt($body['stock_quantity'] ?? 0);
        $isFeatured = (bool)($body['is_featured'] ?? false);

        // Validation
        $errors = [];

        if (strlen($name) < 2) {
            $errors[] = ['field' => 'name', 'message' => 'Product name must be at least 2 characters'];
        }

        if ($price === null || $price < 0) {
            $errors[] = ['field' => 'price', 'message' => 'Price must be a positive number'];
        }

        if (!$categoryId || $categoryId < 1) {
            $errors[] = ['field' => 'category_id', 'message' => 'Category ID is required'];
        }

        if ($stockQuantity < 0) {
            $errors[] = ['field' => 'stock_quantity', 'message' => 'Stock quantity must be non-negative'];
        }

        if (!empty($errors)) {
            errorResponse('Validation failed', 400, $errors);
            return;
        }

        // Build update query
        $updateFields = [
            'name = ?', 'description = ?', 'price = ?', 'original_price = ?',
            'brand = ?', 'model = ?', 'color = ?', 'storage = ?',
            'ram = ?', 'screen_size = ?', 'battery = ?', 'camera = ?', 'os = ?',
            'category_id = ?', 'stock_quantity = ?', 'is_featured = ?',
            'updated_at = CURRENT_TIMESTAMP'
        ];

        $updateValues = [
            $name, $description, $price, $originalPrice,
            $brand ?: null, $model ?: null, $color ?: null, $storage ?: null,
            $ram ?: null, $screenSize ?: null, $battery ?: null, $camera ?: null, $os ?: null,
            $categoryId, $stockQuantity, $isFeatured ? 1 : 0
        ];

        if ($image) {
            $updateFields[] = 'image = ?';
            $updateValues[] = $image;
        }

        if ($images !== null) {
            $updateFields[] = 'images = ?';
            $updateValues[] = json_encode($images);
        }

        $updateValues[] = $productId;

        // Update product
        $stmt = $db->prepare("
            UPDATE products
            SET " . implode(', ', $updateFields) . "
            WHERE id = ?
        ");
        $stmt->execute($updateValues);

        // Get updated product
        $stmt = $db->prepare("
            SELECT p.*, c.name as category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.id = ?
        ");
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        $product['images'] = json_decode($product['images'] ?? '[]', true);

        successResponse($product, 'Product updated successfully');

    } catch (PDOException $e) {
        error_log('Update product error: ' . $e->getMessage());
        errorResponse('Failed to update product', 500);
    }
}

/**
 * Delete product (Admin only)
 */
function deleteProduct($db, $productId) {
    try {
        // Check if product exists
        $stmt = $db->prepare('SELECT id, name FROM products WHERE id = ?');
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            errorResponse('Product not found', 404);
            return;
        }

        // Check if product is in any orders
        $stmt = $db->prepare('SELECT COUNT(*) as count FROM order_items WHERE product_id = ?');
        $stmt->execute([$productId]);
        $orderCount = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($orderCount['count'] > 0) {
            // Mark as inactive instead of deleting
            $stmt = $db->prepare("
                UPDATE products
                SET is_active = 0, updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            $stmt->execute([$productId]);

            successResponse(null, 'Product marked as inactive (has order history)');
        } else {
            // Safe to delete
            $stmt = $db->prepare('DELETE FROM products WHERE id = ?');
            $stmt->execute([$productId]);

            successResponse(null, 'Product deleted successfully');
        }

    } catch (PDOException $e) {
        error_log('Delete product error: ' . $e->getMessage());
        errorResponse('Failed to delete product', 500);
    }
}

