<?php
header('Content-Type: application/json');
require_once 'config.php';
session_start();

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    echo json_encode([
        'success' => false,
        'message' => 'Data tidak valid'
    ]);
    exit;
}

$orderNumber = 'YS-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

$customerName = $conn->real_escape_string($data['customer']['name']);
$customerEmail = $conn->real_escape_string($data['customer']['email']);
$customerPhone = $conn->real_escape_string($data['customer']['phone']);
$customerAddress = $conn->real_escape_string($data['customer']['address']);
$paymentMethod = $conn->real_escape_string($data['customer']['payment']);
$total = (float)$data['total']; // This should be calculated on server side for security, but for now we follow existing pattern

$userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'NULL';

// Start Transaction
$conn->begin_transaction();

try {
    $sql = "INSERT INTO orders (
        user_id,
        order_number, 
        customer_name, 
        customer_email, 
        customer_phone, 
        shipping_address,
        payment_method,
        total_amount,
        status,
        created_at
    ) VALUES (
        $userId,
        '$orderNumber',
        '$customerName',
        '$customerEmail',
        '$customerPhone',
        '$customerAddress',
        '$paymentMethod',
        $total,
        'pending',
        NOW()
    )";

    if (!$conn->query($sql)) {
        throw new Exception("Gagal menyimpan pesanan: " . $conn->error);
    }
    
    $orderId = $conn->insert_id;
    
    // Insert Order Items
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($data['items'] as $item) {
        $productId = $item['id'];
        $productName = $item['name'];
        $productPrice = $item['price'];
        $quantity = isset($item['quantity']) ? $item['quantity'] : 1;
        
        $stmt->bind_param("iisdi", $orderId, $productId, $productName, $productPrice, $quantity);
        if (!$stmt->execute()) {
             throw new Exception("Gagal menyimpan detail pesanan: " . $stmt->error);
        }
    }
    
    $conn->commit();
    
    echo json_encode([
        'success' => true,
        'orderNumber' => $orderNumber,
        'customer' => $data['customer'],
        'items' => $data['items'],
        'total' => $total,
        'message' => 'Pesanan berhasil dibuat'
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

$conn->close();
?>