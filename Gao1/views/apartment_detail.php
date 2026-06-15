<?php
session_start();
include '../connection/dbconn.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('No apartment specified.'); window.location.href='browse.php';</script>";
    exit;
}
$id = $_GET['id'];
$query = "SELECT a.*, u.full_name AS landlord_name
          FROM apartment a
          JOIN users u ON a.landlord_id = u.id
          WHERE a.apartment_id = $id";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) != 1) {
    echo "<script>alert('Apartment not found.'); window.location.href='browse.php';</script>";
    exit;
}
$apt = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apt - Detail</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>
    <nav class="nav">
        <a href="browse.php" class="nav-logo">ApartFind Gao</a>
        <div class="links">
            <a href="browse.php" class="link">Back to Browse</a>
            <?php if (isset($_SESSION['user_id'])) { ?>
                <a href="../functions/logout.php" class="link">Sign Out</a>
            <?php } else { ?>
                <a href="../index.php" class="link">Sign In</a>
            <?php } ?>
        </div>
    </nav>

    <div>
        <div class="c">
            <div class="cbody">
                <h1><?= $apt['Apt_name'] ?></h1>
                <p><?= $apt['location'] ?></p>
                <h2>₱<?= $apt['price'] ?>/month</h2>
                <p>Status: <?= $apt['status'] ?></p>
                <p>
                    <?= $apt['bedrooms'] ?> Bedroom |
                    <?= $apt['bathrooms'] ?> Bathroom |
                    <?= $apt['sqm'] ?> sqm
                </p>
                <p>Type: <?= $apt['type'] ?></p>
                <?php if ($apt['description']) { ?>
                    <div class="formg">
                        <label>Description</label>
                        <p><?= $apt['description'] ?></p>
                    </div>
                <?php } ?>
                <?php if ($apt['convenience']) { ?>
                    <div class="fgroup">
                        <label>Amenities</label>
                        <p><?= $apt['convenience'] ?></p>
                    </div>
                <?php } ?>
                <p>
                    Listed by:
                    <strong><?= $apt['landlord_name'] ?></strong>
                </p>
                <div>
                    <a href="browse.php" class="btn outline">Back</a>
                    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'tenant' && $apt['status'] == 'Available') { ?>
                        <a href="reservation_form.php?id=<?= $apt['apartment_id'] ?>" class="btn">Reserve</a>
                    <?php } elseif (!isset($_SESSION['user_id'])) { ?>
                        <a href="../index.php" class=" btn-primary">Sign In to Reserve</a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>