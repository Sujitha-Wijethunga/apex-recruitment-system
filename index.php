<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ApexRecruit-Home</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="footer.css">
    <link rel="stylesheet" href="navBar.css">

</head>

<body>
    
    <?php include 'navbar.php'?>

    <main>
        <video class="background-video" autoplay muted loop>
            <source src="imgs/Home/Bvideo.mp4" type="video/mp4">
        </video>

        <div class="content">
            <h1>Welcome to ApexRecruit</h1>
        </div>

        <div class="section">
            <div class="left">
                <img src="imgs/Home/findjob.jpg" alt="Find a Job">
            </div>
            <div class="right">
                <h2>Find a Job</h2>
                <p>Explore a wide range of job opportunities that match your skills and career aspirations. Click below
                    to start your job search.</p>
                <a href="User/login.php" class="btn">Start Job Search</a>
            </div>
        </div>

        <!-- Blogs Section -->
        <div class="section">
            <div class="right">
                <h2>Blogs</h2>
                <p>Stay updated with the latest job market trends, career tips, and success stories. Click below to
                    explore our blogs.</p>
                <a href="/apex/site/blog/all_blogs.php" class="btn">Read Blogs</a>
            </div>
            <div class="left">
                <img src="imgs/Home/blogs.png" alt="Blogs">
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="section">
            <div class="left">
                <img src="imgs/Home/faq.jpg" alt="FAQ">
            </div>
            <div class="right">
                <h2>FAQ</h2>
                <p>Have questions? Find answers to the most frequently asked questions about our services. Click below
                    to get more information.</p>
                <a href="/apex/site/faq/read_faqs.php" class="btn">View FAQs</a>
            </div>
        </div>
    </main>

    <?php include 'footer.php' ?>


    

</body>

</html>