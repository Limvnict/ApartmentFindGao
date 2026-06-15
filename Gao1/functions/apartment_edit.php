<?php
session_start();
include '../connection/dbconn.php';

if (isset($_POST['edit_apartment']) && isset($conn)) {
    $apartment_id   = $_POST['id'];
    $Apt_name        = $_POST['Apt_name'];
    $location    = $_POST['location'];
    $price       = $_POST['price'];
    $type        = $_POST['type'];
    $bedrooms    = $_POST['bedrooms'];
    $bathrooms   = $_POST['bathrooms'];
    $sqm         = $_POST['sqm'];
    $description = $_POST['description'];
    $convenience   = $_POST['convenience'];
    $status      = $_POST['status'];

    $query = "UPDATE `apartment` SET `Apt_name`='$Apt_name', `location`='$location', `price`='$price',
              `type`='$type', `bedrooms`='$bedrooms', `bathrooms`='$bathrooms', `sqm`='$sqm',
              `description`='$description', `convenience`='$convenience', `status`='$status'
              WHERE apartment_id = $apartment_id";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Editing Success!!!'); window.location.href='../views/landlord_dashboard.php';</script>";
    } else {
        echo "<script>alert('Editing Unsuccessful!!!'); window.location.href='../views/landlord_dashboard.php';</script>";
    }
}
