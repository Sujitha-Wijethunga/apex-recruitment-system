<?php
include '../db.php';

$company_id = $_GET['id'];
$sql = "SELECT * FROM jobs WHERE company_id = '$company_id'";
$result = $conn->query($sql);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Job Listings</title>
    <link rel="stylesheet" href="show_jobs.css">
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="../navbar.css">
</head>

<body>
    <?php include '../navbar.php'?>
    <?php
    if ($result->num_rows > 0) {
        echo "<div class='container'>";
        while ($job = $result->fetch_assoc()) {
            echo "<div class='job'>";
            echo "<h2>" . htmlspecialchars($job['job_title']) . "</h2>";
            echo "<p><strong>Description:</strong> " . htmlspecialchars($job['job_description']) . "</p>";
            echo "<p><strong>Requirements:</strong> " . htmlspecialchars($job['job_requirements']) . "</p>";
            echo "<p><strong>Salary:</strong> " . htmlspecialchars($job['salary']) . "</p>";
            echo "<p><strong>Location:</strong> " . htmlspecialchars($job['location']) . "</p>";
            echo "<a href='show_job.php?id=" . $job['id'] . "' class='button'>View</a>";
            echo "<a href='edit_job.php?job_id=" . $job['id'] . "' class='button'>Edit</a>";
            echo "<a href='delete_job.php?job_id=" . $job['id'] . "' class='button delete-button' onclick='return confirm(\"Are you sure you want to delete this job?\");'>Delete</a>";
            echo "</div><hr>";
        }
        echo "</div>"; // Close container
    } else {
        echo "<div class='container'><p>No jobs found for this company.</p></div>";
    }
    ?>

</body>
<?php include '../footer.php'?>

</html>