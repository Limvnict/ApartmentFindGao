<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'tenant') {
    echo "<script>alert('Access denied.'); window.location.href='../index.php';</script>";
    exit;
}
include '../connection/dbconn.php';
$uid = $_SESSION['user_id'];

$total_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM reservations WHERE tenant_id=$uid"))['c'];
$pending_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM reservations WHERE tenant_id=$uid AND status='Pending'"))['c'];
$unread_msg = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM messages WHERE receiver_id=$uid AND is_read=0"))['c'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Apartments – Gao</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>
    <nav class="nav">
        <a href="browse.php" class="logo">ApartFind <span>Gao</span></a>
        <div class="nav-links">
            <a href="browse.php" class="nav-link">Browse</a>
            <a href="../functions/logout.php" class="nav-link">Sign Out</a>
        </div>
    </nav>
    <div class="dashboard">
        <div class="sidebar">
            <div class="userbar">
                <div class="name"><?= ($_SESSION['user_name']) ?></div>
                <div class="side_role">Tenant Account</div>
            </div>
            <div>
                <a href="tenant_dashboard.php" class="item ">Dashboard</a>
                <a href="browse.php" class="item active">Find Apartments</a>
                <a href="tenant_reservations.php" class="item">My Reservations</a>
                <a href="tenant_messages.php" class="item">Messages<?= $unread_msg > 0 ? "($unread_msg)" : '' ?></a>
                <a href="../functions/logout.php" class="sidebar-item"> Sign Out</a>
            </div>
        </div>

        <div class="page">
            <div class="phead">
                <div>
                    <h1>Browse Apartments</h1>
                    <p>Find the right unit for you</p>
                </div>
            </div>
            <?php
            include '../connection/dbconn.php';
            $query = "SELECT * FROM apartment   ";
            if (isset($_GET['type'])) {
                $query = "SELECT * FROM apartment
              WHERE name = '" . $_GET['type'] . "'";
            }
            $result = mysqli_query($conn, $query);
            ?>
            <div>
                <a href="browse.php">All</a>
                <a href="browse.php?type=Studio">Studio</a>
                <a href="browse.php?type=1 Bedroom">1 Bedroom</a>
                <a href="browse.php?type=2 Bedrooms">2 Bedrooms</a>
            </div>
            <div class="apartment-container">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($apt = mysqli_fetch_assoc($result)) {
                        ?>
                        <div class="aptc">
                            <img src="../assets/<?= $apt['image'] ?>" width="200">
                            <h3><?= $apt['Apt_name'] ?></h3>
                            <p>₱<?= $apt['price'] ?>/month</p>
                            <p>Status: <?= $apt['status'] ?></p>
                            <a href="apartment_detail.php?id=<?= $apt['apartment_id'] ?>">View Details</a>
                            <?php if ($apt['status'] == 'Available') { ?>
                                <a href="reservation_form.php?id=<?= $apt['apartment_id'] ?>">Reserve</a>
                            <?php } else { ?><span>Not Available</span><?php } ?>
                        </div>
                        <?php
                    }
                } else {
                    echo "No apartments found.";
                }
                ?>
            </div>