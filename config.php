<?php
$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "blog";
$port = 3306; // change to 3307 if your MySQL uses 3307

$conn = new mysqli($host, $user, $password, $database, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
