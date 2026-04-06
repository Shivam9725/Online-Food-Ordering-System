<?php
session_start();
include 'includes/db.php';

// Protect page
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<?php include 'includes/header.php'; ?>

<h2>Checkout</h2>

<?php
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<p>No items to checkout.</p>";
} else {

    $user = $_SESSION['user'];

    foreach ($_SESSION['cart'] as $food_id) {

        $sql = "SELECT * FROM food_items WHERE id = $food_id";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

        $food_name = $row['name'];
        $price = $row['price'];

        $insert = "INSERT INTO orders (user_name, food_name, price) 
                   VALUES ('$user', '$food_name', '$price')";

        mysqli_query($conn, $insert);
    }

    unset($_SESSION['cart']);

    echo "<h3>Order placed successfully! 🎉</h3>";
    echo "<a href='orders.php'>View My Orders</a>";
}
?>

</body>
</html>
