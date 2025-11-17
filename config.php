<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "mysajadah";
$port = 8111;

$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}


?>