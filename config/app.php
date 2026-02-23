<?php
// Deteksi protokol
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";

// Ambil host (localhost)
$host = $_SERVER['HTTP_HOST'];

// Ambil path project (ini akan menghasilkan '/web-cms/')
// Kita ambil script name, tapi kita potong hanya sampai folder utamanya saja
$script_name = $_SERVER['SCRIPT_NAME'];
$project_folder = explode('/', trim($script_name, '/'))[0];

define('BASE_URL', $protocol . $host . '/' . $project_folder . '/');