<?php
require_once 'config.php';

$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

// Truy vấn danh sách khách sạn
$sql = "SELECT * FROM hotels";
if (!empty($searchTerm)) {
    $searchTerm = mysqli_real_escape_string($conn, $searchTerm);
    $sql .= " WHERE name LIKE '%$searchTerm%' OR description LIKE '%$searchTerm%'";
}

$result = mysqli_query($conn, $sql);
$hotels = array();

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $hotels[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khách sạn - Du Lịch Vũng Tàu</title>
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

    <div class="search-section">
        <form method="GET" action="hotels.php" class="search-form">
            <input type="text" name="search" placeholder="Tìm kiếm khách sạn..." value="<?php echo htmlspecialchars($searchTerm); ?>">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <section class="hotels-section">
        <h1>Khách sạn tại Vũng Tàu</h1>
        
        <div class="hotel-grid">
            <?php if (!empty($hotels)): ?>
                <?php foreach($hotels as $hotel): ?>
                    <div class="hotel-card">
                        <?php if (!empty($hotel['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($hotel['image_url']); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>">
                        <?php endif; ?>
                        <div class="hotel-info">
                            <h3><?php echo htmlspecialchars($hotel['name']); ?></h3>
                            <p class="hotel-description"><?php echo htmlspecialchars($hotel['description']); ?></p>
                            <div class="hotel-details">
                                <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($hotel['address']); ?></p>
                                <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($hotel['phone']); ?></p>
                                <p><i class="fas fa-tag"></i> <?php echo htmlspecialchars($hotel['price']); ?></p>
                            </div>
                            <a href="hotel_detail.php?id=<?php echo htmlspecialchars($hotel['idHOTELS']); ?>" class="book-button">Xem chi tiết</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-results">Không tìm thấy khách sạn nào.</p>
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
