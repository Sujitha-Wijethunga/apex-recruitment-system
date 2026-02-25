<?php
include '../db.php';

$search_query = '';
if (isset($_GET['search'])) {
    $search_query = $_GET['search'];
    $sql = "SELECT * FROM blogs WHERE title LIKE '%$search_query%' OR content LIKE '%$search_query%'";
} else {
    $sql = "SELECT * FROM blogs";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Blogs</title>
    <link rel="stylesheet" href="blog_list.css">
    <link rel="stylesheet" href="../navBar.css">
    <link rel="stylesheet" href="../footer.css">
</head>
<body>
    <?php include '../navbar.php' ?>
    <div class="container" style="margin-bottom: 300px;">
        <h2>All Blogs</h2>
        <form action="all_blogs.php" method="GET">
            <input type="text" name="search" placeholder="Search Blogs..." value="<?php echo htmlspecialchars($search_query); ?>">
            <button type="submit">Search</button>
        </form>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($blog = $result->fetch_assoc()): ?>
                <div class="blog">
                    <h3><?php echo htmlspecialchars($blog['title']); ?></h3>
                    <p><?php echo substr(htmlspecialchars($blog['content']), 0, 100); ?>...</p>
                    <a href="view_blog.php?id=<?php echo $blog['id']; ?>" class="button">Read More</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No blogs found.</p>
        <?php endif; ?>
    </div>
    <?php include '../footer.php' ?>

</body>
</html>
