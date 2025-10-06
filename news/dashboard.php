<?php
session_start();

if (!isset($_SESSION["authUser"])) {
    header("Location: login.php");
    exit();
}

$name = $_SESSION["authUser"]["name"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>

  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
      background: linear-gradient(135deg, #5c97d6ff, #7c57b6ff);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Poppins', sans-serif;
    }

    .dashboard-container {
      background: #fff;
      border-radius: 15px;
      padding: 40px;
      width: 90%;
      max-width: 850px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      text-align: center;
}

    h1 {
      color: #333;
      font-weight: 700;
      margin-bottom: 25px;
    }

    .card {
      border: none;
      border-radius: 12px;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .card a {
      text-decoration: none;
      color: #fff;
      display: block;
      padding: 20px;
      border-radius: 12px;
      font-size: 18px;
      font-weight: 500;
    }
    .logout-btn {
      background: #0b2a92ff;
      color: #fff;
      border: none;
      padding: 12px 30px;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 500;
      transition: background 0.3s;
    }

    .logout-btn:hover {
      background: #c82333;
    }

    footer {
      margin-top: 20px;
      color: #777;
      font-size: 14px;
    }
  </style>
</head>
<body>

  <div class="dashboard-container">
    <h1>👋 Welcome to your page, <?= htmlspecialchars($name) ?>!</h1>
    <p class="text-muted mb-4">Manage your categories and news easily using the control panel below.</p>

    <div class="row g-3">
      <div class="col-md-6 col-lg-4">
        <div class="card bg-primary">
          <a href="add_category.php">➕ Add Category</a>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card bg-success">
          <a href="view_categories.php">📂 View Categories</a>
        </div>
      </div>

       <div class="col-md-6 col-lg-4">
        <div class="card bg-info">
          <a href="add_news.php">📰 Add News</a>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card bg-warning">
          <a href="view_news.php">📜 View All News</a>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card bg-danger">
          <a href="deleted_news.php">🗑 Deleted News</a>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <form action="logout.php" method="post">
          <button class="logout-btn w-100 mt-2">🚪 Logout</button>
        </form>
      </div>
    </div>
    <footer>
      <p> Designed by Lama... 💙</p>
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>