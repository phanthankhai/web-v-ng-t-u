<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ - Du Lịch Vũng Tàu</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .contact-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            text-align: center;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .contact-container h1 {
            color: #2196F3;
            margin-bottom: 20px;
            font-size: 2.5em;
        }

        .contact-info {
            margin: 30px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .contact-info p {
            margin: 15px 0;
            font-size: 1.1em;
            color: #333;
        }

        .contact-info i {
            margin-right: 10px;
            color: #2196F3;
        }

        .social-links {
            margin-top: 30px;
        }

        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #2196F3;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .social-links a:hover {
            color: #1976D2;
        }

        @media (max-width: 768px) {
            .contact-container {
                margin: 20px;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo">
                <h1>Du Lịch Vũng Tàu</h1>
            </div>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Trang chủ</a></li>
                <li><a href="about.php"><i class="fas fa-info-circle"></i> Giới thiệu</a></li>
                <li><a href="activities.php"><i class="fas fa-hiking"></i> Hoạt động</a></li>
                <li><a href="hotels.php"><i class="fas fa-hotel"></i> Khách sạn</a></li>
                <li><a href="tours.php"><i class="fas fa-map-marked-alt"></i> Tour du lịch</a></li>
                <li><a href="contact.php"><i class="fas fa-envelope"></i> Liên hệ</a></li>
                <li><a href="login.php"><i class="fas fa-user"></i> Đăng nhập</a></li>
            </ul>
        </nav>
    </header>

    <div class="contact-container">
        <h1>Liên Hệ Với Chúng Tôi</h1>
        
        <div class="contact-info">
            <p>Để đặt tour hoặc khách sạn, xin vui lòng liên hệ qua thông tin dưới đây:</p>
            <p><i class="fas fa-envelope"></i> Email: info@dulichvungtau.com</p>
            <p><i class="fas fa-phone"></i> Điện thoại: 0123456789</p>
            <p><i class="fas fa-map-marker-alt"></i> Địa chỉ: Vũng Tàu, Bà Rịa - Vũng Tàu</p>
        </div>

        <div class="social-links">
            <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Du Lịch Vũng Tàu.</p>
    </footer>

    <script src="scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>
