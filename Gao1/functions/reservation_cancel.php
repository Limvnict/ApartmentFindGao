<?php
session_start();
include '../connection/dbconn.php';

if (isset($_GET['id']) && isset($conn)) {
    $id = $_GET['id'];
    $res = mysqli_query($conn, "SELECT apartment_id FROM reservations WHERE id=$id");
    $row = mysqli_fetch_assoc($res);

    $sql = "DELETE FROM `reservations` WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        if ($row) {
            mysqli_query($conn, "UPDATE apartment SET status='Available' WHERE id=" . $row['apartment_id']);
        }
        echo "<script>alert('Reservation Cancelled!!!'); window.location.href='../views/tenant_dashboard.php';</script>";
    } else {
        echo "<script>alert('Cancellation Unsuccessful!!!'); window.location.href='../views/tenant_dashboard.php';</script>";
    }
}
