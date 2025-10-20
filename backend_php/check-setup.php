<?php
/**
 * Setup Checker - Kiểm tra môi trường và cấu hình
 * Chạy file này để kiểm tra xem hệ thống đã sẵn sàng chưa
 */

echo "=================================================\n";
echo "   PHONE STORE API - SETUP CHECKER 🐱\n";
echo "=================================================\n\n";

$errors = [];
$warnings = [];
$success = [];

// 1. Check PHP Version
echo "1. Checking PHP Version...\n";
$phpVersion = phpversion();
if (version_compare($phpVersion, '7.4.0', '>=')) {
    $success[] = "✅ PHP Version: $phpVersion (OK)";
} else {
    $errors[] = "❌ PHP Version: $phpVersion (Need 7.4+)";
}

// 2. Check Required Extensions
echo "2. Checking PHP Extensions...\n";
$requiredExtensions = ['pdo', 'pdo_mysql', 'mbstring', 'json', 'openssl'];

foreach ($requiredExtensions as $ext) {
    if (extension_loaded($ext)) {
        $success[] = "✅ Extension '$ext' is loaded";
    } else {
        $errors[] = "❌ Extension '$ext' is NOT loaded";
    }
}

// 3. Check Composer
echo "3. Checking Composer...\n";
exec('composer --version 2>&1', $composerOutput, $composerReturn);
if ($composerReturn === 0) {
    $success[] = "✅ Composer is installed";
} else {
    $warnings[] = "⚠️  Composer not found in PATH (but may be installed)";
}

// 4. Check vendor/autoload.php
echo "4. Checking Dependencies...\n";
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    $success[] = "✅ Dependencies installed (vendor/autoload.php exists)";
} else {
    $errors[] = "❌ Dependencies NOT installed. Run: composer install";
}

// 5. Check .env file
echo "5. Checking Configuration...\n";
if (file_exists(__DIR__ . '/.env')) {
    $success[] = "✅ .env file exists";
    
    // Parse .env
    $envContent = file_get_contents(__DIR__ . '/.env');
    if (strpos($envContent, 'DB_NAME') !== false) {
        $success[] = "✅ .env contains DB_NAME";
    } else {
        $warnings[] = "⚠️  .env missing DB_NAME";
    }
    
    if (strpos($envContent, 'JWT_SECRET') !== false) {
        $success[] = "✅ .env contains JWT_SECRET";
    } else {
        $warnings[] = "⚠️  .env missing JWT_SECRET";
    }
} else {
    $warnings[] = "⚠️  .env file not found. Copy from .env.example";
}

// 6. Check Database Connection
echo "6. Checking Database Connection...\n";
try {
    // Load .env
    if (file_exists(__DIR__ . '/.env')) {
        $lines = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) continue;
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                putenv(trim($key) . '=' . trim($value));
            }
        }
    }
    
    $host = getenv('DB_HOST') ?: 'localhost';
    $port = getenv('DB_PORT') ?: '3306';
    $dbname = getenv('DB_NAME') ?: 'phone_store';
    $username = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASSWORD') ?: '';
    
    $dsn = "mysql:host=$host;port=$port;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 5
    ]);
    
    $success[] = "✅ MySQL connection successful";
    
    // Check if database exists
    $stmt = $pdo->query("SHOW DATABASES LIKE '$dbname'");
    if ($stmt->rowCount() > 0) {
        $success[] = "✅ Database '$dbname' exists";
        
        // Check tables
        $pdo->exec("USE $dbname");
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (count($tables) > 0) {
            $success[] = "✅ Database has " . count($tables) . " tables";
            
            $requiredTables = ['users', 'products', 'categories', 'orders', 'cart'];
            $missingTables = array_diff($requiredTables, $tables);
            
            if (empty($missingTables)) {
                $success[] = "✅ All required tables exist";
            } else {
                $warnings[] = "⚠️  Missing tables: " . implode(', ', $missingTables);
            }
        } else {
            $warnings[] = "⚠️  Database is empty. Import schema.sql";
        }
    } else {
        $warnings[] = "⚠️  Database '$dbname' does not exist. Create it first.";
    }
    
} catch (PDOException $e) {
    $errors[] = "❌ Database connection failed: " . $e->getMessage();
}

// 7. Check File Permissions
echo "7. Checking File Permissions...\n";
$writableDirs = ['logs', 'uploads'];
foreach ($writableDirs as $dir) {
    $path = __DIR__ . '/' . $dir;
    if (!file_exists($path)) {
        @mkdir($path, 0755, true);
    }
    
    if (is_writable($path)) {
        $success[] = "✅ Directory '$dir' is writable";
    } else {
        $warnings[] = "⚠️  Directory '$dir' is not writable";
    }
}

// 8. Check Routes Files
echo "8. Checking Routes Files...\n";
$routeFiles = ['auth.php', 'users.php', 'categories.php', 'products.php', 'cart.php', 'orders.php', 'reviews.php', 'admin.php'];
$missingRoutes = [];

foreach ($routeFiles as $file) {
    if (file_exists(__DIR__ . '/routes/' . $file)) {
        $success[] = "✅ Route file 'routes/$file' exists";
    } else {
        $missingRoutes[] = $file;
    }
}

if (!empty($missingRoutes)) {
    $errors[] = "❌ Missing route files: " . implode(', ', $missingRoutes);
}

// 9. Check Core Files
echo "9. Checking Core Files...\n";
$coreFiles = [
    'config/database.php',
    'middleware/auth.php',
    'utils/helpers.php',
    'index.php'
];

foreach ($coreFiles as $file) {
    if (file_exists(__DIR__ . '/' . $file)) {
        $success[] = "✅ Core file '$file' exists";
    } else {
        $errors[] = "❌ Missing core file: $file";
    }
}

// Print Results
echo "\n=================================================\n";
echo "   RESULTS\n";
echo "=================================================\n\n";

if (!empty($success)) {
    echo "✅ SUCCESS (" . count($success) . "):\n";
    foreach ($success as $msg) {
        echo "   $msg\n";
    }
    echo "\n";
}

if (!empty($warnings)) {
    echo "⚠️  WARNINGS (" . count($warnings) . "):\n";
    foreach ($warnings as $msg) {
        echo "   $msg\n";
    }
    echo "\n";
}

if (!empty($errors)) {
    echo "❌ ERRORS (" . count($errors) . "):\n";
    foreach ($errors as $msg) {
        echo "   $msg\n";
    }
    echo "\n";
}

// Final Status
echo "=================================================\n";
if (empty($errors)) {
    if (empty($warnings)) {
        echo "🎉 PERFECT! Everything is ready!\n";
        echo "\nYou can start the server:\n";
        echo "   php -S localhost:8000\n";
    } else {
        echo "✅ GOOD! System is ready with minor warnings.\n";
        echo "\nYou can start the server:\n";
        echo "   php -S localhost:8000\n";
    }
} else {
    echo "❌ FAILED! Please fix the errors above.\n";
    echo "\nCommon fixes:\n";
    echo "   1. Run: composer install\n";
    echo "   2. Copy .env.example to .env\n";
    echo "   3. Create database and import schema\n";
    echo "   4. Enable required PHP extensions\n";
}
echo "=================================================\n";

// Return exit code
exit(empty($errors) ? 0 : 1);

