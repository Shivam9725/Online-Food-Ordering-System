<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Messages</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="add_food.php">Add Food</a>
        <a href="view_orders.php">View Orders</a>
        <a href="view_messages.php">Messages</a>
        <a href="admin_logout.php">Logout</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="admin-main">
        <h1>User Messages</h1>

        <table class="orders-table">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date</th>
            </tr>

            <?php
            $sql = "SELECT * FROM contact_messages ORDER BY created_at DESC";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>".$row['id']."</td>";
                    echo "<td>".$row['name']."</td>";
                    echo "<td>".$row['email']."</td>";
                    echo "<td>".$row['message']."</td>";
                    echo "<td>".$row['created_at']."</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No messages yet</td></tr>";
            }
            ?>
        </table>

    </div>

</div>

</body>
</html>

