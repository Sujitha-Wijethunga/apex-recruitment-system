<?php
include '../db.php';





$search_query = '';
if (isset($_GET['search'])) {
    $search_query = $_GET['search'];
    $sql = "SELECT jobs.*, companies.company_name FROM jobs 
            JOIN companies ON jobs.company_id = companies.id 
            WHERE jobs.job_title LIKE '%$search_query%' 
            OR jobs.job_description LIKE '%$search_query%' 
            OR jobs.location LIKE '%$search_query%' 
            OR companies.company_name LIKE '%$search_query%'
            OR jobs.salary LIKE '%$search_query%'"; 
} else {
    $sql = "SELECT jobs.*, companies.company_name FROM jobs 
            JOIN companies ON jobs.company_id = companies.id";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Job Postings</title>
    <link rel="stylesheet" href="job_listing.css">
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="../navBar.css">
</head>
<body>
    <?php include '../navbar.php'?>
<div class="container">
    <h2>All Job Postings</h2>
    
    
    <form method="GET" action="all_jobs.php">
        <input type="text" name="search" placeholder="Search jobs..." value="<?php echo htmlspecialchars($search_query); ?>">
        <button type="submit">Search</button>
    </form>

    
    <?php if ($result->num_rows > 0): ?>
        <?php while ($job = $result->fetch_assoc()): ?>
            <div class="job-posting">
                <h3><?php echo htmlspecialchars($job['job_title']); ?></h3>
                <p><strong>Company:</strong> <?php echo htmlspecialchars($job['company_name']); ?></p>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>
                <p><strong>Salary:</strong> <?php echo htmlspecialchars($job['salary']); ?></p>
                <p><?php echo substr(htmlspecialchars($job['job_description']), 0, 100); ?>...</p>
                <a href="show_job.php?id=<?php echo $job['id']; ?>" class="button">View More</a>
            </div>
            <hr>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No jobs found.</p>
    <?php endif; ?>
</div>
<div>
<footer>
        <div class="footer-container">
            <div class="footer-column">
                <h2>APEX Recruit</h2>
                <p>Discover your dream job with ApexRecruit, connecting you to top opportunities in various industries
                    and careers worldwide.</p>
                <div class="social-icons">
                    <a href="#"><img src="../imgs/home/facebook.png" alt="Facebook"></a>
                    <a href="#"><img src="../imgs/home/instagram.png" alt="Instagram"></a>
                    <a href="#"><img src="../imgs/home/linkedin.png" alt="Twitter"></a>
                    <a href="#"><img src="../imgs/home/twitter.png" alt="Twitter"></a>
                </div>
            </div>

            <div class="footer-column">
                <div class="footer-container">
                <div class="footer-column">
                    <h3>Features</h3>
                    <ul>
                        <li><a href="#">Jobs</a></li>
                        <li><a href="#">Companies</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="#">Contact us</a></li>
                        <li><a href="#">About us</a></li>
                    </ul>
                </div>
                </div>
            </div>
        </div>
    </footer>
</div>
</body>
</html>
