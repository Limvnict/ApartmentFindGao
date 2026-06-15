<?php
include '../connection/dbconn.php';

if (isset($_POST['register']) && isset($conn)) {
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO `users`(`full_name`, `email`, `password`, `role`)
              VALUES ('$fullname','$email','$hash','$role')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Registration Success!!!'); window.location.href='../index.php';</script>";
    } else {
        echo "<script>alert('Registration Unsuccessful!!!'); window.location.href='../registration.php';</script>";
    }
}
