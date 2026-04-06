<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Update order status
if (isset($_GET['deliver'])) {
    $order_id = $_GET['deliver'];
    mysqli_query($conn, "UPDATE orders SET status='Delivered' WHERE id=$order_id");
    header("Location: view_orders.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Orders - Admin</title>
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
        <a href="admin_logout.php">Logout</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="admin-main">
        <h1>All Orders</h1>

        <table class="orders-table">
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Food</th>
                <th>Price</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php
            $sql = "SELECT * FROM orders ORDER BY order_date DESC";
            $result = mysqli_query($conn, $sql);

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['user_name']."</td>";
                echo "<td>".$row['food_name']."</td>";
                echo "<td>₹".$row['price']."</td>";
                echo "<td>".$row['order_date']."</td>";
                echo "<td>".$row['status']."</td>";

                if ($row['status'] == "Pending") {
                    echo "<td><a class='btn-edit' href='view_orders.php?deliver=".$row['id']."'>Mark Delivered</a></td>";
                } else {
                    echo "<td>✔ Delivered</td>";
                }

                echo "</tr>";
            }
            ?>
        </table>

    </div>

</div>

</body>
</html>
