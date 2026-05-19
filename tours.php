<?php
require_once 'config.php';

$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

// Truy vấn danh sách tours
$sql = "SELECT * FROM tours";
if (!empty($searchTerm)) {
    $searchTerm = mysqli_real_escape_string($conn, $searchTerm);
    $sql .= " WHERE name LIKE '%$searchTerm%' OR description LIKE '%$searchTerm%'";
}

$result = mysqli_query($conn, $sql);
$tours = array();

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $tours[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour du lịch - Du Lịch Vũng Tàu</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .tour-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        .tour-info {
            padding: 1.5rem;
        }
        .tour-details {
            display: flex;
            justify-content: space-between;
            margin: 1rem 0;
        }
        .tour-details span {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .tour-guide {
            margin: 1rem 0;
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

    <div class="search-section">
        <form method="GET" action="tours.php" class="search-form">
            <input type="text" name="search" placeholder="Tìm kiếm tour..." value="<?php echo htmlspecialchars($searchTerm); ?>">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <section class="tours-section">
        <h1>Tour Du Lịch Vũng Tàu</h1>
        
        <div class="tour-grid">
            <?php if (!empty($tours)): ?>
                <?php foreach($tours as $tour): ?>
                    <div class="tour-card">
                        <?php if (!empty($tour['image'])): ?>
                            <img src="<?php echo htmlspecialchars($tour['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($tour['name']); ?>"
                                 onerror="this.src='img/6738b203a0338-gioi-thieu-tinh-ba-ria-vung-tau-13.jpg'">
                        <?php else: ?>
                            <img src="img/6738b203a0338-gioi-thieu-tinh-ba-ria-vung-tau-13.jpg" 
                                 alt="<?php echo htmlspecialchars($tour['name']); ?>">
                        <?php endif; ?>
                        <div class="tour-info">
                            <h3><?php echo htmlspecialchars($tour['name']); ?></h3>
                            <p><?php echo htmlspecialchars($tour['description']); ?></p>
                            <div class="tour-details">
                                <span><i class="fas fa-clock"></i> <?php echo htmlspecialchars($tour['duration']); ?></span>
                                <span><i class="fas fa-money-bill-wave"></i> <?php echo htmlspecialchars($tour['price']); ?></span>
                            </div>
                            <div class="tour-guide">
                                <i class="fas fa-user-tie"></i> Hướng dẫn viên: <?php echo htmlspecialchars($tour['guide']); ?>
                            </div>
                            <div class="tour-location">
                                <p><i class="fas fa-map-marker-alt"></i> Điểm đi: <?php echo htmlspecialchars($tour['start_location']); ?></p>
                                <p><i class="fas fa-map-marker-alt"></i> Điểm đến: <?php echo htmlspecialchars($tour['end_location']); ?></p>
                            </div>
                            <a href="tour_detail.php?id=<?php echo htmlspecialchars($tour['idtour']); ?>" class="book-button">Xem chi tiết</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-results">Không tìm thấy tour du lịch nào.</p>
            <?php endif; ?>
        </div>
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
