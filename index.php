<?php
require_once 'config.php';

// Lấy thông tin từ bảng about_content
try {
    $sql = "SELECT * FROM about_content WHERE section_name = 'about' LIMIT 1";
    $result = $conn->query($sql);
    $about = $result->fetch_assoc();
} catch(Exception $e) {
    echo "Lỗi: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chủ - Du Lịch Vũng Tàu</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

    <div class="hero-section" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('img/6738b203a0338-gioi-thieu-tinh-ba-ria-vung-tau-13.jpg');">
        <div class="hero-content">
            <h1>Khám Phá Vũng Tàu</h1>
            <p><?php echo isset($about['content']) ? htmlspecialchars($about['content']) : 'Trải nghiệm những khoảnh khắc tuyệt vời tại thành phố biển xinh đẹp'; ?></p>
            <a href="tours.php" class="cta-button">Khám phá ngay</a>
        </div>
    </div>

    <section class="features">
        <div class="feature-card">
            <i class="fas fa-umbrella-beach"></i>
            <h3>Bãi Biển Đẹp</h3>
            <p>Tận hưởng những bãi biển trong xanh và cát trắng mịn</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-utensils"></i>
            <h3>Ẩm Thực</h3>
            <p>Khám phá văn hóa ẩm thực đặc sắc của vùng biển</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-hotel"></i>
            <h3>Lưu Trú</h3>
            <p>Nhiều lựa chọn khách sạn từ bình dân đến cao cấp</p>
        </div>
    </section>

    <?php
    // Lấy danh sách khách sạn
    try {
        $sql = "SELECT * FROM hotels LIMIT 3";
        $result = $conn->query($sql);
        $hotels = [];
        while ($row = $result->fetch_assoc()) {
            $hotels[] = $row;
        }
    } catch(Exception $e) {
        echo "Lỗi: " . $e->getMessage();
        $hotels = [];
    }
    ?>

    <section class="popular-destinations">
        <h2>Khách Sạn Nổi Bật</h2>
        <div class="destination-grid">
            <?php foreach($hotels as $hotel): ?>
            <div class="destination-card">
                <img src="<?php echo htmlspecialchars($hotel['image_url']); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>">
                <h3><?php echo htmlspecialchars($hotel['name']); ?></h3>
                <p><?php echo htmlspecialchars($hotel['description']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="newsletter">
        <h2>Đăng Ký Nhận Thông Tin</h2>
        <p>Nhận thông tin về các ưu đãi và tour du lịch mới nhất</p>
        <form class="newsletter-form" method="post" action="subscribe.php">
            <input type="email" name="email" placeholder="Nhập email của bạn" required>
            <button type="submit">Đăng ký</button>
        </form>
    </section>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Du Lịch Vũng Tàu</h3>
                <p>Đồng hành cùng bạn trong mọi chuyến đi</p>
            </div>
            <div class="footer-section">
                <h3>Liên Hệ</h3>
                <p><i class="fas fa-phone"></i> 0123 456 789</p>
                <p><i class="fas fa-envelope"></i> info@dulichvungtau.com</p>
            </div>
            <div class="footer-section">
                <h3>Theo Dõi</h3>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Du Lịch Vũng Tàu. All rights reserved.</p>
        </div>
    </footer>

    <script src="scripts.js"></script>
</body>
</html>
