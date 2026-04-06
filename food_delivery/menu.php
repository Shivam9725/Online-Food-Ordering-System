<?php
session_start();
include 'includes/db.php';

if (isset($_POST['add_to_cart'])) {
    $food_id = $_POST['food_id'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    array_push($_SESSION['cart'], $food_id);

    echo "<script>alert('Item added to cart');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Menu - Food Delivery</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<?php include 'includes/header.php'; ?>

<h2>Our Menu</h2>

<div class="menu-container">

<?php
$sql = "SELECT * FROM food_items";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
?>
<div class="search-box">
    <input type="text" id="searchInput" placeholder="Search food..." onkeyup="searchFood()">
</div>

    <div class="food-grid">

<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="food-card" data-name="<?php echo strtolower($row['name']); ?>">
        <img src="assets/images/<?php echo $row['image']; ?>">
        <h3 class="food-name"><?php echo $row['name']; ?></h3>
        <p><?php echo $row['description']; ?></p>
        <p class="price">₹<?php echo $row['price']; ?></p>

        <form method="post">
            <input type="hidden" name="food_id" value="<?php echo $row['id']; ?>">
            <button type="submit" name="add_to_cart" class="btn-primary" onclick="updateCartCount()">Add to Cart</button>

        </form>
    </div>
<?php } ?>

</div>


<?php } ?>

</div>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/script.js"></script>

</body>
</html>
