<?php
/**
 * Cart Routes - PHP Version
 * Shopping cart management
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
$basePath = '/api/cart';
$route = str_replace($basePath, '', $path);

try {
    // Apply authentication middleware
    $user = authenticateToken();
    
    // Route: GET /api/cart
    if ($method === 'GET' && $route === '') {
        getCart($db, $user);
    }
    // Route: POST /api/cart/add
    elseif ($method === 'POST' && $route === '/add') {
        addToCart($db, $user);
    }
    // Route: PUT /api/cart/:id
    elseif ($method === 'PUT' && preg_match('/^\/(\d+)$/', $route, $matches)) {
        updateCartItem($db, $user, $matches[1]);
    }
    // Route: DELETE /api/cart/:id
    elseif ($method === 'DELETE' && preg_match('/^\/(\d+)$/', $route, $matches)) {
        removeFromCart($db, $user, $matches[1]);
    }
    // Route: DELETE /api/cart (clear cart)
    elseif ($method === 'DELETE' && $route === '') {
        clearCart($db, $user);
    }
    else {
        errorResponse('Route not found', 404);
    }
    
} catch (Exception $e) {
    error_log('Cart route error: ' . $e->getMessage());
    errorResponse($e->getMessage(), $e->getCode() ?: 500);
}

/**
 * Get user's cart
 */
function getCart($db, $user) {
    try {
        $stmt = $db->prepare("
            SELECT
                c.id, c.quantity, c.created_at,
                p.id as product_id, p.name, p.price, p.image, p.stock_quantity
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.user_id = ? AND p.is_active = 1
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$user['id']]);
        $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        successResponse([
            'items' => $cartItems,
            'total' => $total,
            'count' => count($cartItems)
        ], 'Cart retrieved successfully');
        
    } catch (PDOException $e) {
        error_log('Get cart error: ' . $e->getMessage());
        errorResponse('Failed to get cart', 500);
    }
}

/**
 * Add item to cart
 */
function addToCart($db, $user) {
    try {
        $body = getRequestBody();
        
        $productId = sanitizeInt($body['product_id'] ?? null);
        $quantity = sanitizeInt($body['quantity'] ?? null);
        
        // Validation
        if (!$productId || $productId < 1) {
            errorResponse('Product ID is required', 400);
            return;
        }
        
        if (!$quantity || $quantity < 1) {
            errorResponse('Quantity must be at least 1', 400);
            return;
        }
        
        $userId = $user['id'];
        
        // Check if product exists and is active
        $stmt = $db->prepare("
            SELECT id, stock_quantity 
            FROM products 
            WHERE id = ? AND is_active = 1
        ");
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$product) {
            errorResponse('Product not found', 404);
            return;
        }
        
        if ($product['stock_quantity'] < $quantity) {
            errorResponse('Insufficient stock', 400);
            return;
        }
        
        // Check if item already in cart
        $stmt = $db->prepare("
            SELECT id, quantity 
            FROM cart 
            WHERE user_id = ? AND product_id = ?
        ");
        $stmt->execute([$userId, $productId]);
        $existingItem = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existingItem) {
            // Update quantity
            $newQuantity = $existingItem['quantity'] + $quantity;
            
            if ($product['stock_quantity'] < $newQuantity) {
                errorResponse('Insufficient stock', 400);
                return;
            }
            
            $stmt = $db->prepare("
                UPDATE cart 
                SET quantity = ?, updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?
            ");
            $stmt->execute([$newQuantity, $existingItem['id']]);
        } else {
            // Add new item
            $stmt = $db->prepare("
                INSERT INTO cart (user_id, product_id, quantity) 
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$userId, $productId, $quantity]);
        }
        
        successResponse(null, 'Item added to cart successfully');
        
    } catch (PDOException $e) {
        error_log('Add to cart error: ' . $e->getMessage());
        errorResponse('Failed to add item to cart', 500);
    }
}

/**
 * Update cart item quantity
 */
function updateCartItem($db, $user, $cartId) {
    try {
        $body = getRequestBody();
        
        $quantity = sanitizeInt($body['quantity'] ?? null);
        
        // Validation
        if (!$quantity || $quantity < 1) {
            errorResponse('Quantity must be at least 1', 400);
            return;
        }
        
        $userId = $user['id'];
        
        // Check if cart item belongs to user
        $stmt = $db->prepare("
            SELECT c.*, p.stock_quantity 
            FROM cart c 
            JOIN products p ON c.product_id = p.id 
            WHERE c.id = ? AND c.user_id = ?
        ");
        $stmt->execute([$cartId, $userId]);
        $cartItem = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$cartItem) {
            errorResponse('Cart item not found', 404);
            return;
        }
        
        if ($cartItem['stock_quantity'] < $quantity) {
            errorResponse('Insufficient stock', 400);
            return;
        }
        
        // Update quantity
        $stmt = $db->prepare("
            UPDATE cart 
            SET quantity = ?, updated_at = CURRENT_TIMESTAMP 
            WHERE id = ?
        ");
        $stmt->execute([$quantity, $cartId]);
        
        successResponse(null, 'Cart updated successfully');
        
    } catch (PDOException $e) {
        error_log('Update cart error: ' . $e->getMessage());
        errorResponse('Failed to update cart', 500);
    }
}

/**
 * Remove item from cart
 */
function removeFromCart($db, $user, $cartId) {
    try {
        $userId = $user['id'];
        
        $stmt = $db->prepare("
            DELETE FROM cart 
            WHERE id = ? AND user_id = ?
        ");
        $stmt->execute([$cartId, $userId]);
        
        if ($stmt->rowCount() === 0) {
            errorResponse('Cart item not found', 404);
            return;
        }
        
        successResponse(null, 'Item removed from cart successfully');
        
    } catch (PDOException $e) {
        error_log('Remove from cart error: ' . $e->getMessage());
        errorResponse('Failed to remove item from cart', 500);
    }
}

/**
 * Clear cart
 */
function clearCart($db, $user) {
    try {
        $stmt = $db->prepare('DELETE FROM cart WHERE user_id = ?');
        $stmt->execute([$user['id']]);
        
        successResponse(null, 'Cart cleared successfully');
        
    } catch (PDOException $e) {
        error_log('Clear cart error: ' . $e->getMessage());
        errorResponse('Failed to clear cart', 500);
    }
}

