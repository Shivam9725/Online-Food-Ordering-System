<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'];

// Fetch old data
$sql = "SELECT * FROM food_items WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// Update food
if (isset($_POST['update_food'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // If new image uploaded
    if ($_FILES['image']['name'] != "") {
        $image = $_FILES['image']['name'];
        $temp_name = $_FILES['image']['tmp_name'];
        move_uploaded_file($temp_name, "../assets/images/".$image);

        $sql = "UPDATE food_items 
                SET name='$name', price='$price', description='$description', image='$image'
                WHERE id=$id";
    } else {
        $sql = "UPDATE food_items 
                SET name='$name', price='$price', description='$description'
                WHERE id=$id";
    }

    mysqli_query($conn, $sql);
    header("Location: admin_dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Food</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>Edit Food Item</h2>

<form method="post" enctype="multipart/form-data">
    <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>
    <input type="number" name="price" value="<?php echo $row['price']; ?>" required><br><br>
    <textarea name="description" required><?php echo $row['description']; ?></textarea><br><br>
    <p>Current Image:</p>
    <img src="../assets/images/<?php echo $row['image']; ?>" width="120"><br><br>
    <input type="file" name="image"><br><br>

    <button type="submit" name="update_food">Update Food</button>
</form>

<a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
