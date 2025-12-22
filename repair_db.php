<?php
require_once 'config.php';

// Fix 1: Add user_id to orders
$sql = "ALTER TABLE orders ADD COLUMN user_id INT NULL AFTER id";
if ($conn->query($sql) === TRUE) {
    echo "Added user_id column to orders table successfully.\n";
} else {
    echo "Error adding user_id (might already exist): " . $conn->error . "\n";
}

// Fix 2: Add foreign key constraint
$sql = "ALTER TABLE orders ADD CONSTRAINT fk_user_id FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL";
if ($conn->query($sql) === TRUE) {
     echo "Added foreign key constraint successfully.\n";
} else {
    echo "Error adding FK (might already exist): " . $conn->error . "\n";
}

$conn->close();
?>
