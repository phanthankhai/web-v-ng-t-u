<?php
require_once 'config.php';

// Lấy ID khách sạn từ URL
$hotel_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Truy vấn thông tin chi tiết khách sạn
$sql = "SELECT * FROM hotels WHERE idHOTELS = " . $hotel_id;
$result = mysqli_query($conn, $sql);
$hotel = mysqli_fetch_assoc($result);

// Nếu không tìm thấy khách sạn, chuyển hướng về trang danh sách
if (!$hotel) {
    header('Location: hotels.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($hotel['name']); ?> - Du Lịch Vũng Tàu</title>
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

    <div class="hotel-detail-section">
        <div class="container">
            <div class="hotel-detail-content">
                <div class="hotel-detail-image">
                    <img src="<?php echo htmlspecialchars($hotel['image_url']); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>">
                </div>
                <div class="hotel-detail-info">
                    <h1><?php echo htmlspecialchars($hotel['name']); ?></h1>
                    <div class="hotel-description">
                        <p><?php echo nl2br(htmlspecialchars($hotel['description'])); ?></p>
                    </div>
                    <div class="hotel-details">
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Địa chỉ:</span>
                            <p><?php echo htmlspecialchars($hotel['address']); ?></p>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-phone"></i>
                            <span>Số điện thoại:</span>
                            <p><?php echo htmlspecialchars($hotel['phone']); ?></p>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-tag"></i>
                            <span>Giá phòng:</span>
                            <p><?php echo htmlspecialchars($hotel['price']); ?></p>
                        </div>
                    </div>
                    <div class="hotel-actions">
                        <a href="tel:<?php echo htmlspecialchars($hotel['phone']); ?>" class="action-button call-button">
                            <i class="fas fa-phone"></i> Gọi ngay
                        </a>
                        <a href="https://maps.google.com/?q=<?php echo urlencode($hotel['address']); ?>" class="action-button map-button" target="_blank">
                            <i class="fas fa-map-marked-alt"></i> Xem bản đồ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
