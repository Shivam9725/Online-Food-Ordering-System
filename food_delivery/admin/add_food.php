<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_POST['add_food'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $image = $_FILES['image']['name'];
    $temp_name = $_FILES['image']['tmp_name'];

    move_uploaded_file($temp_name, "../assets/images/".$image);

    $sql = "INSERT INTO food_items (name, price, image, description)
            VALUES ('$name', '$price', '$image', '$description')";

    mysqli_query($conn, $sql);

    echo "<script>alert('Food item added successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Food - Admin</title>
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

        <h1>Add New Food Item</h1>

        <div class="admin-form-card">

            <form method="post" enctype="multipart/form-data">

                <label>Food Name</label>
                <input type="text" name="name" required>

                <label>Price</label>
                <input type="number" name="price" required>

                <label>Description</label>
                <textarea name="description" required></textarea>

                <label>Food Image</label>
                <input type="file" name="image" required>

                <button type="submit" name="add_food" class="btn-primary">Add Food</button>

            </form>

        </div>

    </div>

</div>

</body>
</html>
