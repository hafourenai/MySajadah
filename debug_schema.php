<?php
require_once 'config.php';

$result = $conn->query("SHOW COLUMNS FROM orders");
if ($result) {
    echo "Columns in 'orders' table:\n";
    while ($row = $result->fetch_assoc()) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>
