<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'landlord') {
    echo "<script>alert('Access denied.'); window.location.href='../index.php';</script>";
    exit;
}
include '../connection/dbconn.php';
$uid = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Requests – Gao</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>
    <nav class="nav">
        <a href="landlord_dashboard.php" class="logo">ApartFind <span>Gao</span></a>
        <div class="links">
            <a href="landlord_dashboard.php" class="link">Dashboard</a>
            <a href="../functions/logout.php" class="link">Sign Out</a>
        </div>
    </nav>
    <div class="dashboard">
        <div class="sidebar">
            <div class="userbar">
                <div class="name"><?= ($_SESSION['user_name']) ?></div>
                <div class="role">Landlord Account</div>
            </div>
            <div>
                <a href="landlord_dashboard.php" class="item">Dashboard</a>
                <a href="apartment_add.php" class="item">Add Listing</a>
                <a href="landlord_listings.php" class="item">My Listings</a>
                <a href="landlord_requests.php" class="item active">Requests</a>
                <a href="landlord_messages.php" class="item">Messages</a>
                <a href="../functions/logout.php" class="item">Sign Out</a>
            </div>
        </div>
        <div class="content">
            <div class="phead">
                <div>
                    <h1>Reservation Requests</h1>
                    <p>Approve or decline incoming requests</p>
                </div>
            </div>
            <div class="c">
                <div class="table">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tenant</th>
                                <th>Apartment</th>
                                <th>Move-in</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT r.*, u.full_name AS tenant_name,
                            u.email AS tenant_email,
                            a.apt_name AS apt_name
                            FROM reservations r
                            JOIN users u ON r.tenant_id = u.id
                            JOIN apartment a ON r.apartment_id = a.apartment_id
                            WHERE a.landlord_id = $uid";
                            $result = mysqli_query($conn, $query);
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td>
                                            <?= $row['tenant_name'] ?><br>
                                            <?= $row['tenant_email'] ?>
                                        </td>
                                        <td><?= $row['apt_name'] ?></td>
                                        <td><?= $row['move_in_date'] ?></td>
                                        <td><?= $row['message'] ?></td>
                                        <td><?= $row['status'] ?></td>
                                        <td>
                                            <?php if ($row['status'] == 'Pending') { ?>
                                                <a href="../functions/reservation_update.php?id=<?= $row['id'] ?>&status=Confirmed">Approve</a>
                                                <a href="../functions/reservation_update.php?id=<?= $row['id'] ?>&status=Declined">Decline</a>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="7">No requests yet.</td>
                                </tr>
<?php } ?>
</body>

</html>