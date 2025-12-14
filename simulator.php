<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/Auth.php';

// Check if user is logged in
if (!Auth::isLoggedIn()) {
    header('Location: /bir-simulator/login.php');
    exit();
}

$current_user = Auth::getCurrentUser();
$response = '';
$invoice_data = '';

// Function to generate random invoice data
function generateRandomInvoice() {
    $invoiceNo = 'INV-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    $date = date('Ymd');
    $uniqueId = date('Ymd') . str_pad(rand(1, 99999999), 8, '0', STR_PAD_LEFT) . strtoupper(substr(md5(rand()), 0, 8));
    
    $companies = ['ABC Corporation', 'XYZ Trading Inc', 'Sample Company Ltd', 'Business Solutions Corp', 'Tech Innovations Inc'];
    $buyers = ['John Doe', 'Jane Smith', 'Robert Johnson', 'Maria Garcia', 'David Lee'];
    $items = [
        ['name' => 'Laptop Computer', 'unit' => 'PC', 'price' => rand(30000, 80000)],
        ['name' => 'Office Chair', 'unit' => 'PC', 'price' => rand(3000, 8000)],
        ['name' => 'Printer', 'unit' => 'PC', 'price' => rand(5000, 15000)],
        ['name' => 'Monitor', 'unit' => 'PC', 'price' => rand(8000, 20000)],
        ['name' => 'Keyboard', 'unit' => 'PC', 'price' => rand(500, 2000)],
        ['name' => 'Mouse', 'unit' => 'PC', 'price' => rand(300, 1500)],
        ['name' => 'Desk', 'unit' => 'PC', 'price' => rand(5000, 15000)],
        ['name' => 'Office Supplies', 'unit' => 'BX', 'price' => rand(500, 2000)]
    ];
    
    // Generate random items
    $itemList = [];
    $numItems = rand(1, 4);
    $totalNet = 0;
    
    for ($i = 0; $i < $numItems; $i++) {
        $item = $items[array_rand($items)];
        $qty = rand(1, 20);
        $unitCost = $item['price'];
        $salesAmt = $qty * $unitCost;
        $discount = rand(0, 1) ? (float)rand(0, (int)($salesAmt * 0.1)) : 0.0;
        $netSales = $salesAmt - $discount;
        $totalNet += $netSales;
        
        $itemList[] = [
            'Nm' => 'ITEM' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
            'Desc' => $item['name'],
            'Qty' => $qty,
            'Unit' => $item['unit'],
            'UnitCost' => $unitCost,
            'SalesAmt' => $salesAmt,
            'RegDscntAmt' => round($discount, 2),
            'SpeDscntAmt' => 0,
            'NetSales' => $netSales
        ];
    }
    
    $vat = round($totalNet * 0.12, 2);
    $total = $totalNet + $vat;
    
    $invoice = [
        'CompInvoiceId' => $invoiceNo,
        'IssueDtm' => $date,
        'EisUniqueId' => $uniqueId,
        'CorrYN' => 'N',
        'TransClass' => '01',
        'DocType' => '01',
        'Rmk1' => 'Generated test invoice',
        'SellerInfo' => [
            'Tin' => rand(100000000000, 999999999999) . '',
            'BranchCd' => str_pad(rand(1, 999), 6, '0', STR_PAD_LEFT),
            'Type' => '0',
            'RegNm' => $companies[array_rand($companies)],
            'BusinessNm' => $companies[array_rand($companies)],
            'Email' => 'sales@company' . rand(1, 999) . '.com',
            'RegAddr' => rand(1, 999) . ' Main Street, ' . ['Manila', 'Quezon City', 'Makati', 'Cebu', 'Davao'][array_rand(['Manila', 'Quezon City', 'Makati', 'Cebu', 'Davao'])]
        ],
        'BuyerInfo' => [
            'Tin' => rand(100000000000, 999999999999) . '',
            'BranchCd' => str_pad(rand(1, 999), 6, '0', STR_PAD_LEFT),
            'RegNm' => $buyers[array_rand($buyers)],
            'BusinessNm' => $buyers[array_rand($buyers)] . ' Enterprises',
            'Email' => strtolower(str_replace(' ', '', $buyers[array_rand($buyers)])) . '@email.com',
            'RegAddr' => rand(1, 999) . ' Oak Street, ' . ['Pasig', 'Taguig', 'Paranaque', 'Las Pinas', 'Muntinlupa'][array_rand(['Pasig', 'Taguig', 'Paranaque', 'Las Pinas', 'Muntinlupa'])]
        ],
        'ItemList' => $itemList,
        'TotNetItemSales' => $totalNet,
        'Discount' => [
            'ScAmt' => 0,
            'PwdAmt' => 0,
            'RegAmt' => 0,
            'SpeAmt' => 0
        ],
        'OtherTaxRev' => 0,
        'TotNetSalesAftDisct' => $totalNet,
        'VATAmt' => $vat,
        'WithholdIncome' => 0,
        'WithholdBusVAT' => 0,
        'WithholdBusPT' => 0,
        'OtherNonTaxCharge' => 0,
        'NetAmtPay' => $total,
        'PtuNum' => rand(1, 9999999999)
    ];
    
    return $invoice;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'generate') {
        $invoice_data = json_encode(generateRandomInvoice(), JSON_PRETTY_PRINT);
    } elseif ($_POST['action'] === 'send') {
        $invoice = json_decode($_POST['invoice_data'], true);
        
        // Send to API
        $url = 'http://localhost/bir-simulator/api/receive_invoice.php';
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $_POST['invoice_data']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        
        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        $response = [
            'status' => $httpCode,
            'response' => json_decode($result, true)
        ];
        
        $invoice_data = $_POST['invoice_data'];
    }
}

