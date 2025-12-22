<?php
require_once 'config.php';

$name = "Admin";
$email = "admin@mysajadah.id";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role = "admin";

$sql = "INSERT IGNORE INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";

if ($conn->query($sql) === TRUE) {
    if ($conn->affected_rows > 0) {
        echo "Admin user created successfully.<br>";
        echo "Email: admin@mysajadah.id<br>";
        echo "Password: admin123";
    } else {
        echo "Admin user already exists.";
    }
} else {
    echo "Error creating admin user: " . $conn->error;
}

$conn->close();
?>
    