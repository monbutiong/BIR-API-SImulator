<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit;
}

// Get the raw JSON input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validate required fields
if (!$data) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON']);
    exit;
}

// Validate required data
$required_fields = ['CompInvoiceId', 'SellerInfo', 'BuyerInfo', 'ItemList'];
$missing_fields = [];

foreach ($required_fields as $field) {
    if (!isset($data[$field])) {
        $missing_fields[] = $field;
    }
}

if (!empty($missing_fields)) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing required fields: ' . implode(', ', $missing_fields)
    ]);
    exit;
}

try {
    // For demo purposes, we'll use a default user if not authenticated
    // In production, verify the API key or user session
    $user_id = 1; // Default to first user (admin)
    $invoice_number = $data['CompInvoiceId'];
    $invoice_json = json_encode($data);
    $eis_unique_id = $data['EisUniqueId'] ?? '';
    $seller_tin = $data['SellerInfo']['Tin'] ?? '';
    $buyer_tin = $data['BuyerInfo']['Tin'] ?? '';
    $buyer_name = $data['BuyerInfo']['RegNm'] ?? '';
    $total_amount = $data['NetAmtPay'] ?? 0;
    $vat_amount = $data['VATAmt'] ?? 0;

    // Check if invoice already exists
    $check_stmt = $conn->prepare("SELECT id FROM invoices WHERE invoice_number = ?");
    $check_stmt->bind_param("s", $invoice_number);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        http_response_code(409);
        echo json_encode([
            'status' => 'error',
            'message' => 'Invoice number already exists'
        ]);
        $check_stmt->close();
        exit;
    }
    $check_stmt->close();

    // Insert invoice into database
    $stmt = $conn->prepare("
        INSERT INTO invoices (
            user_id, invoice_number, invoice_json, eis_unique_id,
            seller_tin, buyer_tin, buyer_name, total_amount, vat_amount
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "issssssdd",
        $user_id,
        $invoice_number,
        $invoice_json,
        $eis_unique_id,
        $seller_tin,
        $buyer_tin,
        $buyer_name,
        $total_amount,
        $vat_amount
    );

    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode([
            'status' => 'success',
            'message' => 'Invoice saved successfully',
            'data' => [
                'invoice_id' => $conn->insert_id,
                'invoice_number' => $invoice_number,
                'eis_unique_id' => $eis_unique_id
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to save invoice: ' . $stmt->error
        ]);
    }

    $stmt->close();

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}

$conn->close();
