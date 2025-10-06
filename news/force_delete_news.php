<?php
// force_delete_news.php
require_once 'functions.php';
requireLogin();
require 'config.php';
$user_id = $_SESSION['authUser']['id'];
$id = intval($_GET['id'] ?? 0);

// get image name to delete file
$stmt = $connection->prepare("SELECT image FROM news WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
if ($res && !empty($res['image']) && file_exists('image/'.$res['image'])) {
    @unlink('image/'.$res['image']);
}

$del = $connection->prepare("DELETE FROM news WHERE id = ? AND user_id = ?");
$del->bind_param("ii", $id, $user_id);
$del->execute();
flash('success', 'News permanently deleted.');
header("Location: deleted_news.php");
exit;