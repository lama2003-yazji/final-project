<?php
session_start();
include('config.php');

if (!isset($_SESSION['authUser'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_name = trim($_POST['category_name']);

    if ($category_name == '') {
        $error = "Please enter the category name ⚠";
    } else {
        $stmt = $connection->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $category_name);
        if ($stmt->execute()) {
            $success = " Done ✅";
        } else {
          $error = "An error occurred while editing❌";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>إضافة تصنيف - نظام الأخبار</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<style>
body { background: #f0f2f5; font-family: 'Cairo', sans-serif; }
.container { max-width: 600px; margin-top: 50px; }
.card { padding: 30px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
</style>
</head>
<body>

<div class="container">
    <div class="card">
        <h4 class="mb-4">➕ Add new categories</h4>

        <?php if ($error): ?><div class="alert alert-danger py-2"><?= $error ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success py-2"><?= $success ?></div><?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Categories name</label>
                <input type="text" name="category_name" class="form-control" placeholder="Write the categories name" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Categories add</button>
        </form>
        <a href="view_categories.php" class="btn btn-secondary mt-3 w-100">View all categories</a>
    </div>
</div>

</body>
</html>
