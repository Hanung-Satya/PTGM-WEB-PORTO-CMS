# PHP Portfolio CMS

This is a complete portfolio website with a custom Content Management System (CMS) built using PHP and MySQL.

## Core Technology
- **Backend**: PHP
- **Database**: MySQL
- **Frontend**: HTML, CSS, JavaScript (for interactions)
- **Authentication**: PHP Sessions

---

## How to Set Up

### 1. Database Setup
1.  Open your MySQL management tool (like phpMyAdmin).
2.  Create a new database named `portfolio_cms`.
3.  Import the `database.sql` file into the `portfolio_cms` database. This will create all the necessary tables and populate them with sample data.

### 2. Configuration
1.  Open the `config/db.php` file.
2.  Update the database credentials if they are different from the defaults:
    ```php
    define('DB_HOST', 'localhost');
    define('DB_USERNAME', 'root');
    define('DB_PASSWORD', ''); // Your MySQL password
    define('DB_NAME', 'portfolio_cms');
    ```

### 3. Running the Project
1.  Place the entire project folder into your web server's root directory (e.g., `htdocs` for XAMPP, `www` for WampServer).
2.  Start your web server (e.g., Apache).
3.  Open your web browser and navigate to the project directory.
    - **Frontend**: `http://localhost/your-project-folder-name/`
    - **Admin Panel**: `http://localhost/your-project-folder-name/admin/`

---

## Admin Access

- **URL**: `http://localhost/your-project-folder-name/admin/`
- **Email**: `admin@example.com`
- **Password**: `password123`

From the admin panel, you can manage all the content that appears on the public-facing portfolio website.
