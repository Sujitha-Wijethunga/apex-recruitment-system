<?php
include '../db.php';

$blog_id = $_GET['id'];
$sql = "SELECT * FROM blogs WHERE id = '$blog_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $blog = $result->fetch_assoc();
} else {
    echo "Blog post not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Blog Post</title>
    <link rel="stylesheet" href="blog_view.css">
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="../navBar.css">
</head>
<body>
<?php include '../navbar.php'?>
<div class="container" style="margin-bottom: 300px;">
    <h2><?php echo htmlspecialchars($blog['title']); ?></h2>
    <p><?php echo htmlspecialchars($blog['content']); ?></p>
    <?php if ($blog['image']): ?>
        <img src="uploads/<?php echo htmlspecialchars($blog['image']); ?>" alt="Blog Image" style="max-width: 100%;">
    <?php endif; ?>
</div>
<?php include '../footer.php'?>

</body>
</html>
