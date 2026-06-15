<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'tenant') {
    header("Location: ../index.php");
    exit;
}

include '../connection/dbconn.php';

if (!isset($_GET['id'])) {
    header("Location: browse.php");
    exit;
}

$id = $_GET['id'];

$query = "SELECT * FROM apartment
          WHERE apartment_id = $id
          AND status = 'Available'";

$result = mysqli_query($conn, $query);

$apt = mysqli_fetch_assoc($result);

if ($apt['status'] != 'Available') {
    header("Location: browse.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserve Apartment</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

    <nav class="nav">

        <a href="browse.php" class="nav-logo">
            ApartFind Gao
        </a>

        <div class="links">

            <a href="tenant_dashboard.php" class="link">
                Dashboard
            </a>

            <a href="../functions/logout.php" class="link">
                Sign Out
            </a>

        </div>

    </nav>

    <div class="page">

        <div class="phead">

            <h1>Reserve Apartment</h1>

            <p>
                <?= $apt['Apt_name'] ?> -
                ₱<?= $apt['price'] ?>/month
            </p>

        </div>

        <div class="c">

            <div class="cbody">

                <form action="../functions/reservation_add.php" method="POST">

                    <input type="hidden" name="apartment_id" value="<?= $apt['apartment_id'] ?>">

                    <div class="fgroup">

                        <label class="flabel">
                            Apartment
                        </label>

                        <input class="control" type="text" value="<?= $apt['Apt_name'] ?>" readonly>

                    </div>

                    <div class="fgroup">

                        <label class="flabel">
                            Move-in Date
                        </label>

                        <input class="control" type="date" name="move_in_date" required>

                    </div>

                    <div class="fgroup">

                        <label class="label">
                            Message
                        </label>

                        <textarea class="control" name="message"></textarea>

                    </div>

                    <div>

                        <a href="apartment_detail.php?id=<?= $apt['apartment_id'] ?>" class="btn outline">
                            Cancel
                        </a>

                        <button type="submit" name="add_reservation" class="btn">

                            Submit Request

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>

</html>