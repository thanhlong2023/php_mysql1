<?php
include 'db.php';

if (isset($_POST['save_edit'])) {
    $id = (int) $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $age = (int) $_POST['age'];
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Cập nhật thông tin vào MySQL [cite: 192-194]
    $sql = "UPDATE users SET name='$name', age='$age', email='$email' WHERE id=$id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }
}
?>