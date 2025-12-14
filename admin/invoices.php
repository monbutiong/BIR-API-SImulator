<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/Auth.php';

// Check if user is logged in and is admin
if (!Auth::isLoggedIn()) {
    header('Location: /bir-simulator/login.php');
    exit();
}

if (!Auth::isAdmin()) {
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Access Denied</title>
        <style>
            body { font-family: Arial; text-align: center; padding: 50px; background: #f5f5f5; }
            .error-box { background: white; padding: 40px; border-radius: 10px; max-width: 500px; margin: 0 auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
            h1 { color: #dc3545; }
            a { color: #667eea; text-decoration: none; font-weight: bold; }
        </style>
    </head>
    <body>
        <div class="error-box">
            <h1>🔒 Access Denied</h1>
            <p>You need <strong>admin</strong> privileges to access this page.</p>
            <p>Your role: <strong>' . htmlspecialchars($_SESSION['role']) . '</strong></p>
            <p><a href="/bir-simulator/index.php">← Back to Home</a> | <a href="/bir-simulator/admin/logout.php">Logout</a></p>
        </div>
    </body>
    </html>';
    exit();
}

$current_user = Auth::getCurrentUser();
$error = '';
$success = '';

// Handle invoice status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status' && isset($_POST['invoice_id'], $_POST['status'])) {
        $invoice_id = intval($_POST['invoice_id']);
        $status = $_POST['status'];

        $allowed_statuses = ['pending', 'approved', 'rejected'];
        if (!in_array($status, $allowed_statuses)) {
            $error = "Invalid status";
        } else {
            $stmt = $conn->prepare("UPDATE invoices SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $status, $invoice_id);

            if ($stmt->execute()) {
                $success = "Invoice status updated successfully";
            } else {
                $error = "Failed to update invoice status";
            }
            $stmt->close();
        }
    } elseif ($_POST['action'] === 'delete_invoice' && isset($_POST['invoice_id'])) {
        $invoice_id = intval($_POST['invoice_id']);

        $stmt = $conn->prepare("DELETE FROM invoices WHERE id = ?");
        $stmt->bind_param("i", $invoice_id);

        if ($stmt->execute()) {
            $success = "Invoice deleted successfully";
        } else {
            $error = "Failed to delete invoice";
        }
        $stmt->close();
    }
}

// Get all invoices with user information
$invoices_result = $conn->query("
    SELECT 
        i.id, i.invoice_number, i.buyer_name, i.seller_tin, i.buyer_tin,
        i.total_amount, i.vat_amount, i.status, i.created_at,
        u.username
    FROM invoices i
    LEFT JOIN users u ON i.user_id = u.id
    ORDER BY i.created_at DESC
");

$invoices = [];
if ($invoices_result) {
    while ($row = $invoices_result->fetch_assoc()) {
        $invoices[] = $row;
    }
}

// Get statistics
$stats = [
    'total' => count($invoices),
    'pending' => 0,
    'approved' => 0,
    'rejected' => 0,
    'total_amount' => 0
];

foreach ($invoices as $invoice) {
    $stats[$invoice['status']]++;
    $stats['total_amount'] += (float)$invoice['total_amount'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoices - BIR Simulator Admin</title>
    <link rel="icon" type="image/png" href="../logo-bir.png">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 24px;
            color: #333;
        }

        header .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        header .user-info span {
            color: #666;
            font-size: 14px;
        }

        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-danger {
            background: #ff6b6b;
            color: white;
        }

        .btn-danger:hover {
            background: #ee5a52;
        }

        .btn-secondary {
            background: #999;
            color: white;
        }

        .btn-secondary:hover {
            background: #777;
        }

        nav {
            background: white;
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        nav a {
            margin-right: 20px;
            text-decoration: none;
            color: #667eea;
            font-weight: 500;
        }

        nav a:hover {
            color: #764ba2;
        }

        nav a.active {
            color: #764ba2;
            border-bottom: 2px solid #764ba2;
            padding-bottom: 5px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-card h3 {
            color: #999;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .stat-card .value {
            font-size: 32px;
            font-weight: 700;
            color: #333;
        }

        .stat-card.total .value {
            color: #667eea;
        }

        .stat-card.pending .value {
            color: #ffa500;
        }

        .stat-card.approved .value {
            color: #28a745;
        }

        .stat-card.rejected .value {
            color: #dc3545;
        }

        .card {
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .card h2 {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-error {
            background-color: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }

        .alert-success {
            background-color: #efe;
            color: #3c3;
            border: 1px solid #cfc;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background: #f9f9f9;
        }

        table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #eee;
        }

        table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        table tbody tr:hover {
            background: #fafafa;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-pending {
            background: #fff3cd;
            color: #856404;
        }

        .badge-approved {
            background: #d4edda;
            color: #155724;
        }

        .badge-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .text-muted {
            color: #999;
            font-size: 13px;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .action-buttons .btn {
            padding: 6px 10px;
            font-size: 11px;
        }

        .action-buttons select {
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 11px;
            cursor: pointer;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .empty-state p {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div style="display: flex; align-items: center; gap: 10px;">
                <img src="../logo-bir.png" alt="BIR Logo" style="height: 40px;">
                <h1>BIR Simulator Admin</h1>
            </div>
            <div class="user-info">
                <span>Welcome, <strong><?php echo htmlspecialchars($current_user['username']); ?></strong></span>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </header>

        <nav>
            <a href="dashboard.php">Users</a>
            <a href="invoices.php" class="active">Invoices</a>
            <a href="../simulator.php">Invoice Simulator</a>
        </nav>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="stats">
            <div class="stat-card total">
                <h3>Total Invoices</h3>
                <div class="value"><?php echo $stats['total']; ?></div>
            </div>
            <div class="stat-card pending">
                <h3>Pending</h3>
                <div class="value"><?php echo $stats['pending']; ?></div>
            </div>
            <div class="stat-card approved">
                <h3>Approved</h3>
                <div class="value"><?php echo $stats['approved']; ?></div>
            </div>
            <div class="stat-card rejected">
                <h3>Rejected</h3>
                <div class="value"><?php echo $stats['rejected']; ?></div>
            </div>
        </div>

        <div class="card">
            <h2>Invoices List</h2>

            <?php if (empty($invoices)): ?>
                <div class="empty-state">
                    <p>No invoices found</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Invoice No</th>
                            <th>Buyer Name</th>
                            <th>Amount</th>
                            <th>VAT</th>
                            <th>Status</th>
                            <th>Submitted By</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($invoices as $invoice): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($invoice['invoice_number']); ?></strong>
                                </td>
                                <td><?php echo htmlspecialchars($invoice['buyer_name'] ?? 'N/A'); ?></td>
                                <td>₱ <?php echo number_format($invoice['total_amount'], 2); ?></td>
                                <td>₱ <?php echo number_format($invoice['vat_amount'], 2); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $invoice['status']; ?>">
                                        <?php echo ucfirst($invoice['status']); ?>
                                    </span>
                                </td>
                                <td class="text-muted"><?php echo htmlspecialchars($invoice['username'] ?? 'N/A'); ?></td>
                                <td class="text-muted">
                                    <?php echo date('M d, Y h:i A', strtotime($invoice['created_at'])); ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="invoice_id" value="<?php echo $invoice['id']; ?>">
                                            <select name="status" onchange="this.form.submit()">
                                                <option value="">Change Status</option>
                                                <option value="pending" <?php echo $invoice['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="approved" <?php echo $invoice['status'] === 'approved' ? 'selected' : ''; ?>>Approved</option>
                                                <option value="rejected" <?php echo $invoice['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                            </select>
                                        </form>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                                            <input type="hidden" name="action" value="delete_invoice">
                                            <input type="hidden" name="invoice_id" value="<?php echo $invoice['id']; ?>">
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
