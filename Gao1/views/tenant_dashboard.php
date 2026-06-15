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
    <title>Tenant Dashboard – Gao</title>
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
                <a href="tenant_dashboard.php" class="item active">Dashboard</a>
                <a href="browse.php" class="item">Find Apartments</a>
                <a href="tenant_reservations.php" class="item">My Reservations</a>
                <a href="tenant_messages.php" class="item">Messages <?= $unread_msg > 0 ? "($unread_msg)" : '' ?></a>
                <a href="../functions/logout.php" class="sidebar-item">     Sign Out</a>
            </div>
        </div>

        <div class="dash">
            <h2>Welcome, <?= $_SESSION['user_name'] ?> </h2>
            <p>Here's your reservation overview</p>

            <div class="stat">
                <div class="statc">
                    <div class="val"><?= $total_res ?></div>
                    <div class="labelc">Total Reservations</div>
                </div>
                <div class="statc">
                    <div class="val"><?= $pending_res ?></div>
                    <div class="labelc">Pending Requests</div>
                </div>
                <div class="statc">
                    <div class="val"><?= $unread_msg ?></div>
                    <div class="labelc">Unread Messages</div>
                </div>
            </div>
            <div class="bara">
                <div class="barag">
                    <span class="bargis">My Reservations</span>
                    <a href="tenant_reservations.php" class="btn btn-sm">View All</a>
                </div>
                <div class="table">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Apartment</th>
                                <th>Move-in Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT r.*, a.apt_name AS apt_name, a.price 
                            FROM reservations r
                            JOIN apartment a ON r.apartment_id = a.apartment_id
                            WHERE r.tenant_id = $uid
                            LIMIT 5";

                            $result = mysqli_query($conn, $query);
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <tr>
                                        <td><?= $row['apartment_id'] ?></td>

                                        <td>
                                            <?= $row['apt_name'] ?><br>
                                            ₱<?= $row['price'] ?>/month
                                        </td>
                                        <td><?= $row['move_in_date'] ?></td>
                                        <td><?= $row['status'] ?></td>
                                        <td>
                                            <?php if ($row['status'] == 'Pending') { ?>
                                                <a href="../functions/reservation_cancel.php?id=<?= $row['id'] ?>">
                                                    Cancel
                                                </a>
                                            <?php } 
                                            else { ?>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="5">No reservations yet.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>