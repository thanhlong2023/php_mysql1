<?php
include 'db.php';
if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $email = $_POST['email'];

    $sql = "INSERT INTO users (name, age, email, created) VALUES ('$name', '$age', '$email', NOW())";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
    }
}
?>