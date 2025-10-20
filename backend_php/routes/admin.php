<?php
/**
 * Admin Routes - PHP Version
 * Admin dashboard, orders, and user management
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
$basePath = '/api/admin';
$route = str_replace($basePath, '', $path);

try {
    // Apply authentication middleware
    $user = authenticateToken();
    requireAdmin($user);
    
    // Route: GET /api/admin/dashboard
    if ($method === 'GET' && $route === '/dashboard') {
        getDashboard($db);
    }
    // Route: GET /api/admin/orders
    elseif ($method === 'GET' && $route === '/orders') {
        getAdminOrders($db);
    }
    // Route: GET /api/admin/orders/:id
    elseif ($method === 'GET' && preg_match('/^\/orders\/(\d+)$/', $route, $matches)) {
        getOrderDetails($db, $matches[1]);
    }
    // Route: PUT /api/admin/orders/:id/status
    elseif ($method === 'PUT' && preg_match('/^\/orders\/(\d+)\/status$/', $route, $matches)) {
        updateOrderStatus($db, $matches[1]);
    }
    // Route: POST /api/admin/orders
    elseif ($method === 'POST' && $route === '/orders') {
        createAdminOrder($db, $user);
    }
    // Route: PUT /api/admin/users/:id
    elseif ($method === 'PUT' && preg_match('/^\/users\/(\d+)$/', $route, $matches)) {
        updateUser($db, $matches[1]);
    }
    // Route: DELETE /api/admin/users/:id
    elseif ($method === 'DELETE' && preg_match('/^\/users\/(\d+)$/', $route, $matches)) {
        deleteUser($db, $matches[1]);
    }
    else {
        errorResponse('Route not found', 404);
    }
    
} catch (Exception $e) {
    error_log('Admin route error: ' . $e->getMessage());
    errorResponse($e->getMessage(), $e->getCode() ?: 500);
}

/**
 * Get dashboard statistics
 */
