<?php
// functions.php
function getDBConnection() {
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "mysajadah";
    $port = 8111;
    
    $conn = new mysqli($host, $username, $password, $database, $port);
    
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }
    
    return $conn;
}
?>