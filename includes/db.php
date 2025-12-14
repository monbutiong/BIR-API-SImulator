<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/config.php';

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    $error_msg = 'Database connection failed: ' . $conn->connect_error;
    
    // Check if this is an API request
    if (strpos($_SERVER['REQUEST_URI'], '/api/') !== false) {
        header('Content-Type: application/json');
        die(json_encode(['status' => 'error', 'message' => $error_msg]));
    }
    
    // For regular pages, show HTML error
    die('
    <html>
    <head><title>Database Error</title></head>
    <body style="font-family: Arial; padding: 40px; text-align: center;">
        <h1>❌ Database Connection Error</h1>
        <p style="color: red; font-size: 16px;">' . htmlspecialchars($error_msg) . '</p>
        <p style="font-size: 14px; color: #666;">
            <strong>To fix this:</strong><br>
            1. Open http://localhost/phpmyadmin<br>
            2. Create a new database called: <strong>bir_simulator</strong><br>
            3. Go to the SQL tab<br>
            4. Paste the contents of <strong>database_setup.sql</strong><br>
            5. Click Execute<br>
            6. Refresh this page
        </p>
    </body>
    </html>
    ');
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Set timezone
date_default_timezone_set('Asia/Manila');
