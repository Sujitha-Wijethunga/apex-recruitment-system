<?php
session_start();
include '../db.php';

if (!isset($_SESSION['logged']) || !isset($_SESSION['company_id'])) {
    header("Location: login.php");
    exit();
}

$company_id = $_SESSION['company_id'];


$sql = "DELETE FROM companies WHERE id = '$company_id'";

if ($conn->query($sql) === TRUE) {
    session_destroy();
    header("Location: login.php");
    exit();
} else {
    echo "Error deleting company: " . $conn->error;
}
?>
