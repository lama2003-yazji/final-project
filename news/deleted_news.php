<?php
session_start();
include('config.php');

if (!isset($_SESSION['authUser'])) {
    header("Location: login.php");
    exit();
}

$query = $connection->query("SELECT news.*, categories.name AS category_name FROM news LEFT JOIN categories ON news.category_id = categories.id WHERE deleted=1 ORDER BY news.id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>الأخبار المحذوفة - نظام الأخبار</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<style>
body { background: #f0f2f5; font-family: 'Cairo', sans-serif; }
.container { margin-top: 50px; }
.card { padding: 20px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
</style>
</head>
<body>

<div class="container">
    <div class="card">
        <h4 class="mb-4">🗑 Delete news</h4>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>address</th>
                    <th>category</th>
                    <th>procedures</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($query->num_rows > 0): ?>
                <?php while($news = $query->fetch_assoc()): ?>
                    <tr>
                        <td><?= $news['id'] ?></td>
                        <td><?= htmlspecialchars($news['title']) ?></td>
                        <td><?= htmlspecialchars($news['category_name']) ?></td>
                        <td>
                            <a href="restore_news.php?id=<?= $news['id'] ?>" class="btn btn-sm btn-success">restoration</a>
                            <a href="permanent_delete_news.php?id=<?= $news['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل تريد الحذف نهائيًا؟')">permanent deletion </a>
                           </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4" class="text-center"> There is no deleted news</td></tr>
            <?php endif; ?>
            </tbody>
        </table>

        <a href="view_news.php" class="btn btn-secondary w-100 mt-3"> Back to all news</a>
    </div>
</div>

</body>
</html>