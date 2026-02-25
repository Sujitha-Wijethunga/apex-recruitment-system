<?php
session_start();
include '../db.php';

if (!isset($_SESSION['logged']) || !isset($_SESSION['company_id'])) {
    header("Location: ../Company/login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $job_title = $_POST['job_title'];
    $job_description = $_POST['job_description'];
    $job_requirements = $_POST['job_requirements'];
    $salary = $_POST['salary'];
    $location = $_POST['location'];
    $mobile_number = $_POST['mobile_number'];
    $company_id = $_SESSION['company_id']; // Get company ID from the session

    $sql = "INSERT INTO jobs (company_id, job_title, job_description, job_requirements, salary, location, mobile_number) 
            VALUES ('$company_id', '$job_title', '$job_description', '$job_requirements', '$salary', '$location', '$mobile_number')";

    if ($conn->query($sql) === TRUE) {
        echo "Job posted successfully!";
        header("Location: all_jobs.php");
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
    <title>Create Job</title>
    <link rel="stylesheet" href="create_job.css">
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="../navBar.css">

</head>
<body>
<div>
    <?php include '../navbar.php'?>
</div>
<div class="container">
    <h2>Create a Job Post</h2>
    <form method="POST">
        <label for="job_title">Job Title</label>
        <input type="text" name="job_title" required>

        <label for="job_description">Job Description</label>
        <textarea name="job_description" required></textarea>

        <label for="job_requirements">Job Requirements</label>
        <textarea name="job_requirements" required></textarea>

        <label for="salary">Salary</label>
        <input type="text" name="salary" required>

        <label for="location">Location</label>
        <input type="text" name="location" required>

        <label for="mobile_number">Mobile Number</label>
        <input type="text" name="mobile_number" required> <!-- New mobile number input -->

        <button type="submit" name="submit" class="button">Post Job</button>
    </form>
</div>
<?php include '../footer.php'?>

</body>
</html>
