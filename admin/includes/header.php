<?php
require_once __DIR__ . '/../../config/app.php';

// This is a placeholder for getting the current page name
$current_page_url = $_SERVER['REQUEST_URI'];
$page_title = 'Dashboard'; // Default Title
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/admin.css">
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>CMS Admin</h2>
        </div>
        <nav>
            <a href="<?php echo BASE_URL; ?>admin/index.php">Dashboard</a>
            <a href="<?php echo BASE_URL; ?>admin/profile/edit.php">Profile</a>
            <a href="<?php echo BASE_URL; ?>admin/projects/">Projects</a>
            <a href="<?php echo BASE_URL; ?>admin/skills/">Skills</a>
            <a href="<?php echo BASE_URL; ?>admin/experience/">Experience</a>
            <a href="<?php echo BASE_URL; ?>admin/education/">Education</a>
        </nav>
        <div class="sidebar-footer">
            <a href="<?php echo BASE_URL; ?>admin/auth/logout.php" class="logout">Logout</a>
        </div>
    </aside>
    <main class="main-content">
        <header class="page-header">
            <h1><?php echo htmlspecialchars($page_title); ?></h1>
            <!-- Optional: Add admin name or other info here -->
        </header>
