<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'landlord') {
    echo "<script>alert('Access denied.'); window.location.href='../index.php';</script>";
    exit;
}
include '../connection/dbconn.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('No ID specified.'); window.location.href='landlord_listings.php';</script>";
    exit;
}
$id = $_GET['id'];
$sql = "SELECT * FROM apartment WHERE apartment_id=$id AND landlord_id=" . $_SESSION['user_id'];
$res = mysqli_query($conn, $sql);
if (mysqli_num_rows($res) != 1) {
    echo "<script>alert('Record not found.'); window.location.href='landlord_listings.php';</script>";
    exit;
}
$row = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Listing – Gao</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>
    <nav class="nav">
        <a href="landlord_dashboard.php" class="logo">ApartFind <span>Gao</span></a>
        <div class="links">
            <a href="landlord_listings.php" class="link">← My Listings</a>
            <a href="../functions/logout.php" class="link">Sign Out</a>
        </div>
    </nav>
    <div class="page">
        <div class="phead">
            <div>
                <h1>Edit Listing</h1>
                <p>Update your apartment details</p>
            </div>
        </div>
        <div class="c">
            <div class="cbody">
                <form action="../functions/apartment_edit.php" method="POST">
                    <input type="hidden" name="id" value="<?= $row['apartment_id'] ?>">
                    <div class="fgroup">
                        <label for="">Apartment Name</label>
                        <input  type="text" name="Apt_name" value="<?= $row['Apt_name'] ?>" required>
                    </div>
                    <div class="fgroup">
                        <label for="">Location / Address</label>
                        <input  type="text" name="location" value="<?= $row['location'] ?>" required>
                    </div>
                    <div class="formgr">
                        <div class="formg">
                            <label for="">Monthly Rent (₱)</label>
                            <input  type="number" name="price" value="<?= $row['price'] ?>" required>
                        </div>
                        <div class="formg">
                            <label for="">Unit Type</label>
                            <select  name="type">
                                <option value="Studio" <?= $row['type'] == 'Studio' ? 'selected' : '' ?>>Studio</option>
                                <option value="1 Bedroom" <?= $row['type'] == '1 Bedroom' ? 'selected' : '' ?>>1 Bedroom</option>
                                <option value="2 Bedrooms" <?= $row['type'] == '2 Bedrooms' ? 'selected' : '' ?>>2 Bedrooms</option>
                                <option value="3 Bedrooms" <?= $row['type'] == '3 Bedrooms' ? 'selected' : '' ?>>3 Bedrooms</option>
                            </select>
                        </div>
                    </div>
                    <div class="formgr">
                        <div class="formg">
                            <label for="">Bedrooms</label>
                            <input  type="number" name="bedrooms" value="<?= $row['bedrooms'] ?>">
                        </div>
                        <div class="formg">
                            <label for="">Bathrooms</label>
                            <input  type="number" name="bathrooms" value="<?= $row['bathrooms'] ?>">
                        </div>
                    </div>
                    <div class="formg">
                        <label for="">Floor Area (sqm)</label>
                        <input  type="number" name="sqm" value="<?= $row['sqm'] ?>">
                    </div>
                    <div class="formg">
                        <label for="">Status</label>
                        <select class="form-control" name="status">
                            <option value="Available" <?= $row['status'] == 'Available' ? 'selected' : '' ?>>Available</option>
                            <option value="Reserved" <?= $row['status'] == 'Reserved' ? 'selected' : '' ?>>Reserved</option>
                            <option value="Occupied" <?= $row['status'] == 'Occupied' ? 'selected' : '' ?>>Occupied</option>
                        </select>
                    </div>
                    <div class="formg">
                        <label for="">Description</label>
                        <textarea  name="description"><?= $row['description'] ?></textarea>
                    </div>
                    <div class="formg">
                        <label for="">Conveniences</label>
                        <input  type="text" name="convenience" value="<?= $row['convenience'] ?>">
                    </div>
                    <div>
                        <a href="landlord_listings.php" class="btn outline">Cancel</a>
                        <button type="submit" name="edit_apartment" class="btn">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>