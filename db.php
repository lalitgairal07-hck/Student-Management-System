<?php
// Database connection settings
$server = '127.0.0.1';
$database = 'school_db';
$username = 'phpuser';
$password = 'php123';

// Connect to MySQL using PDO
try {
    $pdo = new PDO("mysql:host=$server;dbname=$database;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Connection successful
} catch (PDOException $error) {
    die("Connection failed: " . $error->getMessage());
}
?>