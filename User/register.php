<?php
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $city = $_POST['city'];
    $school = $_POST['school'];
    $experience = $_POST['experience'];
    $age = $_POST['age'];
    $campus = $_POST['campus'];

    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $profilePicName = $_FILES['profile_pic']['name'];
        $profilePicTmpName = $_FILES['profile_pic']['tmp_name'];
        $profilePicPath = 'uploads/' . $profilePicName;
        move_uploaded_file($profilePicTmpName, $profilePicPath);
    } else {
        $profilePicPath = null;
    }

    $sql = "INSERT INTO users (username, email, password, city, school, experience, age, campus, profile_pic) 
            VALUES ('$username', '$email', '$password', '$city', '$school', '$experience', '$age', '$campus', '$profilePicPath')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Registration successful!";
        header("Location: login.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link rel="stylesheet" href="User.css">
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="../navBar.css">

</head>
<body>
<?php include '../navbar.php'?>
<div class="container">
    <h2>User Register</h2>
    <form method="POST" enctype="multipart/form-data">
        <label for="username">Username</label>
        <input type="text" name="username" required>

        <label for="email">Email</label>
        <input type="email" name="email" required>

        <label for="password">Password</label>
        <input type="password" name="password" required>

        <label for="city">City</label>
        <input type="text" name="city" required>

        <label for="school">School</label>
        <input type="text" name="school" required>

        <label for="experience">Experience</label>
        <textarea name="experience" required></textarea>

        <label for="age">Age</label>
        <input type="number" name="age" required>

        <label for="campus">Campus</label>
        <input type="text" name="campus" required>

        <label for="profile_pic">Profile Picture</label>
        <input type="file" name="profile_pic" accept="image/*">

        <button type="submit" class="button1">Register</button>
    </form>
</div>
<?php include '../footer.php'?>
</body>
</html>
