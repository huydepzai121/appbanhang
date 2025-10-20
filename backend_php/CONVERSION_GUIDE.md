# 🔄 Node.js to PHP Conversion Guide

Hướng dẫn chi tiết về việc chuyển đổi từ Node.js Express sang PHP thuần.

## 📊 Tổng Quan Chuyển Đổi

### Files Đã Chuyển Đổi

| Node.js File | PHP File | Lines | Status |
|--------------|----------|-------|--------|
| `routes/auth.js` | `routes/auth.php` | 226 → 330 | ✅ Complete |
| `routes/users.js` | `routes/users.php` | 43 → 100 | ✅ Complete |
| `routes/categories.js` | `routes/categories.php` | 75 → 130 | ✅ Complete |
| `routes/products.js` | `routes/products.php` | 410 → 500 | ✅ Complete |
| `routes/cart.js` | `routes/cart.php` | 168 → 260 | ✅ Complete |
| `routes/orders.js` | `routes/orders.php` | 155 → 250 | ✅ Complete |
| `routes/reviews.js` | `routes/reviews.php` | 92 → 160 | ✅ Complete |
| `routes/admin.js` | `routes/admin.php` | 419 → 511 | ✅ Complete |
| `config/database.js` | `config/database.php` | - | ✅ Complete |
| `middleware/auth.js` | `middleware/auth.php` | - | ✅ Complete |
| `utils/helpers.js` | `utils/helpers.php` | - | ✅ Complete |
| `server.js` | `index.php` | 94 → 95 | ✅ Complete |

**Total:** 12 files chuyển đổi hoàn chỉnh

---

## 🔀 Mapping Chuyển Đổi

### 1. Database Layer

#### Node.js (mysql2):
```javascript
const { pool } = require('../config/database');

const [users] = await pool.execute(
    'SELECT * FROM users WHERE id = ?',
    [userId]
);
```

#### PHP (PDO):
```php
$db = Database::getInstance()->getConnection();

$stmt = $db->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$userId]);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
```

### 2. Authentication

#### Node.js (jsonwebtoken):
```javascript
const jwt = require('jsonwebtoken');

const token = jwt.sign(
    { id: user.id, email: user.email },
    process.env.JWT_SECRET,
    { expiresIn: '7d' }
);
```

#### PHP (Firebase PHP-JWT):
```php
use Firebase\JWT\JWT;

$token = generateToken([
    'id' => $user['id'],
    'email' => $user['email']
], '7d');
```

### 3. Password Hashing

#### Node.js (bcryptjs):
```javascript
const bcrypt = require('bcryptjs');

const hashedPassword = await bcrypt.hash(password, 10);
const isValid = await bcrypt.compare(password, hash);
```

#### PHP (password_hash):
```php
$hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
$isValid = password_verify($password, $hash);
```

### 4. Routing

#### Node.js (Express):
```javascript
const router = express.Router();

router.get('/', authenticateToken, async (req, res) => {
    // Handler
});

router.post('/:id', authenticateToken, async (req, res) => {
    const id = req.params.id;
    const body = req.body;
});
```

#### PHP (Manual Routing):
```php
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($method === 'GET' && $route === '') {
    $user = authenticateToken();
    // Handler
}

if ($method === 'POST' && preg_match('/^\/(\d+)$/', $route, $matches)) {
    $user = authenticateToken();
    $id = $matches[1];
    $body = getRequestBody();
}
```

### 5. Middleware

#### Node.js:
```javascript
const authenticateToken = (req, res, next) => {
    const token = req.headers.authorization?.split(' ')[1];
    const decoded = jwt.verify(token, process.env.JWT_SECRET);
    req.user = decoded;
    next();
};
```

#### PHP:
```php
function authenticateToken() {
    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? null;
    $token = explode(' ', $authHeader)[1];
    $decoded = JWT::decode($token, new Key($jwtSecret, 'HS256'));
    return (array) $decoded;
}
```

### 6. Response Handling

#### Node.js:
```javascript
const successResponse = (res, data, message, statusCode = 200) => {
    res.status(statusCode).json({
        success: true,
        message,
        data
    });
};
```

#### PHP:
```php
function successResponse($data, $message, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
```

### 7. Validation

#### Node.js (express-validator):
```javascript
const { body, validationResult } = require('express-validator');

router.post('/', [
    body('email').isEmail(),
    body('password').isLength({ min: 6 })
], async (req, res) => {
    const errors = validationResult(req);
    if (!errors.isEmpty()) {
        return res.status(400).json({ errors: errors.array() });
    }
});
```

