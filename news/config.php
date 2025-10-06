<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$connection = new mysqli("localhost", "root", "", "final_project1");
if ($connection->connect_error) {
    die("Database connection failed: " . $connection->connect_error);
}
$connection->set_charset("utf8mb4");
?>
