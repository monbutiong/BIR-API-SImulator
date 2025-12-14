<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/Auth.php';

$is_logged_in = Auth::isLoggedIn();
$current_user = Auth::getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BIR Simulator - Home</title>
    <link rel="icon" type="image/png" href="logo-bir.png">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            color: white;
            font-size: 24px;
        }

        header .buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-primary {
            background: white;
            color: #667eea;
            font-weight: 600;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-secondary {
            background: transparent;
            color: white;
            border: 1px solid white;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .hero {
            text-align: center;
            color: white;
            max-width: 800px;
        }

        .hero h2 {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 50px;
        }

        .feature {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .feature h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .feature p {
            font-size: 14px;
            opacity: 0.8;
        }

        .cta {
            margin-top: 40px;
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cta .btn {
            padding: 15px 30px;
            font-size: 16px;
        }

        footer {
            background: rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            color: white;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <header>
        <h1><img src="logo-bir.png" style="height: 40px; vertical-align: middle; margin-right: 10px;" /> BIR Simulator</h1>
        <div class="buttons">
            <?php if ($is_logged_in): ?>
                <span style="color: white; margin-right: 10px;">Welcome, <?php echo htmlspecialchars($current_user['username']); ?></span>
                <a href="admin/dashboard.php" class="btn btn-primary">Admin Dashboard</a>
                <a href="admin/logout.php" class="btn btn-secondary">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary">Login</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="container">
        <div class="hero">
            <h2>Invoice Management System</h2>
            <p>A simple BIR simulator for managing and tracking invoices with API integration</p>

            <div class="features">
                <div class="feature">
                    <h3>📝 Invoice Management</h3>
                    <p>Submit, track, and manage invoices with ease</p>
                </div>
                <div class="feature">
                    <h3>👥 User Management</h3>
                    <p>Register users and manage access control</p>
                </div>
                <div class="feature">
                    <h3>📊 Admin Dashboard</h3>
                    <p>Monitor invoices and user activity</p>
                </div>
                <div class="feature">
                    <h3>🔌 API Integration</h3>
                    <p>Easy API endpoint for invoice submission</p>
                </div>
            </div>

            <div class="cta">
                <?php if (!$is_logged_in): ?>
                    <a href="login.php" class="btn btn-primary">Get Started</a>
                    <a href="README.md" class="btn btn-secondary">View Documentation</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 BIR Simulator. All rights reserved.</p>
    </footer>
</body>
</html>
