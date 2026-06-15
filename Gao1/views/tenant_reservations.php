<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'tenant') {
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
    <title>My Reservations – Gao</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

    <nav class="nav">
        <a href="browse.php" class="logo"> ApartFind <span>Gao</span></a>
        <div class="links">
            <a href="tenant_dashboard.php" class="nav-link">Dashboard</a>
            <a href="../functions/logout.php" class="nav-link">Sign Out</a>
        </div>
    </nav>

    <div class="dashboard">
        <div class="sidebar">
            <div class="userbar">
                <div class="name"><?= ($_SESSION['user_name']) ?></div>
                <div class="role">Tenant Account</div>
            </div>
            <div>
                <a href="tenant_dashboard.php" class="item"> Dashboard</a>
                <a href="browse.php" class="item">Find Apartments</a>
                <a href="tenant_reservations.php" class="item active">My Reservations</a>
                <a href="tenant_messages.php" class="item">Messages</a>
                <a href="../functions/logout.php" class="sidebar-item"> Sign Out</a>
            </div>
        </div>
        <div class="bara">
            <div class="barag">
                <div>
                    <h1>My Reservations</h1>
                    <p>All your reservation requests</p>
                </div>
                <a href="browse.php" class="btn">+ New Reservation</a>
            </div>
            <div class="c">
                <div class="table">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Apartment</th>
                                <th>Move-in Date</th>
                                <th>Rent/mo</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT r.*, a.apt_name AS apt_name, a.price
                            FROM reservations r
                            JOIN apartment a ON r.apartment_id = a.apartment_id
                            WHERE r.tenant_id = $uid";

                            $result = mysqli_query($conn, $query);
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= $row['apt_name'] ?></td>
                                        <td><?= $row['move_in_date'] ?></td>
                                        <td>₱<?= $row['price'] ?></td>
                                        <td><?= $row['status'] ?></td>
                                        <td>
                                            <?php if ($row['status'] == 'Pending') { ?>
                                                <a href="../functions/reservation_cancel.php?id=<?= $row['id'] ?>">Cancel</a>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="6">No reservations yet.</td>
                                </tr>
<?php } ?>

</body>

</html>