<?php
require_once __DIR__ . '/../config/app.php';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jane Doe - Portfolio</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <a href="<?php echo BASE_URL; ?>index.php" class="logo">JD</a>
            <nav class="main-nav">
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>index.php" class="<?= ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="<?php echo BASE_URL; ?>about.php" class="<?= ($current_page == 'about.php') ? 'active' : ''; ?>">About</a></li>
                    <li><a href="<?php echo BASE_URL; ?>projects.php" class="<?= ($current_page == 'projects.php') ? 'active' : ''; ?>">Projects</a></li>
                    <li><a href="<?php echo BASE_URL; ?>skills.php" class="<?= ($current_page == 'skills.php') ? 'active' : ''; ?>">Skills & Exp</a></li>
                    <li><a href="<?php echo BASE_URL; ?>contact.php" class="<?= ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
