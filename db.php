<?php
$host = "localhost";
$user = "root";
$pass = "123456";
$dbname = "php1";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
