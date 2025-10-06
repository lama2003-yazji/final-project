<?php
session_start();
include('config.php');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if ($password !== $confirm_password) {
        $error = "The passwords dont match ⚠";
    } else {
        $stmt = $connection->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
if ($result->num_rows > 0) {
         $error = "Email already in use ⚠";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insert = $connection->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $insert->bind_param("sss", $name, $email, $hashedPassword);
            if ($insert->execute()) {
                $success = "✅ ";
            } else {
                $error = "❌";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - نظام الأخبار</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #4c6ef5, #7950f2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: "Cairo", sans-serif;
        }
        .register-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 2.5rem;
            width: 100%;
            max-width: 460px;
        }
        .btn-primary {
            background-color: #4c6ef5;
            border: none;
 }
        .btn-primary:hover {
            background-color: #364fc7;
        }
        .logo {
            font-size: 2rem;
            font-weight: 700;
            color: #4c6ef5;
        }
    </style>
</head>
<body>

<div class="register-card text-center">
    <div class="logo mb-3">📰 News system</div>
    <h5 class="mb-4">Create a new account</h5>

<?php if ($error): ?>
        <div class="alert alert-danger py-2"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success py-2"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3 text-start">
            <label class="form-label">Full name</label>
            <input type="text" name="name" class="form-control" placeholder="اكتب اسمك" required>
        </div>
        <div class="mb-3 text-start">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="example@email.com" required>
        </div>
        <div class="mb-3 text-start">
            <label class="form-label">password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <div class="mb-3 text-start">
            <label class="form-label">Confirm password</label>
            <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
        </div>
             <button type="submit" class="btn btn-primary w-100 mt-2">Create an account </button>
        <div class="mt-3">
            <small>You have an account?<a href="login.php" class="text-decoration-none">Log in </a></small>
        </div>
    </form>
</div>

</body>
</html>