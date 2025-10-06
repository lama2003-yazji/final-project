<?php
session_start();
include('config.php');

/** @var mysqli $connection */  

if (!isset($_SESSION['authUser'])) {
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "DELETE FROM categories WHERE id = $id";
    if($connection->query($sql)){
        header("Location: view_category.php");
        exit;
    } else {
        echo "An error occurred while deleting the category " . $connection->error;
    }
} else {
    echo "Not specified for deletion";
    exit;
}
?>