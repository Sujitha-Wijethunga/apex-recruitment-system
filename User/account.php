<?php
session_start();
include '../db.php';



if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$id= $_SESSION['id'];
$sql = "SELECT * FROM users WHERE id = '$id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Account</title>
    <link rel="stylesheet" href="account.css">
    <link rel="stylesheet" href="../navBar.css">
    <link rel="stylesheet" href="../footer.css">
</head>

<body>
    <?php include '../navbar.php'?>
    <div class="container">
        <div class="profile-pic">
            <?php if ($user['profile_pic']): ?>
                <img src="<?php echo htmlspecialchars($user['profile_pic']); ?>" alt="Profile Picture">
            <?php else: ?>
                <img src="path/to/default-profile.jpg" alt="Default Profile Picture">
            <?php endif; ?>
        </div>


        <div class="user-info">
            <h2>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h2>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>City:</strong> <?php echo htmlspecialchars($user['city']); ?></p>
            <p><strong>School:</strong> <?php echo htmlspecialchars($user['school']); ?></p>
            <p><strong>Experience:</strong> <?php echo htmlspecialchars($user['experience']); ?></p>
            <p><strong>Age:</strong> <?php echo htmlspecialchars($user['age']); ?></p>
            <p><strong>Campus:</strong> <?php echo htmlspecialchars($user['campus']); ?></p>

            <div class="button-container">
                <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="button">Edit Info</a>
                <a href="delete.php" class="button delete-button"
                    onclick="return confirm('Are you sure you want to delete your account?');">Delete Account</a>
            </div>
        </div>
    </div>
    <?php include '../footer.php'?>
    
</body>

</html>