<?php
session_start();
/* Database Connection gamit ang PDO */
$host = "localhost";
$dbname = "Paw_Connect";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}

/* Check if user logged in */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/* Require login */
function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit();
    }
}
?>