# ApexRecruit

A web-based job portal that connects job seekers with employers. Built with PHP and MySQL, ApexRecruit allows users to browse job listings, companies to post opportunities, and admins to manage platform content.

---

## Features

**For Job Seekers**
- Register and manage a personal profile (with profile picture upload)
- Browse and search all available job listings
- View detailed job postings from companies

**For Companies**
- Register a company account with logo and industry info
- Post, edit, and delete job listings
- Manage company profile

**For Admins**
- Dedicated admin login and dashboard
- Manage blog posts (create, edit, delete)
- Manage FAQs (create, edit, delete)

**General**
- Home page with video background
- Blog section with articles
- FAQ section
- About Us and Contact Us pages
- Responsive navbar with role-based navigation (User / Company / Admin)

---

## Tech Stack

- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML, CSS (vanilla)
- **Server:** Apache (via XAMPP/WAMP or similar)

---

## Project Structure

```
site/
├── index.php              # Homepage
├── navbar.php             # Shared navigation bar
├── footer.php             # Shared footer
├── db.php                 # Database connection
├── index.css / navBar.css / footer.css
│
├── User/                  # Job seeker auth & profile
│   ├── register.php
│   ├── login.php
│   ├── account.php
│   ├── edit_user.php
│   ├── delete.php
│   └── logout.php
│
├── Company/               # Company auth & profile
│   ├── register.php
│   ├── login.php
│   ├── account.php
│   ├── edit_company.php
│   └── delete.php
│
├── Jobs/                  # Job listing management
│   ├── all_jobs.php
│   ├── show_jobs.php
│   ├── show_job.php
│   ├── create_jobs.php
│   ├── edit_job.php
│   └── delete_job.php
│
├── admin/                 # Admin panel
│   ├── admin_login.php
│   └── admin_account.php
│
├── blog/                  # Blog management
│   ├── all_blogs.php
│   ├── view_blog.php
│   ├── create_blog.php
│   ├── edit_blog.php
│   ├── delete_blog.php
│   └── admin_blogs.php
│
├── faq/                   # FAQ management
│   ├── read_faqs.php
│   ├── read_faq.php
│   ├── create_faq.php
│   ├── edit_faq.php
│   ├── delete_faq.php
│   └── admin_faqs.php
│
├── other/                 # Static pages
│   ├── about_us.php
│   └── contact_us.php
│
└── Imgs/                  # Static assets (images, video)
```

---

## Getting Started

### Prerequisites

- PHP 7.4+
- MySQL 5.7+
- A local server environment such as [XAMPP](https://www.apachefriends.org/) or [WAMP](https://www.wampserver.com/)

### Installation

1. **Clone or copy** the project into your web server's root directory (e.g., `htdocs/apex/site` for XAMPP).

2. **Create the database.** Open phpMyAdmin (or your MySQL client) and create a database named `job_portal`.

3. **Import the schema.** Create the following tables at minimum:

   ```sql
   CREATE TABLE users (
       id INT AUTO_INCREMENT PRIMARY KEY,
       username VARCHAR(100),
       email VARCHAR(100),
       password VARCHAR(255),
       city VARCHAR(100),
       school VARCHAR(100),
       experience VARCHAR(100),
       age INT,
       campus VARCHAR(100),
       profile_pic VARCHAR(255)
   );

   CREATE TABLE companies (
       id INT AUTO_INCREMENT PRIMARY KEY,
       company_name VARCHAR(100),
       email VARCHAR(100),
       password VARCHAR(255),
       location VARCHAR(100),
       industry VARCHAR(100),
       profile_pic VARCHAR(255)
   );

   CREATE TABLE jobs (
       id INT AUTO_INCREMENT PRIMARY KEY,
       company_id INT,
       job_title VARCHAR(100),
       job_description TEXT
   );

   CREATE TABLE blogs (
       id INT AUTO_INCREMENT PRIMARY KEY,
       title VARCHAR(255),
       content TEXT,
       image VARCHAR(255)
   );

   CREATE TABLE faqs (
       id INT AUTO_INCREMENT PRIMARY KEY,
       question VARCHAR(255),
       answer TEXT
   );
   ```

4. **Configure the database connection** in `db.php`:

   ```php
   $host = "localhost";
   $user = "root";
   $password = "";       // update if needed
   $database = "job_portal";
   ```

5. **Start your server** and navigate to `http://localhost/apex/site/index.php`.

---

## Security Notes

> ⚠️ This project is intended for educational/demo purposes. Before deploying to production, the following should be addressed:

- **SQL Injection:** User input is not sanitized — use prepared statements throughout.
- **Password Hashing:** Passwords are stored in plain text — use `password_hash()` and `password_verify()`.
- **Input Validation:** Add server-side validation for all form fields.
- **File Upload Security:** Uploaded files are not validated for type or size.

---

## License

This project is open source and available for educational use.
