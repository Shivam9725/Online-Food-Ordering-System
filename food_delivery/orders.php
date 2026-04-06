<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<?php include 'includes/header.php'; ?>

<h2>My Orders</h2>

<?php
$sql = "SELECT * FROM orders WHERE user_name='$user' ORDER BY order_date DESC";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='food-card'>";
        echo "<h3>".$row['food_name']."</h3>";
        echo "<p>₹".$row['price']."</p>";
        echo "<p>Date: ".$row['order_date']."</p>";
        echo "<p>Status: <b>".$row['status']."</b></p>";
        echo "</div>";
    }
} else {
    echo "<p>No orders yet.</p>";
}
?>


</body>
</html>

