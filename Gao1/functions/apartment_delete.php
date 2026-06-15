<?php
include '../connection/dbconn.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM reservations WHERE apartment_id=$id");

mysqli_query($conn, "DELETE FROM apartment WHERE apartment_id=$id");

echo "<script>
        alert('Apartment Deleted');
        window.location.href='../views/landlord_listings.php';
      </script>";
?>