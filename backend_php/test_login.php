<?php
/**
 * Test login endpoint
 */

// Simulate POST request
$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['REQUEST_URI'] = '/api/auth/login';

// Simulate JSON body
$_POST = [];
file_put_contents('php://input', json_encode([
    'email' => 'admin@phonestore.com',
    'password' => 'password'
]));

// Include the auth route
require_once __DIR__ . '/routes/auth.php';

