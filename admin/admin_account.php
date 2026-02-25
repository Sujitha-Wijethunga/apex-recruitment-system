<?php
session_start();
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$admin_username = $_SESSION['admin_username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Account</title>
    <link rel="stylesheet" href="admin_account.css">
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="../navBar.css">
</head>
<body>
<?php include '../navbar.php'?>
<div class="admin-container">
    <h2>Welcome, <?php echo htmlspecialchars($admin_username); ?>!</h2>

    <div class="section">
        <div class="faq-section">
            <h3>FAQ Management</h3>
            <a href="../faq/create_faq.php" class="button1">Add FAQ</a>
            <a href="../faq/admin_faqs.php" class="button1">See All FAQs</a>
        </div>

        <div class="blog-section">
            <h3>Blog Management</h3>
            <a href="../blog/create_blog.php" class="button1">Add Blog</a>
            <a href="../blog/admin_blogs.php" class="button1">See All Blogs</a>
        </div>
    </div>
</div>
<?php include '../footer.php'?>

</body>
</html>
