<?php
include '../db.php';

$search_query = '';
if (isset($_GET['search'])) {
    $search_query = $_GET['search'];
    $sql = "SELECT * FROM faqs WHERE question LIKE '%$search_query%' OR answer LIKE '%$search_query%'";
} else {
    $sql = "SELECT * FROM faqs";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All FAQs</title>
    <link rel="stylesheet" href="read_faqs.css">
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="../navBar.css">
</head>
<body>
    <?php include '../navbar.php'?>
    <div class="container" style="margin-bottom: 300px;">
        <h2>All FAQs</h2>
        <form action="read_faqs.php" method="GET">
            <input type="text" name="search" placeholder="Search FAQs..." value="<?php echo htmlspecialchars($search_query); ?>">
            <button type="submit">Search</button>
        </form>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($faq = $result->fetch_assoc()): ?>
                <div class="faq">
                    <h3><?php echo htmlspecialchars($faq['question']); ?></h3>
                    <p><?php echo htmlspecialchars($faq['answer']); ?></p>
                    <a href="read_faq.php?id=<?php echo $faq['id']; ?>" class="button">View More</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No FAQs found.</p>
        <?php endif; ?>
    </div>
    <?php include '../footer.php'?>

</body>
</html>
