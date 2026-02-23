<?php
session_start();
require_once '../../config/app.php';

// Unset all of the session variables
$_SESSION = array();

// Destroy the session.
session_destroy();

// Redirect to login page
header("Location: " . BASE_URL . "/admin/auth/login.php");
exit;
