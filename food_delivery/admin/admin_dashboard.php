<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch stats
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders"))['total'];
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS pending FROM orders WHERE status='Pending'"))['pending'];
$delivered_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS delivered FROM orders WHERE status='Delivered'"))['delivered'];
$total_foods = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS foods FROM food_items"))['foods'];

// Delete food item
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM food_items WHERE id=$id");
    header("Location: admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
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

        <h1>Dashboard Overview</h1>

        <!-- STATS -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Orders</h3>
                <p><?php echo $total_orders; ?></p>
            </div>

            <div class="stat-card pending">
                <h3>Pending Orders</h3>
                <p><?php echo $pending_orders; ?></p>
            </div>

            <div class="stat-card delivered">
                <h3>Delivered Orders</h3>
                <p><?php echo $delivered_orders; ?></p>
            </div>

            <div class="stat-card foods">
                <h3>Total Foods</h3>
                <p><?php echo $total_foods; ?></p>
            </div>
        </div>

        <h2>Food Items</h2>

        <div class="admin-grid">
            <?php
            $sql = "SELECT * FROM food_items";
            $result = mysqli_query($conn, $sql);

            while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <div class="admin-card">
                    <img src="../assets/images/<?php echo $row['image']; ?>">
                    <h3><?php echo $row['name']; ?></h3>
                    <p>₹<?php echo $row['price']; ?></p>

                    <div class="admin-buttons">
                        <a href="edit_food.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                        <a href="admin_dashboard.php?delete=<?php echo $row['id']; ?>" 
                           class="btn-delete"
                           onclick="return confirm('Delete this food item?');">
                           Delete
                        </a>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>

    </div>

</div>

</body>
</html>
