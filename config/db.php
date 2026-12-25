<?php
// Starts the session (needed on every page that checks who's logged in)
session_start();

// Connect to MySQL. Default XAMPP MySQL user is "root" with no password.
$conn = new mysqli("localhost", "root", "", "gatepass_db");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Helper: redirect and stop execution
function redirect($url) {
    header("Location: $url");
    exit();
}

// Helper: require a specific role to view this page
function require_role($role) {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== $role) {
        redirect("/gatepass/auth/login.php");
    }
}

// Helper: escape output to prevent HTML injection
function h($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES);
}