<?php
session_start();
include '../connection/dbconn.php';

if (isset($_POST['login']) && isset($conn)) {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $sql    = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];

            if ($user['role'] === 'admin') {
                echo "<script>alert('Login Success!!!'); window.location.href='../views/admin_dashboard.php';</script>";
            } elseif ($user['role'] === 'landlord') {
                echo "<script>alert('Login Success!!!'); window.location.href='../views/landlord_dashboard.php';</script>";
            } else {
                echo "<script>alert('Login Success!!!'); window.location.href='../views/tenant_dashboard.php';</script>";
            }
        } else {
            echo "<script>alert('Email exists but incorrect password!!!'); window.location.href='../index.php';</script>";
        }
    } else {
        echo "<script>alert('Email does not exist in the database!!!'); window.location.href='../index.php';</script>";
    }
}
