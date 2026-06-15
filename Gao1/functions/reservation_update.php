<?php
include '../connection/dbconn.php';

if (!isset($_GET['id']) || !isset($_GET['status'])) {
    header("Location: ../views/landlord_requests.php");
    exit;
}

$id = $_GET['id'];
$status = $_GET['status'];

$get = mysqli_query($conn, "SELECT tenant_id FROM reservations WHERE id=$id");
$row = mysqli_fetch_assoc($get);

if (!$row) {
    header("Location: ../landlord/landlord_requests.php");
    exit;
}

$tenant_id = $row['tenant_id'];

mysqli_query($conn, "UPDATE reservations SET status='$status' WHERE id=$id");

if ($status == "Confirmed") {
    $msg = "Your reservation has been APPROVED.";
} else {
    $msg = "Your reservation has been DECLINED.";
}

header("Location: ../views/landlord_messages.php?user_id=$tenant_id&msg=success");
exit;
?>