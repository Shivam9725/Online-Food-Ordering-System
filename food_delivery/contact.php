<?php
include 'includes/db.php';

if (isset($_POST['send_message'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact_messages (name, email, message)
            VALUES ('$name', '$email', '$message')";

    mysqli_query($conn, $sql);

    echo "<script>alert('Message sent successfully!');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<?php include 'includes/header.php'; ?>

<h2>Contact Us</h2>

<div class="contact-card">

<form method="post" onsubmit="return validateContactForm()">

    <label>Name</label>
    <input type="text" name="name" id="contact_name" required>

    <label>Email</label>
    <input type="email" name="email" id="contact_email" required>

    <label>Message</label>
    <textarea name="message" id="contact_message" required></textarea>

    <button type="submit" name="send_message" class="btn-primary">Send Message</button>

</form>


</div>
<script src="assets/js/script.js"></script>
</body>
</html>
