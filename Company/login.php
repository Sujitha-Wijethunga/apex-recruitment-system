<?php
session_start();
include '../db.php';

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM companies WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $company = $result->fetch_assoc();
        if ($password == $company['password']) {
            $_SESSION['logged'] = true;
            $_SESSION['company_id'] = $company['id'];
            header("Location: account.php");
            exit();
        } else {
            echo "<script>alert('Invalid password!');</script>";
        }
    } else {
        echo "<script>alert('Company not found!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Login</title>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="../navBar.css">
    <link rel="stylesheet" href="../footer.css">
</head>

<body>
<?php include '../navbar.php'?>
    <div class="login-container">
        <div class="left-image">
            <img src="../imgs/Login/login.png" alt="Company Login Image">
        </div>

        <div class="right-form">
            <h2>Company Login</h2>
            <form action="login.php" method="POST">
                <label for="email">Email:</label>
                <input type="email" name="email" required><br>

                <label for="password">Password:</label>
                <input type="password" name="password" required><br>

                <input type="submit" name="submit" value="Login" class="button">
            </form>
        </div>
    </div>
    <?php include '../footer.php'?>
</body>

</html>