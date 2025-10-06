<?php
session_start();
include('config.php');

if (!isset($_SESSION['authUser'])) {
    header("Location: login.php");
    exit();
}

$query = $connection->query("SELECT news.*, categories.name AS category_name FROM news LEFT JOIN categories ON news.category_id = categories.id ORDER BY news.id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>عرض الأخبار - نظام الأخبار</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<style>
body { background: #f0f2f5; font-family: 'Cairo', sans-serif; }
.container { margin-top: 50px; }
.card { padding: 20px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
img.news-img { width: 80px; height: 50px; object-fit: cover; border-radius: 5px; }
</style>
</head>
<body>

<div class="container">
    <div class="card">
        <h4 class="mb-4">📜 All news</h4>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Address</th>
                    <th>Categories</th>
                    <th>Phptos</th>
                    <th>Procedures</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($query->num_rows > 0): ?>
                <?php while($news = $query->fetch_assoc()): ?>
                    <tr>
                        <td><?= $news['id'] ?></td>
                        <td><?= htmlspecialchars($news['title'] ?? '')?></td>
                        <td><?= htmlspecialchars($news['category_name'] ?? '')?></td>
                        <td>
                            <?php if ($news['image']): ?>
                                <img src="image/<?= $news['image'] ?>" class="news-img">
                            <?php else: ?>
                                No image
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="edit_news.php?id=<?= $news['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete_news.php?id=<?= $news['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">No news yet</td></tr>
            <?php endif; ?>
            </tbody>
        </table>

        <a href="add_news.php" class="btn btn-primary w-100 mt-3">➕ Add new news </a>
    </div>
</div>

</body>
</html>