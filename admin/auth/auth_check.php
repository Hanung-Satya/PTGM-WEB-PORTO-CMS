<?php
session_start();
require_once __DIR__ . '/../../config/app.php';

// If the user is not logged in, redirect to the login page.
if (!isset($_SESSION['admin_user'])) {
    header("Location: " . BASE_URL . "/admin/auth/login.php");
    exit;
}
