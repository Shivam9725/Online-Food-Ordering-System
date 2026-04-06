<?php
session_start();

if (isset($_POST['confirm_logout'])) {
    session_destroy();
    header("Location: ../index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Logout</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-container">

    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="add_food.php">Add Food</a>
        <a href="view_orders.php">View Orders</a>
        <a href="admin_logout.php">Logout</a>
    </div>

    <div class="admin-main">

        <div class="admin-form-card">
            <h2>Are you sure you want to logout?</h2>

            <form method="post">
                <button type="submit" name="confirm_logout" class="btn-delete">Yes, Logout</button>
                <a href="admin_dashboard.php" class="btn-edit">Cancel</a>
            </form>
        </div>

    </div>

</div>

</body>
</html>
