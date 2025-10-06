<?php
session_start();
include('config.php');

if (!isset($_SESSION['authUser'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';
$id = $_GET['id'] ?? 0;

$categories = $connection->query("SELECT * FROM categories ORDER BY name ASC");
$stmt = $connection->prepare("SELECT * FROM news WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$news = $result->fetch_assoc();

if (!$news) {
    die("The news is not available");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = $_POST['category_id'];
    $image = $_FILES['image'];

    $imgName = $news['image'];

    if ($image['name']) {
        $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
        $imgName = time().'_'.rand(1000,9999).'.'.$ext;
        move_uploaded_file($image['tmp_name'], 'image/'.$imgName);
    }

    $stmt = $connection->prepare("UPDATE news SET title=?, content=?, category_id=?, image=? WHERE id=?");
    $stmt->bind_param("ssisi", $title, $content, $category_id, $imgName, $id);

    if ($stmt->execute()) {
       $success = "done ✅";
        $news['title'] = $title;
        $news['content'] = $content;
        $news['category_id'] = $category_id;
        $news['image'] = $imgName;
    } else {
        $error = "An error occurred while editing ❌";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تعديل الخبر - نظام الأخبار</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<style>
body { background: #f0f2f5; font-family: 'Cairo', sans-serif; }
.container { max-width: 700px; margin-top: 50px; }
.card { padding: 30px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
img.news-img { width: 100px; height: 60px; object-fit: cover; border-radius: 5px; margin-bottom: 10px; }
</style>
</head>
<body>

<div class="container">
    <div class="card">
        <h4 class="mb-4">✏ news edit</h4>

        <?php if ($error): ?><div class="alert alert-danger py-2"><?= $error ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success py-2"><?= $success ?></div><?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">news address</label>
                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($news['title']) ?>" required>
</div>

            <div class="mb-3">
                <label class="form-label">category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select category</option>
                    <?php while($cat = $categories->fetch_assoc()): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($news['category_id'] == $cat['id']) ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">News content</label>
                <textarea name="content" class="form-control" rows="6" required><?= htmlspecialchars($news['content']) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Current news image</label><br>
                <?php if ($news['image']): ?>
                    <img src="image/<?= $news['image'] ?>" class="news-img">
                <?php else: ?>
                    No image
                <?php endif; ?>
                <input type="file" name="image" class="form-control mt-2">
            </div>
                <button type="submit" class="btn btn-primary w-100">Edit news</button>
        </form>
        <a href="view_news.php" class="btn btn-secondary w-100 mt-3">Back to all news</a>
    </div>
</div>

</body>
</html>
                           