<?php
include '../db.php';

$faq_id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $question = $_POST['question'];
    $answer = $_POST['answer'];

    $sql = "UPDATE faqs SET question='$question', answer='$answer' WHERE id='$faq_id'";
    if ($conn->query($sql) === TRUE) {
        echo "FAQ updated successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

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
    <title>Edit FAQ</title>
    <link rel="stylesheet" href="edit_faq.css">
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="../navBar.css">
</head>
<body>
    <?php include '../navbar.php'?>
    <div class="container">
        <h2>Edit FAQ</h2>
        <form action="edit_faq.php?id=<?php echo $faq_id; ?>" method="POST">
            <div class="form-group">
                <label for="question">Question</label>
                <input type="text" id="question" name="question" value="<?php echo htmlspecialchars($faq['question']); ?>" required>
            </div>
            <div class="form-group">
                <label for="answer">Answer</label>
                <textarea id="answer" name="answer" rows="10" required><?php echo htmlspecialchars($faq['answer']); ?></textarea>
            </div>
            <div class="form-group">
                <button type="submit">Update FAQ</button>
            </div>
        </form>
    </div>
    <?php include '../footer.php'?>

</body>
</html>
