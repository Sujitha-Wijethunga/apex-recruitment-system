<?php
include '../db.php';
session_start();

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password']; 

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);
    $admin = $result->fetch_assoc();
    
    if ($result->num_rows > 0) {
        $_SESSION['admin_logged'] = true;
        $_SESSION['admin_username'] = $admin['username'];
        header("Location: admin_account.php");
        exit();
    } else {
        echo "<script>alert('Invalid username or password!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="admin_login.css">
    <link rel="stylesheet" href="../navBar.css">
    <link rel="stylesheet" href="../footer.css">
</head>
<body>

<?php include '../navbar.php' ?>

<div class="login-container">
    <form action="admin_login.php" method="POST">
        <label for="username">Username:</label>
        <input type="text" name="username" required><br>

        <label for="password">Password:</label>
        <input type="password" name="password" required><br>

        <input type="submit" name="submit" value="Login">
    </form>
</div>

<?php include '../footer.php' ?>

</body>
</html>
