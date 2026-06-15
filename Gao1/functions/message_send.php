<?php
session_start();
include '../connection/dbconn.php';

$sender_id = $_SESSION['user_id'];
$receiver_id = $_POST['receiver_id'];

/* FIX SPECIAL CHARACTERS */
$message = mysqli_real_escape_string($conn, $_POST['message']);

$query = "INSERT INTO messages (sender_id, receiver_id, message)
          VALUES ('$sender_id', '$receiver_id', '$message')";

mysqli_query($conn, $query);

header("Location: ../views/landlord_messages.php?user_id=$receiver_id");
exit;
?>