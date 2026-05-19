<?php
session_start();
require_once 'config.php';

// Kiểm tra nếu đã đăng nhập thì chuyển hướng về trang admin
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: admin_about.php");
    exit;
}

// Xử lý đăng nhập
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_username = $_POST['username'];
    $input_password = $_POST['password'];

    // Thông tin đăng nhập mặc định
    $admin_username = "a";
    $admin_password = "b";

    if ($input_username === $admin_username && $input_password === $admin_password) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $input_username;
        header("Location: admin_about.php");
        exit;
    } else {
        $error = "Thông tin đăng nhập không chính xác!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            min-height: 100vh;
        }
        .navbar {
            background: #2196F3;
            padding: 1rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .navbar ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 2rem;
        }
        .navbar a {
            text-decoration: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .navbar a:hover {
            background: rgba(255,255,255,0.2);
        }
        .navbar i {
            margin-right: 0.5rem;
        }
        .login-container {
            max-width: 400px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-header h1 {
            color: #2196F3;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        .login-form {
            display: grid;
            gap: 1.5rem;
        }
        .form-group {
            display: grid;
            gap: 0.5rem;
        }
        .form-group label {
            font-weight: 500;
            color: #333;
        }
        .form-group input {
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        .form-group input:focus {
            border-color: #2196F3;
            outline: none;
            box-shadow: 0 0 0 2px rgba(33, 150, 243, 0.2);
        }
        .login-button {
            background: #2196F3;
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .login-button:hover {
            background: #1976D2;
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
            text-align: center;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <ul>
            <li><a href="index.php"><i class="fas fa-home"></i>Trang chủ</a></li>
            <li><a href="admin_about.php"><i class="fas fa-info-circle"></i>Quản lý nội dung</a></li>
            <li><a href="admin_activities.php"><i class="fas fa-hiking"></i>Quản lý hoạt động</a></li>
            <li><a href="admin_hotels.php"><i class="fas fa-hotel"></i>Quản lý khách sạn</a></li>
            <li><a href="admin_tours.php"><i class="fas fa-map-marked-alt"></i>Quản lý tour</a></li>
        </ul>
    </nav>

    <div class="login-container">
        <div class="login-header">
            <h1>Đăng Nhập</h1>
            <p>Trang quản trị Du Lịch Vũng Tàu</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="login-form">
            <div class="form-group">
                <label for="username">Tên đăng nhập</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="login-button">
                <i class="fas fa-sign-in-alt"></i> Đăng nhập
            </button>
        </form>
    </div>
</body>
</html>
