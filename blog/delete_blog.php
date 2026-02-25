<?php
include '../db.php';

$blog_id = $_GET['id'];

$sql = "DELETE FROM blogs WHERE id = '$blog_id'";
if ($conn->query($sql) === TRUE) {
    echo "Blog post deleted successfully!";
} else {
    echo "Error: " . $conn->error;
}

header("Location: admin_blogs.php");
exit();
?>
