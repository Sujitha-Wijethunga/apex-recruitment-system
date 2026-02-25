<?php
session_start();
include '../db.php';

$id = $_GET['id'];

if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$sql = "SELECT * FROM users WHERE id = '$id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $city = $_POST['city'];
    $school = $_POST['school'];
    $experience = $_POST['experience'];
    $age = $_POST['age'];
    $campus = $_POST['campus'];


    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['size'] > 0) {
        $profile_pic = 'uploads/' . basename($_FILES['profile_pic']['name']);
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $profile_pic);
    } else {
        $profile_pic = $user['profile_pic'];
    }

    $sql = "UPDATE users SET username='$username',email='$email', city='$city', school='$school', experience='$experience', age='$age', campus='$campus', profile_pic='$profile_pic' WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        echo "Update successful!";
        $username = $_SESSION['username'];
        header("Location: account.php");
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User Info</title>
    <link rel="stylesheet" href="User.css">
    <link rel="stylesheet" href="../navBar.css">
    <link rel="stylesheet" href="../footer.css">
</head>

<body>
<?php include '../navbar.php'?>
    <div class="container">
        <h2>Edit Your Information</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>User Name:</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

            <label>Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

            <label>City:</label>
            <input type="text" name="city" value="<?php echo htmlspecialchars($user['city']); ?>" required>

            <label>School:</label>
            <input type="text" name="school" value="<?php echo htmlspecialchars($user['school']); ?>">

            <label>Experience (in years):</label>
            <input type="text" name="experience" value="<?php echo htmlspecialchars($user['experience']); ?>">

            <label>Age:</label>
            <input type="number" name="age" value="<?php echo htmlspecialchars($user['age']); ?>">

            <label>Campus:</label>
            <input type="text" name="campus" value="<?php echo htmlspecialchars($user['campus']); ?>">

            <label>Profile Picture:</label>
            <input type="file" name="profile_pic">

            <button type="submit" class="button">Save Changes</button>
        </form>
    </div>
    <?php include '../footer.php'?>
</body>

</html>