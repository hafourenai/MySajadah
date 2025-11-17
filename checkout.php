<?php
header('Content-Type: application/json');


$host = "localhost";
$username = "root";
$password = "";
$database = "mysajadah";
$port = 8111;

$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    echo json_encode([
        'success' => false,
        'message' => 'Koneksi database gagal: ' . $conn->connect_error
    ]);
    exit;
}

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
$total = (float)$data['total'];

$items = json_encode($data['items']);

$sql = "INSERT INTO orders (
    order_number, 
    customer_name, 
    customer_email, 
    customer_phone, 
    shipping_address,
    payment_method,
    items,             
    total_amount,
    status,
    created_at
) VALUES (
    '$orderNumber',
    '$customerName',
    '$customerEmail',
    '$customerPhone',
    '$customerAddress',
    '$paymentMethod',
    '$items',          
    $total,
    'pending',
    NOW()
)";

if ($conn->query($sql) === TRUE) {
    echo json_encode([
        'success' => true,
        'orderNumber' => $orderNumber,
        'customer' => $data['customer'],
        'items' => $data['items'],
        'total' => $total,
        'message' => 'Pesanan berhasil dibuat'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Gagal menyimpan pesanan: ' . $conn->error
    ]);
}

$conn->close();
?>