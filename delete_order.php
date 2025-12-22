<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit;
}

require_once 'config.php';

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($orderId <= 0) {
    header("Location: view_orders.php?error=invalid_id");
    exit;
}


$sql = "DELETE FROM orders WHERE id = $orderId";

if ($conn->query($sql) === TRUE) {
    header("Location: view_orders.php?success=deleted");
} else {
    header("Location: view_orders.php?error=delete_failed");
}

$conn->close();
?>