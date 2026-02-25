<?php
session_start();
include '../db.php';

if (!isset($_SESSION['logged']) || !isset($_SESSION['company_id'])) {
    header("Location: login.php");
    exit();
}

$company_id = $_SESSION['company_id'];

if (isset($_POST['submit'])) {
    $company_name = $_POST['company_name'];
    $email = $_POST['email'];
    $location = $_POST['location'];
    $industry = $_POST['industry'];

    // Handle profile picture upload if a new one is selected
    if ($_FILES['profile_pic']['name']) {
        $profile_pic = $_FILES['profile_pic']['name'];
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($profile_pic);
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_file);
        $sql = "UPDATE companies SET company_name='$company_name', email='$email', location='$location', industry='$industry', profile_pic='$profile_pic' WHERE id='$company_id'";
    } else {
        $sql = "UPDATE companies SET company_name='$company_name', email='$email', location='$location', industry='$industry' WHERE id='$company_id'";
    }

    if ($conn->query($sql) === TRUE) {
        echo "Company information updated!";
        header("Location: account.php");
    } else {
        echo "Error: " . $conn->error;
    }
}

$sql = "SELECT * FROM companies WHERE id = '$company_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $company = $result->fetch_assoc();
} else {
    echo "Company not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Company Info</title>
    <link rel="stylesheet" href="registerCompany.css">
    <link rel="stylesheet" href="../navBar.css">
    <link rel="stylesheet" href="../footer.css">

</head>


<body>
    <?php include '../navbar.php'?>
    <div class="container" style="margin-top: 40px;margin-bottom: 40px;">
        <h2>Edit Company Information</h2>
        <form method="POST" enctype="multipart/form-data">
            <label for="company_name">Company Name</label>
            <input type="text" name="company_name" value="<?php echo htmlspecialchars($company['company_name']); ?>"
                required>

            <label for="email">Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($company['email']); ?>" required>

            <label for="location">Location</label>
            <input type="text" name="location" value="<?php echo htmlspecialchars($company['location']); ?>" required>

            <label for="industry">Industry</label>
            <input type="text" name="industry" value="<?php echo htmlspecialchars($company['industry']); ?>" required>

            <label for="profile_pic">Profile Picture</label>


            <?php if (!empty($company['profile_pic'])): ?>
                <img src="uploads/<?php echo htmlspecialchars($company['profile_pic']); ?>" alt="Profile Picture"
                    style="max-width: 150px; border-radius: 50%;"><br>
            <?php endif; ?>

            <input type="file" name="profile_pic" accept="image/*">

            <button type="submit" name="submit" class="button">Update Info</button>
        </form>

    </div>
    <?php include '../footer.php'?>
    
</body>

</html>