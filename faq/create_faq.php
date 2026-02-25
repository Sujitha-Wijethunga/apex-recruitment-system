<?php
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $question = $_POST['question'];
    $answer = $_POST['answer'];

    $sql = "INSERT INTO faqs (question, answer) VALUES ('$question', '$answer')";
    if ($conn->query($sql) === TRUE) {
        echo "FAQ submitted successfully!";
        header("Location: admin_faqs.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create FAQ</title>
    <link rel="stylesheet" href="create_faq.css">
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="../navBar.css">
</head>
<body>
    <?php include '../navbar.php'?>
    <div class="container">
        <h2>Submit a New FAQ</h2>
        <form action="create_faq.php" method="POST">
            <div class="form-group">
                <label for="question">Question</label>
                <input type="text" id="question" name="question" placeholder="Enter the question" required>
            </div>
            <div class="form-group">
                <label for="answer">Answer</label>
                <textarea id="answer" name="answer" rows="10" placeholder="Provide the answer" required></textarea>
            </div>
            <div class="form-group">
                <button type="submit">Submit FAQ</button>
            </div>
        </form>
    </div>
    <?php include '../footer.php'?>

</body>
</html>
