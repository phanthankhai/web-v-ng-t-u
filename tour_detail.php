<?php
require_once 'config.php';

// Lấy ID tour từ URL
$tour_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Truy vấn thông tin chi tiết tour
$sql = "SELECT * FROM tours WHERE idtour = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $tour_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$tour = mysqli_fetch_assoc($result);

// Nếu không tìm thấy tour, chuyển hướng về trang danh sách
if (!$tour) {
    header('Location: tours.php');
    exit;
}

// Đóng statement
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($tour['name']); ?> - Du Lịch Vũng Tàu</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .tour-detail-section {
            padding: 4rem 5%;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .tour-detail-content {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .tour-detail-image {
            width: 100%;
            height: 400px;
            position: relative;
            overflow: hidden;
        }
        .tour-detail-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .tour-detail-image:hover img {
            transform: scale(1.05);
        }
        .tour-detail-info {
            padding: 2rem;
        }
        .tour-detail-info h1 {
            color: #333;
            margin-bottom: 1rem;
            font-size: 2rem;
        }
        .tour-description {
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        .tour-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
        }
        .meta-item {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .meta-item i {
            color: #2196F3;
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }
        .meta-item span {
            color: #666;
        }
        .tour-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        .action-button {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            color: white;
        }
        .book-now {
            background-color: #4CAF50;
        }
        .book-now:hover {
            background-color: #45a049;
        }
        .contact-guide {
            background-color: #2196F3;
        }
        .contact-guide:hover {
            background-color: #1976D2;
        }
        @media (max-width: 768px) {
            .tour-detail-image {
                height: 300px;
            }
            .tour-actions {
                flex-direction: column;
            }
            .tour-meta {
                grid-template-columns: 1fr;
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

    <div class="tour-detail-section">
        <div class="container">
            <div class="tour-detail-content">
                <div class="tour-detail-image">
                    <?php if (!empty($tour['image'])): ?>
                        <img src="<?php echo htmlspecialchars($tour['image']); ?>" 
                             alt="<?php echo htmlspecialchars($tour['name']); ?>"
                             onerror="this.src='img/6738b203a0338-gioi-thieu-tinh-ba-ria-vung-tau-13.jpg'">
                    <?php else: ?>
                        <img src="img/6738b203a0338-gioi-thieu-tinh-ba-ria-vung-tau-13.jpg" 
                             alt="<?php echo htmlspecialchars($tour['name']); ?>">
                    <?php endif; ?>
                </div>
                <div class="tour-detail-info">
                    <h1><?php echo htmlspecialchars($tour['name']); ?></h1>
                    <div class="tour-description">
                        <p><?php echo nl2br(htmlspecialchars($tour['description'])); ?></p>
                    </div>
                    <div class="tour-meta">
                        <div class="meta-item">
                            <i class="fas fa-clock"></i>
                            <span>Thời gian: <?php echo htmlspecialchars($tour['duration']); ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-money-bill-wave"></i>
                            <span>Giá: <?php echo htmlspecialchars($tour['price']); ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Điểm đi: <?php echo htmlspecialchars($tour['start_location']); ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Điểm đến: <?php echo htmlspecialchars($tour['end_location']); ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-user-tie"></i>
                            <span>Hướng dẫn viên: <?php echo htmlspecialchars($tour['guide']); ?></span>
                        </div>
                    </div>
                    <div class="tour-actions">
                        <a href="book_tour.php?id=<?php echo htmlspecialchars($tour['idtour']); ?>" class="action-button book-now">
                            <i class="fas fa-calendar-check"></i> Đặt tour ngay
                        </a>
                        <a href="tel:0123456789" class="action-button contact-guide">
                            <i class="fas fa-phone"></i> Liên hệ hướng dẫn viên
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
