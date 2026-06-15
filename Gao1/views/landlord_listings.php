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
    <title>My Listings – Gao</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.7/css/dataTables.dataTables.min.css">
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
                <div class="name">
                    <?= ($_SESSION['user_name']) ?>
                </div>
                <div class="role">Landlord Account</div>
            </div>  
            <div>
                <a href="landlord_dashboard.php" class="item">Dashboard</a>
                <a href="apartment_add.php" class="item">Add Listing</a>
                <a href="landlord_listings.php" class="item active">My Listings</a>
                <a href="landlord_requests.php" class="item">Requests</a>
                <a href="landlord_messages.php" class="item">Messages</a>
                <a href="../functions/logout.php" class="sidebar-item">Sign Out</a>
            </div>
        </div>

        <div class="content">
            <div class="phead">
                <div>
                    <h1>My Listings</h1>
                    <p>All your posted apartments</p>
                </div>
                <a href="apartment_add.php" class="btn">Add New Listing</a>
            </div>
            <div class="c">
                <div class="table">
                    <table id="myTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Apartment</th>
                                <th>Location</th>
                                <th>Type</th>
                                <th>Price/mo</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM apartment WHERE landlord_id = $uid";
                            $result = mysqli_query($conn, $query);
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <tr>
                                        <td><?= $row['apartment_id'] ?></td>
                                        <td><?= $row['Apt_name'] ?></td>
                                        <td><?= $row['location'] ?></td>
                                        <td><?= $row['type'] ?></td>
                                        <td>₱<?= $row['price'] ?></td>
                                        <td><?= $row['status'] ?></td>
                                        <td>
                                            <a href="apartment_edit.php?id=<?= $row['apartment_id'] ?>">Edit</a>
                                            <a
                                                href="../functions/apartment_delete.php?id=<?= $row['apartment_id'] ?>">Delete</a>
                                        </td>
                                    </tr>
                                    <?php
                                }

                            } else {
                                ?>
                                <tr>
                                    <td colspan="5">No listings yet.</td>
                                </tr>
                            <?php } ?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.3.7/js/dataTables.min.js"></script>
<script>
let table = new DataTable('#myTable', {
    pageLength: 10
});
</script>

</body>

</html>