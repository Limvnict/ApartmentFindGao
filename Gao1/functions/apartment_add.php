<?php
session_start();
include '../connection/dbconn.php';

if (isset($_POST['add_apartment']) && isset($conn)) {

    $landlord_id = $_SESSION['user_id'];
    $Apt_name = $_POST['Apt_name'];
    $location = $_POST['location'];
    $price = $_POST['price'];
    $type = $_POST['type'];
    $bedrooms = $_POST['bedrooms'];
    $bathrooms = $_POST['bathrooms'];
    $sqm = $_POST['sqm'];
    $status = $_POST['status'];
    $description = $_POST['description'];
    $convenience = $_POST['convi'];
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "../assets/" . $image);

    $query = "INSERT INTO apartment(landlord_id, Apt_name, location, price, type, bedrooms, status, bathrooms, sqm, description, convenience, image)
        VALUES ('$landlord_id', '$Apt_name', '$location', '$price', '$type', '$bedrooms', '$status', '$bathrooms', '$sqm', '$description', '$convenience', '$image')";

    if (mysqli_query($conn, $query)) {

        echo "<script>
                        alert('Apartment Added Successfully!');
                        window.location.href='../views/landlord_dashboard.php';
                    </script>";

    } else {

        echo mysqli_error($conn);

    }
}
?>