<?php
session_start();
include '../db.php';

if (!isset($_SESSION['logged']) || !isset($_SESSION['company_id'])) {
    header("Location: login_company.php");
    exit();
}

$job_id = $_GET['job_id']; // Get job ID from URL parameter
$sql = "SELECT * FROM jobs WHERE id = '$job_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $job = $result->fetch_assoc();
} else {
    echo "Job not found.";
    exit();
}

if (isset($_POST['submit'])) {
    $job_title = $_POST['job_title'];
    $job_description = $_POST['job_description'];
    $job_requirements = $_POST['job_requirements'];
    $salary = $_POST['salary'];
    $location = $_POST['location'];
    $mobile_number = $_POST['mobile_number']; // Mobile number field

    $sql = "UPDATE jobs SET job_title='$job_title', job_description='$job_description', 
            job_requirements='$job_requirements', salary='$salary', location='$location', 
            mobile_number='$mobile_number' WHERE id='$job_id'";

    if ($conn->query($sql) === TRUE) {
        echo "Job updated successfully!";
        header("Location: ../company/account.php");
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
    <title>Edit Job</title>
    <link rel="stylesheet" href="edit_job.css">
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="../navBar.css">
</head>
<body>
<?php include '../navbar.php'?>
<div class="container">
    <h2>Edit Job Post</h2>
    <form method="POST">
        <label for="job_title">Job Title</label>
        <input type="text" name="job_title" value="<?php echo htmlspecialchars($job['job_title']); ?>" required>

        <label for="job_description">Job Description</label>
        <textarea name="job_description" required><?php echo htmlspecialchars($job['job_description']); ?></textarea>

        <label for="job_requirements">Job Requirements</label>
        <textarea name="job_requirements" required><?php echo htmlspecialchars($job['job_requirements']); ?></textarea>

        <label for="salary">Salary</label>
        <input type="text" name="salary" value="<?php echo htmlspecialchars($job['salary']); ?>" required>

        <label for="location">Location</label>
        <input type="text" name="location" value="<?php echo htmlspecialchars($job['location']); ?>" required>

        <label for="mobile_number">Mobile Number</label>
        <input type="text" name="mobile_number" value="<?php echo htmlspecialchars($job['mobile_number']); ?>" required> <!-- Mobile number field -->

        <button type="submit" name="submit" class="button">Update Job</button>
    </form>
</div>
<?php include '../footer.php'?>

</body>
</html>
