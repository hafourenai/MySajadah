<?php
// Configuration matches user's verified settings
$host = "localhost";
$username = "root";
$password = "";
$port = 8111; 

// 1. Connect to MySQL Server (no DB selected yet)
$conn = new mysqli($host, $username, $password, "", $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error . "\n");
}
echo "Connected to MySQL server successfully on port $port.\n";

// 2. Read database.sql
$sqlFile = 'database.sql';
if (!file_exists($sqlFile)) {
    die("Error: database.sql file not found.\n");
}
$sqlContent = file_get_contents($sqlFile);

// 3. Execute Multi-query
// We need to split queries because multi_query can be tricky with errors in a loop
// But database.sql usually contains standard SQL. Let's try multi_query first or split by ;

if ($conn->multi_query($sqlContent)) {
    do {
        // Store first result set
        if ($result = $conn->store_result()) {
            $result->free();
        }
        // Check for more results
        if (!$conn->more_results()) {
            break;
        }
    } while ($conn->next_result());
    
    if ($conn->errno) {
        echo "Error executing SQL: " . $conn->error . "\n";
    } else {
        echo "Database and tables created successfully.\n";
    }
} else {
    echo "Error executing SQL: " . $conn->error . "\n";
}

$conn->close();
?>
