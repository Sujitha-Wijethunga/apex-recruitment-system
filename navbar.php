<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>


<div class="header1">
    <!-- <header> -->
        <div class="logo">
            <img src="/apex/site/images/logo_transparent.png" alt="Logo">
        </div>
        <nav>
            <ul>
                <li><a href="/apex/site/index.php">Home</a></li>
                <li><a href="/apex/site/Jobs/all_jobs.php">Job Board</a></li>
                <li><a href="/apex/site/blog/all_blogs.php">Blogs</a></li>
                <li><a href="/apex/site/faq/read_faqs.php">FAQ</a></li>

                <?php if (isset($_SESSION['logged']) && $_SESSION['logged'] === true): ?>
                    <?php if(isset( $_SESSION['company_id'])):?>
                        <li><a href="/apex/site/Company/account.php" class="button login">Account</a></li>
                    <?php else:?>
                        <li><a href="/apex/site/User/account.php" class="button login">Account</a></li>
                    <?php endif;?>
                    <li><a href="/apex/site/User/logout.php" class="button login">Logout</a></li>
                <?php elseif(isset($_SESSION['admin_logged'])) :?>
                    <li><a href="/apex/site/admin/admin_account.php" class="button login">Account</a></li>
                    <li><a href="/apex/site/User/logout.php" class="button login">Logout</a></li>
                <?php else: ?>
                    <!-- Login Dropdown -->
                    <li class="dropdown">
                        <a href="#" class="button login dropdown-btn">Login</a>
                        <ul class="dropdown-content">
                            <li><a href="/apex/site/User/login.php">As a User</a></li>
                            <li><a href="/apex/site/Company/login.php">As a Company</a></li>
                            <li><a href="/apex/site/admin/admin_login.php">As a Admin</a></li>
                        </ul>
                    </li>

                    <!-- Sign Up Dropdown -->
                    <li class="dropdown">
                        <a href="#" class="button signup dropdown-btn">Sign Up</a>
                        <ul class="dropdown-content">
                            <li><a href="/apex/site/User/register.php">As a User</a></li>
                            <li><a href="/apex/site/Company/register.php">As a Company</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    <!-- </header> -->
</div>
