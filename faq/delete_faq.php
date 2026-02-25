<?php
include '../db.php';

$faq_id = $_GET['id'];

$sql = "DELETE FROM faqs WHERE id = '$faq_id'";
if ($conn->query($sql) === TRUE) {
    echo "FAQ deleted successfully!";
} else {
    echo "Error: " . $conn->error;
}

header("Location: admin_faqs.php");
exit();
?>