#### PHP (Manual Validation):
```php
$errors = [];

if (!isValidEmail($email)) {
    $errors[] = ['field' => 'email', 'message' => 'Invalid email'];
}

if (strlen($password) < 6) {
    $errors[] = ['field' => 'password', 'message' => 'Password too short'];
}

if (!empty($errors)) {
    errorResponse('Validation failed', 400, $errors);
}
```

### 8. Transactions

#### Node.js:
```javascript
const connection = await pool.getConnection();
await connection.beginTransaction();

try {
    await connection.execute('INSERT INTO ...');
    await connection.execute('UPDATE ...');
    await connection.commit();
} catch (error) {
    await connection.rollback();
    throw error;
} finally {
    connection.release();
}
```

#### PHP:
```php
$db->beginTransaction();

try {
    $stmt = $db->prepare('INSERT INTO ...');
    $stmt->execute([...]);
    
    $stmt = $db->prepare('UPDATE ...');
    $stmt->execute([...]);
    
    $db->commit();
} catch (Exception $e) {
    $db->rollBack();
    throw $e;
}
```

---

## 🎯 Key Differences

### 1. Async/Await
- **Node.js**: Asynchronous by default (`async/await`)
- **PHP**: Synchronous execution (no async needed for PDO)

### 2. Type System
- **Node.js**: Dynamic typing (JavaScript)
- **PHP**: Dynamic typing with type hints available

### 3. Error Handling
- **Node.js**: Try-catch with async/await
- **PHP**: Try-catch with PDOException

### 4. Environment Variables
- **Node.js**: `process.env.VAR_NAME`
- **PHP**: `getenv('VAR_NAME')` or `$_ENV['VAR_NAME']`

### 5. Request/Response
- **Node.js**: `req.body`, `req.params`, `res.json()`
- **PHP**: `getRequestBody()`, `$_GET`, `echo json_encode()`

### 6. Middleware Chain
- **Node.js**: Automatic middleware chain
- **PHP**: Manual function calls

---

## 📦 Dependencies Comparison

| Feature | Node.js Package | PHP Equivalent |
|---------|----------------|----------------|
| Web Framework | express | Built-in (manual routing) |
| Database | mysql2 | PDO (built-in) |
| JWT | jsonwebtoken | firebase/php-jwt |
| Password | bcryptjs | password_hash (built-in) |
| Validation | express-validator | Manual validation |
| File Upload | multer | $_FILES (built-in) |
| CORS | cors | Headers (manual) |
| Environment | dotenv | Manual .env parsing |

---

## 🚀 Migration Steps

### 1. Setup PHP Environment
```bash
# Install PHP 7.4+
sudo apt install php7.4 php7.4-mysql php7.4-mbstring

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### 2. Install Dependencies
```bash
cd backend_php
composer install
```

### 3. Configure Environment
```bash
cp .env.example .env
# Edit .env with your database credentials
```

### 4. Test API
```bash
# Start PHP built-in server
php -S localhost:8000

# Test endpoint
curl http://localhost:8000/api
```

---

## ✅ Testing Checklist

- [ ] Database connection works
- [ ] JWT authentication works
- [ ] User registration works
- [ ] User login works
- [ ] Product listing with filters works
- [ ] Cart operations work
- [ ] Order creation works
- [ ] Admin dashboard works
- [ ] File uploads work (if implemented)
- [ ] CORS headers work
- [ ] Error handling works

---

## 🐛 Common Issues & Solutions

### Issue 1: JWT Library Not Found
```bash
composer require firebase/php-jwt
```

### Issue 2: PDO Extension Missing
```bash
sudo apt install php7.4-mysql
sudo service apache2 restart
```

### Issue 3: CORS Errors
```php
// Add to index.php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
```

### Issue 4: .htaccess Not Working
```bash
# Enable mod_rewrite
sudo a2enmod rewrite
sudo service apache2 restart
```

---

## 📝 Notes

1. **Performance**: PHP PDO is synchronous but very fast for most use cases
2. **Scalability**: Consider using PHP-FPM with Nginx for production
3. **Caching**: Add Redis/Memcached for better performance
4. **Security**: Always use prepared statements (already implemented)
5. **Logging**: Consider using Monolog for better logging

---

**Converted by**: Mèo AI Assistant 🐱  
**Date**: 2025-10-20  
**Version**: 1.0.0

