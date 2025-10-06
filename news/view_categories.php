<?php
session_start();
include('config.php');

if (!isset($_SESSION['authUser'])) {
    header("Location: login.php");
    exit();
}

$query = $connection->query("SELECT * FROM categories ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>📂 عرض التصنيفات - نظام الأخبار</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(135deg,#f0f2f5,#e0e4e8); font-family: 'Cairo', sans-serif; }
.container { margin-top: 50px; }
.card { padding: 25px; border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.1); transition: all 0.3s ease; }
.card:hover { transform: translateY(-5px); }
.table thead { background: #343a40; color: #fff; }
.table tbody tr:hover { background: #f8f9fa; transform: scale(1.02); transition: 0.3s; }
.btn i { margin-left: 5px; }
</style>
</head>
<body>

<div class="container">
    <div class="card">
        <h3 class="mb-4 text-center">📂 All categories</h3>

        <table class="table table-striped table-hover align-middle text-center">
        <thead>
                <tr>
                    <th>#</th>
                    <th>Categories name</th>
                    <th>Procedures</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($query->num_rows > 0): ?>
                <?php while($cat = $query->fetch_assoc()): ?>
                    <tr>
                        <td><?= $cat['id'] ?></td>
                        <td><?= htmlspecialchars($cat['name']) ?></td>
                        <td>
                            <a href="edit_category.php?id=<?= $cat['id'] ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="delete_category.php?id=<?= $cat['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                <i class="fas fa-trash-alt"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="3" class="text-center">There are no categories yet</td></tr>
            <?php endif; ?>
            </tbody>
        </table>

        <a href="add_category.php" class="btn btn-primary w-100 mt-3">
            <i class="fas fa-plus"></i> Add a new category
        </a>
    </div>
</div>

</body>
</html>
