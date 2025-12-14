<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Debug Information</h1>";

echo "<h2>PHP Version</h2>";
echo "<p>" . PHP_VERSION . "</p>";

echo "<h2>Session Data</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h2>Database Connection</h2>";
try {
    require_once __DIR__ . '/config/config.php';
    require_once __DIR__ . '/includes/db.php';
    echo "<p style='color: green;'>✓ Database connected successfully</p>";
    echo "<p>Database: " . DB_NAME . "</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database connection failed: " . $e->getMessage() . "</p>";
}

echo "<h2>Auth Class</h2>";
try {
    require_once __DIR__ . '/includes/Auth.php';
    echo "<p style='color: green;'>✓ Auth class loaded</p>";
    echo "<p>Logged in: " . (Auth::isLoggedIn() ? 'Yes' : 'No') . "</p>";
    echo "<p>Is Admin: " . (Auth::isAdmin() ? 'Yes' : 'No') . "</p>";
    if (Auth::isLoggedIn()) {
        echo "<p>Current User:</p>";
        echo "<pre>";
        print_r(Auth::getCurrentUser());
        echo "</pre>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Auth class error: " . $e->getMessage() . "</p>";
}

echo "<h2>File Checks</h2>";
$files = [
    'config/config.php',
    'includes/db.php',
    'includes/Auth.php',
    'admin/dashboard.php',
    'admin/invoices.php',
    'login.php',
    'index.php'
];

foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        echo "<p style='color: green;'>✓ $file exists</p>";
    } else {
        echo "<p style='color: red;'>✗ $file NOT FOUND</p>";
    }
}

echo "<h2>Users Table Check</h2>";
try {
    $result = $conn->query("SELECT COUNT(*) as count FROM users");
    $row = $result->fetch_assoc();
    echo "<p style='color: green;'>✓ Users table exists with " . $row['count'] . " users</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Users table error: " . $e->getMessage() . "</p>";
}

echo "<h2>Invoices Table Check</h2>";
try {
    $result = $conn->query("SELECT COUNT(*) as count FROM invoices");
    $row = $result->fetch_assoc();
    echo "<p style='color: green;'>✓ Invoices table exists with " . $row['count'] . " invoices</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Invoices table error: " . $e->getMessage() . "</p>";
}
?>