// Auto-generate on page load if empty
if (empty($invoice_data)) {
    $invoice_data = json_encode(generateRandomInvoice(), JSON_PRETTY_PRINT);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Simulator - BIR Simulator</title>
    <link rel="icon" type="image/png" href="logo-bir.png">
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
            max-width: 1400px;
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

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .btn {
            padding: 10px 20px;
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

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .card h2 {
            font-size: 18px;
            color: #333;
            margin-bottom: 15px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        textarea {
            width: 100%;
            height: 500px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            resize: vertical;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .response-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #667eea;
            margin-top: 15px;
        }

        .response-box.success {
            border-left-color: #28a745;
            background: #d4edda;
        }

        .response-box.error {
            border-left-color: #dc3545;
            background: #f8d7da;
        }

        .response-box h3 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .response-box pre {
            background: white;
            padding: 10px;
            border-radius: 3px;
            overflow-x: auto;
            font-size: 12px;
        }

        nav {
            background: white;
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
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

        @media (max-width: 1024px) {
            .main-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div style="display: flex; align-items: center; gap: 10px;">
                <img src="logo-bir.png" alt="BIR Logo" style="height: 40px;">
                <h1>Invoice Simulator</h1>
            </div>
            <div class="user-info">
                <span>👤 <?php echo htmlspecialchars($current_user['username']); ?></span>
                <a href="index.php" class="btn btn-secondary">Home</a>
                <?php if (Auth::isAdmin()): ?>
                    <a href="admin/dashboard.php" class="btn btn-primary">Admin</a>
                <?php endif; ?>
                <a href="admin/logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </header>

        <nav>
            <a href="index.php">Home</a>
            <a href="simulator.php" class="active">Invoice Simulator</a>
            <?php if (Auth::isAdmin()): ?>
                <a href="admin/dashboard.php">Users</a>
                <a href="admin/invoices.php">Invoices</a>
            <?php endif; ?>
        </nav>

        <div class="main-content">
            <div class="card">
                <h2>📝 Invoice JSON Data</h2>
                <form method="POST">
                    <textarea name="invoice_data" id="invoice_data"><?php echo htmlspecialchars($invoice_data); ?></textarea>
                    <div class="button-group">
                        <button type="submit" name="action" value="generate" class="btn btn-secondary">🎲 Generate New Random Invoice</button>
                        <button type="submit" name="action" value="send" class="btn btn-success">🚀 Send to API</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <h2>📊 API Response</h2>
                
                <?php if (!empty($response)): ?>
                    <div class="response-box <?php echo $response['status'] >= 200 && $response['status'] < 300 ? 'success' : 'error'; ?>">
                        <h3>HTTP Status: <?php echo $response['status']; ?></h3>
                        <pre><?php echo json_encode($response['response'], JSON_PRETTY_PRINT); ?></pre>
                    </div>
                <?php else: ?>
                    <p style="color: #999; text-align: center; padding: 40px;">
                        Click "Send to API" to see the response here
                    </p>
                <?php endif; ?>

                <div style="margin-top: 30px;">
                    <h3 style="font-size: 16px; margin-bottom: 10px;">📌 API Endpoint</h3>
                    <code style="background: #f8f9fa; padding: 10px; display: block; border-radius: 3px;">
                        POST http://localhost/bir-simulator/api/receive_invoice.php
                    </code>
                </div>

                <div style="margin-top: 20px;">
                    <h3 style="font-size: 16px; margin-bottom: 10px;">ℹ️ Instructions</h3>
                    <ol style="padding-left: 20px; line-height: 1.8;">
                        <li>Click "Generate New Random Invoice" to create random data</li>
                        <li>Review the JSON data on the left</li>
                        <li>Click "Send to API" to submit to the endpoint</li>
                        <li>View the response on the right</li>
                        <li><?php if (Auth::isAdmin()): ?>Check <a href="admin/invoices.php" style="color: #667eea;">Admin Invoices</a> to see saved data<?php else: ?>Admin can view saved invoices<?php endif; ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
