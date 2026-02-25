<?php
include '../db.php';

$faq_id = $_GET['id'];
$sql = "SELECT * FROM faqs WHERE id = '$faq_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $faq = $result->fetch_assoc();
} else {
    echo "FAQ not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ Details</title>
    <link rel="stylesheet" href="read_faq.css">
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="../navBar.css">
</head>
<body>
    <?php include '../navbar.php'?>
    <div class="container" style="margin-bottom: 300px;">
        <h2><?php echo htmlspecialchars($faq['question']); ?></h2>
        <p><?php echo htmlspecialchars($faq['answer']); ?></p>
    </div>
    <?php include '../footer.php'?>

</body>
</html>
