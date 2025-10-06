<?php
session_start();
include('config.php');

if (!isset($_SESSION['authUser'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? 0;

$stmt = $connection->prepare("UPDATE news SET deleted=1 WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: view_news.php");
exit();
?>