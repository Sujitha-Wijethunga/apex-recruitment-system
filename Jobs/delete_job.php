<?php
session_start();
include '../db.php';

if (!isset($_SESSION['logged']) || !isset($_SESSION['company_id'])) {
    header("Location: login_company.php");
    exit();
}

$job_id = $_GET['job_id']; // Get job ID from URL parameter
$sql = "DELETE FROM jobs WHERE id = '$job_id'";

if ($conn->query($sql) === TRUE) {
    echo "Job deleted successfully!";
    header("Location: ../company/account.php");
} else {
    echo "Error: " . $conn->error;
}
?>
