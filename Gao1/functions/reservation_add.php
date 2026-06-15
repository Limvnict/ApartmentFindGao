    <?php
    session_start();
    include '../connection/dbconn.php';

    if (isset($_POST['add_reservation'])) {

        $tenant_id = $_SESSION['user_id'];
        $apartment_id = $_POST['apartment_id'];
        $move_in_date = $_POST['move_in_date'];
        $message = $_POST['message'];

        $query = "INSERT INTO reservations
                (tenant_id, apartment_id, move_in_date, message)
                VALUES
                ('$tenant_id', '$apartment_id', '$move_in_date', '$message')";

        if (mysqli_query($conn, $query)) {

            mysqli_query(
                $conn,
                "UPDATE apartment
            SET status='Reserved'
            WHERE apartment_id=$apartment_id"
            );

            echo "<script>
                    alert('Reservation Submitted');
                    window.location.href='../views/tenant_dashboard.php';
                </script>";

        } else {

            echo "<script>
                    alert('Reservation Failed');
                    window.location.href='../views/browse.php';
                </script>";
        }
    }
    ?>