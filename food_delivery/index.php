<?php
session_start();
include 'includes/db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Food Delivery App</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<?php include 'includes/header.php'; ?>

<!-- HERO SECTION -->
<div class="hero">
    <div class="hero-content">
        <h1>Delicious Food Delivered To You 🍕</h1>
        <p>Fresh • Fast • Affordable</p>

        <a href="menu.php" class="btn-primary">Order Now</a>

        <?php
        if (!isset($_SESSION['user'])) {
            echo '<a href="login.php" class="btn-secondary">Login</a>';
            echo '<a href="register.php" class="btn-secondary">Register</a>';
        }
        ?>
    </div>
</div>


<!-- ABOUT SECTION -->
<div class="about">
    <h2>About Us</h2>
    <p>
        We provide fresh and delicious food delivered directly to your home.
        Our goal is to make food ordering simple, fast, and affordable.
    </p>
</div>

<!-- FEATURED FOOD -->
<div class="menu-container">
    <h2>Popular Items</h2>

    <?php
    $sql = "SELECT * FROM food_items LIMIT 3";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
    ?>
        <div class="food-card">
            <img src="assets/images/<?php echo $row['image']; ?>">
            <h3><?php echo $row['name']; ?></h3>
            <p>₹<?php echo $row['price']; ?></p>
            <a href="menu.php"><button>View Menu</button></a>
        </div>
    <?php } ?>
</div>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<?php include 'includes/footer.php'; ?>

</body>
</html>
