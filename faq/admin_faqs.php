<?php
include '../db.php';

$sql = "SELECT * FROM faqs";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage FAQs</title>
    <link rel="stylesheet" href="admin_faqs.css">
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="../navBar.css">
</head>
<body>
    <?php include '../navbar.php'?>
    <div class="container">
        <h2>Manage FAQs</h2>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($faq = $result->fetch_assoc()): ?>
                <div class="faq">
                    <h3><?php echo htmlspecialchars($faq['question']); ?></h3>
                    <p><?php echo htmlspecialchars($faq['answer']); ?></p>
                    <a href="edit_faq.php?id=<?php echo $faq['id']; ?>" class="button">Edit</a>
                    <a href="delete_faq.php?id=<?php echo $faq['id']; ?>" class="button delete-button" onclick="return confirm('Are you sure you want to delete this FAQ?');">Delete</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No FAQs found.</p>
        <?php endif; ?>
    </div>
    <?php include '../footer.php'?>

</body>
</html>
