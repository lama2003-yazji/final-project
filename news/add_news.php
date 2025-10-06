<?php
session_start();
include('config.php');

if (!isset($_SESSION['authUser'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

$categories = $connection->query("SELECT * FROM categories ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = $_POST['category_id'];
    $image = $_FILES['image'];

    if ($title == '' || $content == '' || $category_id == '') {
        $error = "جميع الحقول مطلوبة ⚠";
    } else {
    
        $imgName = '';
        if ($image['name']) {
            $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
            $imgName = time().'_'.rand(1000,9999).'.'.$ext;
            move_uploaded_file($image['tmp_name'], 'image/'.$imgName);
        }

        $stmt = $conn->prepare("INSERT INTO news (title, content, category_id, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $title, $content, $category_id, $imgName);
        if ($stmt->execute()) {
            $success = "done ✅";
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
<title>إضافة خبر - نظام الأخبار</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<style>
body { background: #f0f2f5; font-family: 'Cairo', sans-serif; }
.container { max-width: 700px; margin-top: 50px; }
.card { padding: 30px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
</style>
</head>
<body>

<div class="container">
    <div class="card">
        <h4 class="mb-4">📰 Add new news</h4>

        <?php if ($error): ?><div class="alert alert-danger py-2"><?= $error ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success py-2"><?= $success ?></div><?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
              <label class="form-label">New address</label>
                <input type="text" name="title" class="form-control" placeholder="Write new address" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Categories</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Choose categories</option>
                    <?php while($cat = $categories->fetch_assoc()): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">news content</label>
                <textarea name="content" class="form-control" rows="6" placeholder="write the news content" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">news photo</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">news add</button>
        </form>
        <a href="view_news.php" class="btn btn-secondary w-100 mt-3">view all news</a>
    </div>
</div>

</body>
</html>

