<!-- <?php
include '../db.php';

$job_id = $_GET['id']; // Get job ID from URL parameter

// SQL query to join jobs and companies tables to get job and company details
$sql = "SELECT jobs.*, companies.company_name, companies.email 
        FROM jobs 
        JOIN companies ON jobs.company_id = companies.id 
        WHERE jobs.id = '$job_id'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $job = $result->fetch_assoc();
    echo "<div class='job'>";
    echo "<h2>" . htmlspecialchars($job['job_title']) . "</h2>";
    echo "<p><strong>Company:</strong> " . htmlspecialchars($job['company_name']) . "</p>";
    echo "<p><strong>Company Email:</strong> " . htmlspecialchars($job['email']) . "</p>";
    echo "<p><strong>Description:</strong> " . htmlspecialchars($job['job_description']) . "</p>";
    echo "<p><strong>Requirements:</strong> " . htmlspecialchars($job['job_requirements']) . "</p>";
    echo "<p><strong>Salary:</strong> " . htmlspecialchars($job['salary']) . "</p>";
    echo "<p><strong>Location:</strong> " . htmlspecialchars($job['location']) . "</p>";
    echo "<p><strong>Mobile Number:</strong> " . htmlspecialchars($job['mobile_number']) . "</p>";
    echo "</div>";
} else {
    echo "Job not found.";
}
?> -->

<?php
include '../db.php';

$job_id = $_GET['id']; // Get job ID from URL parameter
$sql = "SELECT jobs.*, companies.company_name, companies.email 
        FROM jobs 
        JOIN companies ON jobs.company_id = companies.id 
        WHERE jobs.id = '$job_id'";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Details</title>
    <link rel="stylesheet" href="show_job.css">
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="../navBar.css">
</head>

<body>
    <?php include '../navbar.php'?>
    <div class="container">
        <!-- Job details will be dynamically generated from the PHP code -->
        <?php
        if ($result->num_rows > 0) {
            $job = $result->fetch_assoc();
            echo "<div class='job'>";
            echo "<h2>" . htmlspecialchars($job['job_title']) . "</h2>";
            echo "<p><strong>Company:</strong> " . htmlspecialchars($job['company_name']) . "</p>";
            echo "<p><strong>Company Email:</strong> " . htmlspecialchars($job['email']) . "</p>";
            echo "<p><strong>Description:</strong> " . htmlspecialchars($job['job_description']) . "</p>";
            echo "<p><strong>Requirements:</strong> " . htmlspecialchars($job['job_requirements']) . "</p>";
            echo "<p><strong>Salary:</strong> " . htmlspecialchars($job['salary']) . "</p>";
            echo "<p><strong>Location:</strong> " . htmlspecialchars($job['location']) . "</p>";
            echo "<p><strong>Mobile Number:</strong> " . htmlspecialchars($job['mobile_number']) . "</p>";
            echo "</div>";
        } else {
            echo "Job not found.";
        }
        ?>

    </div>
    <?php include '../footer.php'?>
</body>

</html>