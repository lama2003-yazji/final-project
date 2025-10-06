<?php
session_start();
include 'config.php';

// إذا المستخدم مسجل دخول فعلاً، ينقله للوحة التحكم
if (isset($_SESSION['authUser'])) {
    header("Location: dashboard.php");
    exit();
}

// معالجة تسجيل الدخول
$error = "";
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $query = $connection->prepare("SELECT * FROM users WHERE email = ?");
    $query->bind_param("s", $email);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
 if (password_verify($password, $user['password'])) {
            $_SESSION['authUser'] = $user;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "كلمة المرور غير صحيحة!";
        }
    } else {
        $error = "البريد الإلكتروني غير مسجل!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - نظام الأخبار</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #007bff, #6610f2);
             height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: "Tajawal", sans-serif;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .login-box h2 {
            color: #333;
            font-weight: bold;
        }
        .login-box .form-control {
            border-radius: 10px;
            padding: 12px;
        }
        .login-box button {
            border-radius: 10px;
            font-size: 18px;
             padding: 10px;
        }
        .alert {
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>📰 نظام الأخبار</h2>
    <p class="mb-4 text-muted">تسجيل الدخول إلى حسابك</p>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3 text-start">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" placeholder="example@email.com" required>
        </div>

        <div class="mb-3 text-start">
            <label class="form-label">كلمة المرور</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <button type="submit" name="login" class="btn btn-primary w-100">تسجيل الدخول</button>
    </form>

    <hr>
    <p class="mt-3">ليس لديك حساب؟ <a href="register.php">إنشاء حساب جديد</a></p>
</div>

</body>
</html>