<?php
session_start();
include '../db.php';



$id = $_SESSION['id'];


$sql = "DELETE FROM users WHERE id = '$id'";

if ($conn->query($sql) === TRUE) {
    // Remove session variables
    session_unset();
    session_destroy();

    // Redirect to index.php
    header("Location: ../index.php");
    exit();
} else {
    echo "Error deleting account: " . $conn->error;
}
?>
