<?php
include '../db.php';

if (isset($_POST['submit'])) {
    $company_name = $_POST['company_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $location = $_POST['location'];
    $industry = $_POST['industry'];
    $profile_pic = $_FILES['profile_pic']['name'];


    $target_dir = "uploads/";
    $target_file = $target_dir . basename($profile_pic);
    move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_file);


    $sql = "INSERT INTO companies (company_name, email, password, location, industry, profile_pic) VALUES ('$company_name', '$email', '$password', '$location', '$industry', '$profile_pic')";
    if ($conn->query($sql) === TRUE) {
        echo "Company registered successfully!";
        header("Location: login.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Registration</title>
    <link rel="stylesheet" href="registerCompany.css">
    <link rel="stylesheet" href="../navBar.css">
    <link rel="stylesheet" href="../footer.css">
</head>

<body>
    <?php
    session_start();
    ?>
    <div>
    <?php include '../navbar.php'?>
        <div class="container" style="margin-top: 10px;margin-bottom: 10px;">
            <h2>Register Company</h2>
            <form method="POST" enctype="multipart/form-data">
                <label for="company_name">Company Name</label>
                <input type="text" name="company_name" required>

                <label for="email">Email</label>
                <input type="email" name="email" required>

                <label for="password">Password</label>
                <input type="password" name="password" required>

                <label for="location">Location</label>
                <input type="text" name="location" required>

                <label for="industry">Industry</label>
                <input type="text" name="industry" required>

                <label for="profile_pic">Profile Picture</label>
                <input type="file" name="profile_pic" accept="image/*">

                <button type="submit" name="submit" class="button">Register Company</button>
            </form>
        </div>
    </div>
    <?php include '../footer.php'?>
</body>

</html>