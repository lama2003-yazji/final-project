<?php
// restore_news.php
require_once 'functions.php';
requireLogin();
require 'config.php';
$user_id = $_SESSION['authUser']['id'];
$id = intval($_GET['id'] ?? 0);
$stmt = $connection->prepare("UPDATE news SET deleted = 0 WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
flash('success', 'News restored.');
header("Location: deleted_news.php");
exit;