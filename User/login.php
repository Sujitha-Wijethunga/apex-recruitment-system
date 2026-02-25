<?php
include '../db.php';
session_start();

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password']; 

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();
    
    if ($result->num_rows > 0) {
        $_SESSION['logged'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['id'] = $user['id'];
        header("Location: ../index.php");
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
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="../navBar.css">
    <link rel="stylesheet"href="../footer.css">

</head>
<body>
<?php include '../navbar.php'?>
<div class="login-container">
    <div class="left-image">
        <img src="../Imgs/Login/login.png" alt="Login Image">
    </div>

    <div class="right-form">
        <form action="login.php" method="POST">
            <label for="username">Username:</label>
            <input type="text" name="username" required><br>

            <label for="password">Password:</label>
            <input type="password" name="password" required><br>

            <input type="submit" name="submit" value="Login">
        </form>
    </div>
</div>
<?php include '../footer.php'?>

</body>
</html>