function getDashboard($db) {
    try {
        // Get product stats
        $stmt = $db->query("
            SELECT 
                COUNT(*) as total_products,
                SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_products,
                SUM(CASE WHEN is_featured = 1 THEN 1 ELSE 0 END) as featured_products,
                SUM(CASE WHEN stock_quantity = 0 THEN 1 ELSE 0 END) as out_of_stock
            FROM products
        ");
        $productStats = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Get user stats
        $stmt = $db->query("
            SELECT 
                COUNT(*) as total_users,
                SUM(CASE WHEN role = 'customer' THEN 1 ELSE 0 END) as customers,
                SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admins
            FROM users
        ");
        $userStats = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Get order stats
        $stmt = $db->query("
            SELECT 
                COUNT(*) as total_orders,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
                SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_orders,
                SUM(CASE WHEN status = 'shipping' THEN 1 ELSE 0 END) as shipping_orders,
                SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered_orders,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_orders,
                SUM(total_amount) as total_revenue
            FROM orders
        ");
        $orderStats = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Get today's orders
        $stmt = $db->query("
            SELECT COUNT(*) as today_orders
            FROM orders 
            WHERE DATE(created_at) = CURDATE()
        ");
        $todayOrders = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Get recent orders
        $stmt = $db->query("
            SELECT 
                o.id, o.order_number, o.total_amount, o.status, o.created_at,
                u.name as customer_name
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            ORDER BY o.created_at DESC
            LIMIT 10
        ");
        $recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get top selling products
        $stmt = $db->query("
            SELECT 
                p.id, p.name, p.price, p.image,
                SUM(oi.quantity) as total_sold
            FROM products p
            LEFT JOIN order_items oi ON p.id = oi.product_id
            LEFT JOIN orders o ON oi.order_id = o.id
            WHERE o.status IN ('delivered', 'confirmed', 'shipping')
            GROUP BY p.id
            ORDER BY total_sold DESC
            LIMIT 5
        ");
        $topProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $dashboardData = [
            'products' => $productStats,
            'users' => $userStats,
            'orders' => array_merge($orderStats, ['today_orders' => $todayOrders['today_orders']]),
            'recent_orders' => $recentOrders,
            'top_products' => $topProducts
        ];
        
        successResponse($dashboardData, 'Dashboard data retrieved successfully');
        
    } catch (PDOException $e) {
        error_log('Dashboard error: ' . $e->getMessage());
        errorResponse('Failed to get dashboard data', 500);
    }
}

/**
 * Get all orders for admin with pagination
 */
function getAdminOrders($db) {
    try {
        $queryParams = getQueryParams();
        $status = $queryParams['status'] ?? null;
        $page = (int)($queryParams['page'] ?? 1);
        $limit = (int)($queryParams['limit'] ?? 20);
        $offset = ($page - 1) * $limit;
        
        $whereClause = '';
        $params = [];
        
        if ($status && $status !== 'all') {
            $whereClause = 'WHERE o.status = ?';
            $params[] = $status;
        }
        
        // Get orders
        $stmt = $db->prepare("
            SELECT
                o.*,
                o.shipping_name as customer_name,
                u.email as customer_email,
                o.shipping_phone as customer_phone,
                COUNT(oi.id) as item_count
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            LEFT JOIN order_items oi ON o.id = oi.order_id
            $whereClause
            GROUP BY o.id
            ORDER BY o.created_at DESC
            LIMIT ? OFFSET ?
        ");
        
        $stmt->execute([...$params, $limit, $offset]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get total count
        $stmt = $db->prepare("
            SELECT COUNT(*) as total
            FROM orders o
            $whereClause
        ");
        $stmt->execute($params);
        $totalCount = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $result = [
            'orders' => $orders,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => (int)$totalCount['total'],
                'pages' => ceil($totalCount['total'] / $limit)
            ]
        ];
        
        successResponse($result, 'Orders retrieved successfully');
        
    } catch (PDOException $e) {
        error_log('Get orders error: ' . $e->getMessage());
        errorResponse('Failed to get orders', 500);
    }
}

/**
 * Update order status
 */
function updateOrderStatus($db, $orderId) {
    try {
        $body = getRequestBody();
        $status = $body['status'] ?? null;
        
        $validStatuses = ['pending', 'confirmed', 'shipping', 'delivered', 'cancelled'];
        if (!in_array($status, $validStatuses)) {
            errorResponse('Invalid status', 400);
            return;
        }
        
        // Check if order exists
        $stmt = $db->prepare('SELECT id FROM orders WHERE id = ?');
        $stmt->execute([$orderId]);
        
        if (!$stmt->fetch()) {
            errorResponse('Order not found', 404);
            return;
        }
        
        // Update order status
        $stmt = $db->prepare('
            UPDATE orders 
            SET status = ?, updated_at = CURRENT_TIMESTAMP 
            WHERE id = ?
        ');
        $stmt->execute([$status, $orderId]);
        
        // Get updated order
        $stmt = $db->prepare("
            SELECT 
                o.*,
                u.name as customer_name,
                u.email as customer_email
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            WHERE o.id = ?
        ");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        successResponse($order, 'Order status updated successfully');
        
    } catch (PDOException $e) {
        error_log('Update order status error: ' . $e->getMessage());
        errorResponse('Failed to update order status', 500);
    }
}

/**
 * Get order details
 */
function getOrderDetails($db, $orderId) {
    try {
        // Get order with customer info
        $stmt = $db->prepare("
            SELECT
                o.*,
                u.name as customer_name,
                u.email as customer_email,
                u.phone as customer_phone,
                u.address as customer_address
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            WHERE o.id = ?
        ");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            errorResponse('Order not found', 404);
            return;
        }

        // Get order items
        $stmt = $db->prepare("
            SELECT
                oi.*,
                p.name as product_name,
                p.image as product_image,
                p.brand as product_brand
            FROM order_items oi
            LEFT JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$orderId]);
        $orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $order['items'] = $orderItems;

        successResponse($order, 'Order details retrieved successfully');

    } catch (PDOException $e) {
        error_log('Get order details error: ' . $e->getMessage());
        errorResponse('Failed to get order details', 500);
    }
}

/**
 * Create order for admin
 */
function createAdminOrder($db, $user) {
    try {
        $body = getRequestBody();

        $customerName = $body['customer_name'] ?? null;
        $customerPhone = $body['customer_phone'] ?? null;
        $customerAddress = $body['customer_address'] ?? null;
        $notes = $body['notes'] ?? null;
        $items = $body['items'] ?? [];
        $totalAmount = $body['total_amount'] ?? 0;
        $status = $body['status'] ?? 'confirmed';

        // Validate required fields
        if (!$customerName || !$customerPhone || !$customerAddress || empty($items)) {
            errorResponse('Missing required fields', 400);
            return;
        }

        // Start transaction
        $db->beginTransaction();

        try {
            // Generate order number
            $orderNumber = 'ORD' . time();
            $adminUserId = $user['id'];

            // Create order
            $stmt = $db->prepare("
                INSERT INTO orders (
                    order_number, user_id, shipping_name, shipping_phone,
                    shipping_address, notes, total_amount, final_amount, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $orderNumber, $adminUserId, $customerName, $customerPhone,
                $customerAddress, $notes, $totalAmount, $totalAmount, $status
            ]);

            $orderId = $db->lastInsertId();

            // Add order items
            foreach ($items as $item) {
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
                    WHERE id = ? AND stock_quantity >= ?
                ");
                $stmt->execute([$item['quantity'], $item['product_id'], $item['quantity']]);
            }

            $db->commit();

            // Get created order
            $stmt = $db->prepare("
                SELECT
                    o.*,
                    COUNT(oi.id) as item_count
                FROM orders o
                LEFT JOIN order_items oi ON o.id = oi.order_id
                WHERE o.id = ?
                GROUP BY o.id
            ");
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
 * Update user
 */
function updateUser($db, $userId) {
    try {
        $body = getRequestBody();

        $name = $body['name'] ?? null;
        $email = $body['email'] ?? null;
        $phone = $body['phone'] ?? null;
        $address = $body['address'] ?? null;
        $role = $body['role'] ?? null;

        // Check if user exists
        $stmt = $db->prepare('SELECT id FROM users WHERE id = ?');
        $stmt->execute([$userId]);

        if (!$stmt->fetch()) {
            errorResponse('User not found', 404);
            return;
        }

        // Update user
        $stmt = $db->prepare("
            UPDATE users
            SET name = ?, email = ?, phone = ?, address = ?, role = ?,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = ?
        ");
        $stmt->execute([$name, $email, $phone, $address, $role, $userId]);

        // Get updated user
        $stmt = $db->prepare("
            SELECT id, name, email, phone, address, role, created_at, updated_at
            FROM users
            WHERE id = ?
        ");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        successResponse($user, 'User updated successfully');

    } catch (PDOException $e) {
        error_log('Update user error: ' . $e->getMessage());
        errorResponse('Failed to update user', 500);
    }
}

/**
 * Delete user
 */
function deleteUser($db, $userId) {
    try {
        // Check if user exists
        $stmt = $db->prepare('SELECT id, role FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            errorResponse('User not found', 404);
            return;
        }

        // Don't allow deleting admin users
        if ($user['role'] === 'admin') {
            errorResponse('Cannot delete admin user', 403);
            return;
        }

        // Check if user has orders
        $stmt = $db->prepare('SELECT COUNT(*) as count FROM orders WHERE user_id = ?');
        $stmt->execute([$userId]);
        $orderCount = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($orderCount['count'] > 0) {
            // Mark as inactive instead of deleting
            $stmt = $db->prepare('
                UPDATE users
                SET updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ');
            $stmt->execute([$userId]);
            successResponse(null, 'User marked as inactive (has order history)');
        } else {
            // Safe to delete
            $stmt = $db->prepare('DELETE FROM users WHERE id = ?');
            $stmt->execute([$userId]);
            successResponse(null, 'User deleted successfully');
        }

    } catch (PDOException $e) {
        error_log('Delete user error: ' . $e->getMessage());
        errorResponse('Failed to delete user', 500);
    }
}

