<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Process the form data or send an email, etc.
    echo "<script>alert('Thank you, $name! We have received your message.');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="contact_us.css">
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="../navBar.css">
</head>
<body>
<?php include '../navbar.php'?>
<div class="container">
    <h1>Contact Us</h1>
    <p>We'd love to hear from you! Whether you have a question about our platform, need assistance, or just want to provide feedback, feel free to get in touch with us.</p>

    <form action="contact_us.php" method="POST">
        <div class="form-group">
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" required>
        </div>
        
        <div class="form-group">
            <label for="email">Your Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>
        </div>
        
        <div class="form-group">
            <label for="message">Your Message</label>
            <textarea id="message" name="message" rows="6" placeholder="Write your message here..." required></textarea>
        </div>
        
        <div class="form-group">
            <button type="submit">Send Message</button>
        </div>
    </form>
</div>
<?php include '../footer.php'?>

</body>
</html>
