<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="navbar">
    <div class="logo">
        🍔 FoodDelivery
    </div>

    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="cart.php">Cart (<span id="cart-count">
<?php
if (isset($_SESSION['cart'])) {
    echo count($_SESSION['cart']);
} else {
    echo 0;
}
?>
</span>)</a>

        <a href="contact.php">Contact</a>
        <a href="admin/admin_login.php" class="admin-link">Admin</a>

         <?php
    if (isset($_SESSION['user'])) {
        echo "Welcome, ".$_SESSION['user']." | ";
        echo "<a href='orders.php'>My Orders</a> | ";
        echo "<a href='logout.php'>Logout</a>";
    } 
    ?>


        <?php
        if (isset($_SESSION['user'])) {
            echo "<span class='welcome'>Hi, ".$_SESSION['user']."</span>";
            echo "<a href='orders.php'>My Orders</a>";
            echo "<a href='logout.php' class='logout'>Logout</a>";
        } else {
            echo "<a href='login.php'>Login</a>";
            echo "<a href='register.php'>Register</a>";
        }
        ?>
    </nav>
</header>
