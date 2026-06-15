<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'landlord') {
    echo "<script>alert('Access denied.'); window.location.href='../index.php';</script>";
    exit;
}
include '../connection/dbconn.php';
$uid = $_SESSION['user_id'];

$total_listings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM apartment WHERE landlord_id=$uid"))['c'];
$pending_req = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM reservations r JOIN apartment a ON r.apartment_id=a.apartment_id WHERE a.landlord_id=$uid AND r.status='Pending'"))['c'];
$confirmed_req = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM reservations r JOIN apartment a ON r.apartment_id=a.apartment_id WHERE a.landlord_id=$uid AND r.status='Confirmed'"))['c'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landlord – Gao</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>
    <nav class="nav">
        <a href="browse.php" class="logo">ApartFind <span>Gao</span></a>
        <div class="links">
            <a href="browse.php" class="link">Browse</a>
            <a href="../functions/logout.php" class="link">Sign Out</a>
        </div>
    </nav>

    <div class="dashboard">
        <div class="sidebar">
            <div class="sidebar-user">
                <div class="name"><?= ($_SESSION['user_name']) ?></div>
                <div class="role">Landlord Account</div>
            </div>
            <div>
                <a href="landlord_dashboard.php" class="item active">Dashboard</a>
                <a href="apartment_add.php" class="item">Add Listing</a>
                <a href="landlord_listings.php" class="item">My Listings</a>
                <a href="landlord_requests.php" class="item">Reservation Requests <?= $pending_req > 0 ? "($pending_req)" : '' ?></a>
                <a href="landlord_messages.php" class="sidebar-item">Messages</a>
                <a href="../functions/logout.php" class="sidebar-item">Sign Out</a>
            </div>
        </div>
        <div class="content">
            <h2>Landlord Dashboard</h2>
            <p>Manage your properties and tenant requests</p>
            <div class="statg">
                <div class="stat">
                    <div class="value"><?= $total_listings ?></div>
                    <div class="label">Listed Properties</div>
                </div>
                <div class="stat">
                    <div class="value"><?= $pending_req ?></div>
                    <div class="label">Pending Requests</div>
                </div>
                <div class="stat">
                    <div class="value"><?= $confirmed_req ?></div>
                    <div class="label">Confirmed Tenants</div>
                </div>
            </div>
            <div class="c">
                <div class="cheader">
                    <span class="title">Pending Reservation Requests</span>
                    <a href="landlord_requests.php" class="btn">View All</a>
                </div>

                <div class="table">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tenant</th>
                                <th>Apartment</th>
                                <th>Move-in Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT r.*, u.full_name AS tenant_name, a.apt_name AS apt_name
                            FROM reservations r
                            JOIN users u ON r.tenant_id = u.id
                            JOIN apartment a ON r.apartment_id = a.apartment_id
                            WHERE a.landlord_id = $uid
                            AND r.status = 'Pending'";
                            $result = mysqli_query($conn, $query);
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                                    <tr>

                                        <td><?= $row['id'] ?></td>
                                        <td><?= $row['tenant_name'] ?></td>
                                        <td><?= $row['apt_name'] ?></td>
                                        <td><?= $row['move_in_date'] ?></td>
                                        <td>
                                            <a href="../functions/reservation_update.php?id=<?= $row['id'] ?>&status=Confirmed"></a>
                                            <a href="../functions/reservation_update.php?id=<?= $row['id'] ?>&status=Declined">Decline</a>
                                        </td>
                                    </tr>
                                    <?php
                                }

                            } else {
                            ?>
<?php } ?>                       
                <tr>
                    <td colspan="5">No pending requests.</td>
                </tr>
</body>

</html>