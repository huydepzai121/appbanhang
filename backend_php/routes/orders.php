<?php
/**
 * Orders Routes - PHP Version
 * Order creation and management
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
$basePath = '/api/orders';
$route = str_replace($basePath, '', $path);

try {
    // Apply authentication middleware
    $user = authenticateToken();
    
    // Route: POST /api/orders
    if ($method === 'POST' && $route === '') {
        createOrder($db, $user);
    }
    // Route: GET /api/orders
    elseif ($method === 'GET' && $route === '') {
        getUserOrders($db, $user);
    }
    // Route: GET /api/orders/:id
    elseif ($method === 'GET' && preg_match('/^\/(\d+)$/', $route, $matches)) {
        getOrderDetails($db, $user, $matches[1]);
    }
    else {
        errorResponse('Route not found', 404);
    }
    
} catch (Exception $e) {
    error_log('Order route error: ' . $e->getMessage());
    errorResponse($e->getMessage(), $e->getCode() ?: 500);
}

/**
 * Create new order
 */
function createOrder($db, $user) {
    try {
        $body = getRequestBody();
        
        $shippingName = sanitizeString($body['shipping_name'] ?? '');
        $shippingPhone = sanitizeString($body['shipping_phone'] ?? '');
        $shippingAddress = sanitizeString($body['shipping_address'] ?? '');
        $paymentMethod = $body['payment_method'] ?? '';
        $notes = sanitizeString($body['notes'] ?? '');
        
        // Validation
        $errors = [];
        
        if (strlen($shippingName) < 2) {
            $errors[] = ['field' => 'shipping_name', 'message' => 'Shipping name is required'];
        }
        
        if (!isValidPhone($shippingPhone)) {
            $errors[] = ['field' => 'shipping_phone', 'message' => 'Valid phone number is required'];
        }
        
        if (strlen($shippingAddress) < 10) {
            $errors[] = ['field' => 'shipping_address', 'message' => 'Shipping address is required'];
        }
        
        if (!in_array($paymentMethod, ['cod', 'bank_transfer', 'credit_card'])) {
            $errors[] = ['field' => 'payment_method', 'message' => 'Invalid payment method'];
        }
        
        if (!empty($errors)) {
            errorResponse('Validation failed', 400, $errors);
            return;
        }
        
        $userId = $user['id'];
        
        // Start transaction
        $db->beginTransaction();
        
        try {
            // Get cart items
            $stmt = $db->prepare("
                SELECT c.*, p.name, p.price, p.stock_quantity
                FROM cart c
                JOIN products p ON c.product_id = p.id
                WHERE c.user_id = ? AND p.is_active = 1
            ");
            $stmt->execute([$userId]);
            $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($cartItems)) {
                $db->rollBack();
                errorResponse('Cart is empty', 400);
                return;
            }
            
            // Check stock availability
            foreach ($cartItems as $item) {
                if ($item['stock_quantity'] < $item['quantity']) {
                    $db->rollBack();
                    errorResponse("Insufficient stock for {$item['name']}", 400);
                    return;
                }
            }
            
            // Calculate totals
            $totalAmount = 0;
            foreach ($cartItems as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }
            
            // Free shipping for orders >= 500k
            $shippingFee = $totalAmount >= 500000 ? 0 : 30000;
            $finalAmount = $totalAmount + $shippingFee;
            
            // Create order
            $orderNumber = generateOrderNumber();
            
            $stmt = $db->prepare("
                INSERT INTO orders (
                    user_id, order_number, total_amount, shipping_fee, final_amount,
                    payment_method, shipping_name, shipping_phone, shipping_address, notes
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $userId, $orderNumber, $totalAmount, $shippingFee, $finalAmount,
                $paymentMethod, $shippingName, $shippingPhone, $shippingAddress, $notes ?: null
            ]);
            
            $orderId = $db->lastInsertId();
            
            // Create order items and update stock
            foreach ($cartItems as $item) {
                $itemTotal = $item['price'] * $item['quantity'];
                
                $stmt = $db->prepare("
                    INSERT INTO order_items (order_id, product_id, quantity, price, total)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $orderId, $item['product_id'], $item['quantity'], 
                    $item['price'], $itemTotal
                ]);
                
                // Update product stock
                $stmt = $db->prepare("
                    UPDATE products 
                    SET stock_quantity = stock_quantity - ? 
                    WHERE id = ?
                ");
                $stmt->execute([$item['quantity'], $item['product_id']]);
            }
            
            // Clear cart
            $stmt = $db->prepare('DELETE FROM cart WHERE user_id = ?');
            $stmt->execute([$userId]);
            
            $db->commit();
            
            // Get created order
            $stmt = $db->prepare('SELECT * FROM orders WHERE id = ?');
            $stmt->execute([$orderId]);
            $order = $stmt->fetch(PDO::FETCH_ASSOC);
            
            successResponse($order, 'Order created successfully', 201);
            
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
        
    } catch (PDOException $e) {
        error_log('Create order error: ' . $e->getMessage());
        errorResponse('Failed to create order', 500);
    }
}

/**
 * Get user's orders
 */
function getUserOrders($db, $user) {
    try {
        $stmt = $db->prepare("
            SELECT o.*, COUNT(oi.id) as item_count
            FROM orders o
            LEFT JOIN order_items oi ON o.id = oi.order_id
            WHERE o.user_id = ?
            GROUP BY o.id
            ORDER BY o.created_at DESC
        ");
        $stmt->execute([$user['id']]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        successResponse($orders, 'Orders retrieved successfully');
        
    } catch (PDOException $e) {
        error_log('Get orders error: ' . $e->getMessage());
        errorResponse('Failed to get orders', 500);
    }
}

/**
 * Get order details
 */
function getOrderDetails($db, $user, $orderId) {
    try {
        $userId = $user['id'];
        
        // Get order
        $stmt = $db->prepare("
            SELECT * FROM orders 
            WHERE id = ? AND user_id = ?
        ");
        $stmt->execute([$orderId, $userId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$order) {
            errorResponse('Order not found', 404);
            return;
        }
        
        // Get order items
        $stmt = $db->prepare("
            SELECT oi.*, p.name, p.image
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$orderId]);
        $orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $order['items'] = $orderItems;
        
        successResponse($order, 'Order retrieved successfully');
        
    } catch (PDOException $e) {
        error_log('Get order error: ' . $e->getMessage());
        errorResponse('Failed to get order', 500);
    }
}

