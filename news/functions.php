<?php

session_start();

function isLoggedIn() {
    return isset($_SESSION['authUser']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function e($str) {
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function flash($key = null, $value = null) {
    if ($key === null) return;
    if ($value === null) {
        if (isset($_SESSION['flash'][$key])) {
            $val = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $val;
        }
        return null;
    } else {
        $_SESSION['flash'][$key] = $value;
    }
}

function validateText($text) {
    return trim(htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
}


function uploadImage($fileInputName, $uploadDir = 'image/') {
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $f = $_FILES[$fileInputName];

    if ($f['size'] > 3 * 1024 * 1024) {
        return null;
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $f['tmp_name']);
    finfo_close($finfo);

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    if (!array_key_exists($mime, $allowed)) {
        return null;
    }

    $ext = $allowed[$mime];
    $safeName = uniqid('img_', true) . "." . $ext;

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $target = $uploadDir . $safeName;
    if (move_uploaded_file($f['tmp_name'], $target)) {
        return $safeName;
    }
    return null;
}
?>
