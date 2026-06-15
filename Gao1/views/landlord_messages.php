<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'landlord') {
    echo "<script>alert('Access denied.'); window.location.href='../index.php';</script>";
    exit;
}

include '../connection/dbconn.php';

$uid = $_SESSION['user_id'];
$chat_user = $_GET['user_id'] ?? 0;

$tenant_name = '';

if ($chat_user) {
    $res = mysqli_query($conn, "SELECT full_name FROM users WHERE id=$chat_user");
    $row = mysqli_fetch_assoc($res);
    $tenant_name = $row['full_name'] ?? '';
}
$users = mysqli_query($conn, "
    SELECT DISTINCT u.id, u.full_name
    FROM reservations r
    JOIN users u ON r.tenant_id = u.id
    JOIN apartment a ON r.apartment_id = a.apartment_id
    WHERE a.landlord_id = $uid
");

$query = "SELECT m.*, u.full_name AS sender_name
          FROM messages m
          JOIN users u ON m.sender_id = u.id
          WHERE (m.sender_id = $uid AND m.receiver_id = $chat_user)
             OR (m.sender_id = $chat_user AND m.receiver_id = $uid)
          ORDER BY m.created_at ASC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages – Gao</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

    <nav class="nav">
        <a href="landlord_dashboard.php" class="logo">
            ApartFind <span>Gao</span>
        </a>

        <div class="links">
            <a href="landlord_dashboard.php" class="link">Dashboard</a>
            <a href="../functions/logout.php" class="link">Sign Out</a>
        </div>
    </nav>

    <div class="dashboard">
        <div class="sidebar">
            <div class="userbar">
                <div class="name"><?= $_SESSION['user_name'] ?></div>
                <div class="role">Landlord Account</div>
            </div>

            <div>
                <a href="landlord_dashboard.php" class="item">Dashboard</a>
                <a href="apartment_add.php" class="item">Add Listing</a>
                <a href="landlord_listings.php" class="item">My Listings</a>
                <a href="landlord_requests.php" class="item">Requests</a>
                <a href="landlord_messages.php" class="item active">Messages</a>
                <a href="../functions/logout.php" class="sidebar-item">Sign Out</a>
            </div>

        </div>

        <div class="content">
            <div class="phead">
                <div>
                    <h1>Messages</h1>
                    <p>Conversations with your tenants</p>
                </div>
            </div>
            <div class="c">
                <div class="header">
                    <span class="title">Inbox</span>
                </div>
                <div class="msg-layout">
                    <div class="msg-sidebar">
                        <h4>Conversations</h4>
                        <?php while ($u = mysqli_fetch_assoc($users)) { ?>
                            <a href="landlord_messages.php?user_id=<?= $u['id'] ?>">
                                <?= $u['full_name'] ?>
                            </a>
                        <?php } ?>
                    </div>
                    <div class="msg-main">
                        <h3><?= $tenant_name ?: 'Select a conversation' ?></h3>
                        <?php
                        if (isset($_GET['msg']) && $_GET['msg'] == 'sent') {
                            echo "<p>Message sent successfully!</p>";
                        }
                        ?>
                        <div class="msg-thread">
                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                <div class="msg-bubble">
                                    <b><?= $row['sender_name'] ?></b><br>
                                    <?= $row['message'] ?><br>
                                    <?php echo $row['created_at']; ?>
                                </div>
                            <?php } ?>
                        </div>
                        <form class="msg-form" action="../functions/message_send.php" method="POST">
                            <input type="hidden" name="receiver_id" value="<?= $chat_user ?>">
                            <textarea name="message" placeholder="Write a message…" required></textarea>
                            <button type="submit">Send</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>