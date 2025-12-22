<?php
header('Content-Type: application/json');
require_once 'config.php';
session_start();

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

$email = $conn->real_escape_string($data['email']);
$password = $data['password'];


$sql = "SELECT id, name, email, password, phone, address, role FROM users WHERE email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];
        
        // Don't send password back
        unset($user['password']);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Login successful',
            'user' => $user,
            'redirect' => ($user['role'] === 'admin') ? 'view_orders.php' : 'index.php'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid password']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'User not found']);
}

$conn->close();
?>
