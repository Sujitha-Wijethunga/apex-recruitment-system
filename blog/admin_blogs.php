<?php
include '../db.php';

$sql = "SELECT * FROM blogs"; // Query to fetch all blogs
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Blogs</title>
    <link rel="stylesheet" href="blog_list.css">
    <link rel="stylesheet" href="../navBar.css">
    <link rel="stylesheet" href="../footer.css">
</head>
<body>
    <?php include '../navbar.php'?>
    <div class="container">
        <h2>Manage Blogs</h2>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($blog = $result->fetch_assoc()): ?>
                <div class="blog">
                    <h3><?php echo htmlspecialchars($blog['title']); ?></h3>
                    <p><?php echo substr(htmlspecialchars($blog['content']), 0, 100); ?>...</p>
                    <a href="view_blog.php?id=<?php echo $blog['id']; ?>" class="button">View</a>
                    <a href="edit_blog.php?id=<?php echo $blog['id']; ?>" class="button">Edit</a>
                    <a href="delete_blog.php?id=<?php echo $blog['id']; ?>" class="button delete-button" onclick="return confirm('Are you sure you want to delete this blog post?');">Delete</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No blogs found.</p>
        <?php endif; ?>
    </div>
    <?php include '../footer.php'?>

</body>
</html>
