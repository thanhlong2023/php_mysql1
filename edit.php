<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
    $user = mysqli_fetch_assoc($result);

    // Trả về dữ liệu dưới dạng JSON để JavaScript xử lý
    header('Content-Type: application/json');
    echo json_encode($user);
    exit;
}
?>