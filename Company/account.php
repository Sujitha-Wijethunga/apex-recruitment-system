<?php
session_start();
include '../db.php';

if (!isset($_SESSION['logged']) || !isset($_SESSION['company_id'])) {
    header("Location: login_company.php");
    exit();
}

$company_id = $_SESSION['company_id'];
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
    <title>Company Account</title>
    <link rel="stylesheet" href="../navBar.css">
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="account.css">
</head>
<body>
<?php include '../navbar.php'?>

    <div class="container">
        <div class="company-pic">
            <?php if ($company['profile_pic']): ?>
                <img src="uploads/<?php echo htmlspecialchars($company['profile_pic']); ?>" alt="Profile Picture">
            <?php endif; ?>
        </div>

        <div class="company-info">
            <p><strong>Company Name:</strong> <?php echo htmlspecialchars($company['company_name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($company['email']); ?></p>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($company['location']); ?></p>
            <p><strong>Industry:</strong> <?php echo htmlspecialchars($company['industry']); ?></p>
        <div class="button-container">
            <a href="../Jobs/show_jobs.php?id=<?php echo $company['id']; ?>" class="button"> Posted jobs </a>
        </div>
        </div>

        <div class="button-container">
            <a href="edit_company.php" class="button">Edit Info</a>
            <a href="delete.php" class="button delete-button" onclick="return confirm('Are you sure you want to delete your company account?');">Delete Account</a>
            <a href="../Jobs/create_jobs.php" class="button"> POST JOB </a>
        </div>
        
    </div>
    



    <?php include '../footer.php'?>
</body>
</html>
