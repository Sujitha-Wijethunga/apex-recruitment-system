<?php
include '../db.php';

$blog_id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image = $_FILES['image']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($image);

    if ($image) {
        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
        $sql = "UPDATE blogs SET title='$title', content='$content', image='$image' WHERE id='$blog_id'";
    } else {
        $sql = "UPDATE blogs SET title='$title', content='$content' WHERE id='$blog_id'";
    }

    if ($conn->query($sql) === TRUE) {
        echo "Blog post updated successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

$sql = "SELECT * FROM blogs WHERE id = '$blog_id'";
$result = $conn->query($sql);
$blog = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Blog Post</title>
    <link rel="stylesheet" href="blog_edit.css">
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="../navBar.css">
</head>
<body>
<?php include '../navbar.php'?>
<div class="container">
    <h2>Edit Blog Post</h2>
    <form action="edit_blog.php?id=<?php echo $blog_id; ?>" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($blog['title']); ?>" required>
        </div>
        <div class="form-group">
            <label for="content">Content</label>
            <textarea id="content" name="content" rows="10" required><?php echo htmlspecialchars($blog['content']); ?></textarea>
        </div>
        <div class="form-group">
            <label for="image">Upload Image (Optional)</label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>
        <div class="form-group">
            <button type="submit">Update Blog Post</button>
        </div>
    </form>
</div>
<?php include '../footer.php'?>

</body>
</html>
