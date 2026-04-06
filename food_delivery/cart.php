<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}

include 'includes/db.php';

// Remove item from cart
if (isset($_POST['remove'])) {
    $remove_id = $_POST['food_id'];

    if (($key = array_search($remove_id, $_SESSION['cart'])) !== false) {
        unset($_SESSION['cart'][$key]);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<?php include 'includes/header.php'; ?>

<h2>Your Cart</h2>

<?php
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<p>Your cart is empty</p>";
} else {

    $total = 0;

    foreach ($_SESSION['cart'] as $food_id) {

        $sql = "SELECT * FROM food_items WHERE id = $food_id";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        ?>

        <div class="food-card">
            <h3><?php echo $row['name']; ?></h3>
            <p>₹<?php echo $row['price']; ?></p>

            <form method="post">
                <input type="hidden" name="food_id" value="<?php echo $row['id']; ?>">
                <button type="submit" name="remove">Remove</button>
            </form>
        </div>

        <?php
        $total += $row['price'];
    }

    echo "<h3>Total: ₹".$total."</h3>";
    echo "<a href='checkout.php'><button>Proceed to Checkout</button></a>";
}
?>

</body>
</html>
