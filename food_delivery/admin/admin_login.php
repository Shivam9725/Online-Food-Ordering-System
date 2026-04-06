<?php
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simple admin credentials (hardcoded for now)
    if ($username == "admin" && $password == "admin123") {
        $_SESSION['admin'] = "admin";
        header("Location: admin_dashboard.php");
    } else {
        echo "<script>alert('Invalid Admin Credentials');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>Admin Login</h2>

<form method="post">
    <input type="text" name="username" placeholder="Admin Username" required><br><br>
    <input type="password" name="password" placeholder="Admin Password" required><br><br>
    <button type="submit" name="login">Login</button>
</form>


</body>
</html>
