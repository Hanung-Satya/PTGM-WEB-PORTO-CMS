<?php
require_once __DIR__ . '/../config/db.php';

function get_profile_data() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM profile WHERE id = 1");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return null;
    }
}

function get_all_projects() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

function get_all_skills() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM skills ORDER BY proficiency DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

function get_all_experience() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM experience ORDER BY start_date DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

function get_all_education() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM education ORDER BY end_year DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}
