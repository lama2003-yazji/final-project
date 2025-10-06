<?php
session_start();
include('config.php'); 
if (!isset($_SESSION['authUser'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "The classification is not specified for editing";
    exit();
}

$id = $_GET['id'];

$result = $connection->query("SELECT * FROM categories WHERE id = $id");
if ($result->num_rows == 0) {
    echo "Classification not found!";
    exit();
}

$category = $result->fetch_assoc();


if (isset($_POST['update'])) {
    $name = $connection->real_escape_string($_POST['name']);

    if (!empty($name)) {
        $sql = "UPDATE categories SET name='$name' WHERE id=$id";
        if ($connection->query($sql)) {
            header("Location: view_category.php"); 
            exit();
        } else {
            $error = "An error occurred during the update: " . $connection->error;
        }
    } else {
        $error = "Please enter the category name";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit classification</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<style>
body { background: #f0f2f5; font-family: 'Cairo', sans-serif; }
.container { margin-top: 50px; max-width: 500px; }
.card { padding: 20px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
</style>
</head>
<body>

<div class="container">
    <div class="card">
        <h4 class="mb-4">✏ Edit category</h4>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label>category name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($category['name']) ?>" required>
            </div>
            <button type="submit" name="update" class="btn btn-primary w-100">update</button>
        </form>

        <a href="view_category.php" class="btn btn-secondary w-100 mt-2">Back to list</a>
    </div>
</div>

</body>
</html>
 