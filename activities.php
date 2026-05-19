<?php
require_once 'config.php';

// Hàm chuyển đổi category sang tiếng Việt
function translateCategory($category) {
    $translations = [
        'tourism' => 'Du lịch',
        'food' => 'Ẩm thực',
        'festival' => 'Lễ hội'
    ];
    return isset($translations[$category]) ? $translations[$category] : $category;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hoạt động - Du Lịch Vũng Tàu</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .activities-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            text-align: center;
        }
        .activities-header {
            margin-bottom: 40px;
            text-align: center;
        }
        .activities-header h1 {
            color: #2196F3;
            font-size: 2.5em;
            margin-bottom: 20px;
        }
        .activities-header p {
            color: #666;
            font-size: 1.1em;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.6;
        }
        .activities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .activity-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .activity-card:hover {
            transform: translateY(-5px);
        }
        .activity-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .activity-content {
            padding: 20px;
        }
        .activity-title {
            font-size: 1.25em;
            color: #333;
            margin-bottom: 10px;
        }
        .activity-description {
            color: #666;
            font-size: 0.9em;
            line-height: 1.6;
        }
        .activity-category {
            display: inline-block;
            padding: 5px 10px;
            background-color: #2196F3;
            color: white;
            border-radius: 15px;
            font-size: 0.8em;
            margin-top: 10px;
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
                <li><a href="activities.php" class="active"><i class="fas fa-hiking"></i> Hoạt động</a></li>
                <li><a href="hotels.php"><i class="fas fa-hotel"></i> Khách sạn</a></li>
                <li><a href="tours.php"><i class="fas fa-map-marked-alt"></i> Tour du lịch</a></li>
                <li><a href="contact.php"><i class="fas fa-envelope"></i> Liên hệ</a></li>
                <li><a href="login.php"><i class="fas fa-user"></i> Đăng nhập</a></li>
            </ul>
        </nav>
    </header>

    <div class="activities-container">
        <div class="activities-header">
            <h1>Hoạt Động Tại Vũng Tàu</h1>
            <p>Khám phá những hoạt động thú vị và trải nghiệm độc đáo tại Vũng Tàu</p>
        </div>

        <div class="activities-grid">
            <?php
            $sql = "SELECT * FROM activities";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="activity-card">';
                    echo '<img src="' . htmlspecialchars($row["image_url"]) . '" alt="' . htmlspecialchars($row["title"]) . '" class="activity-image">';
                    echo '<div class="activity-content">';
                    echo '<h3 class="activity-title">' . htmlspecialchars($row["title"]) . '</h3>';
                    echo '<p class="activity-description">' . htmlspecialchars($row["description"]) . '</p>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo "<p>Không có hoạt động nào.</p>";
            }
            $conn->close();
            ?>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Liên hệ</h3>
                <p><i class="fas fa-phone"></i> 0123 456 789</p>
                <p><i class="fas fa-envelope"></i> info@dulichvungtau.com</p>
                <p><i class="fas fa-map-marker-alt"></i> Vũng Tàu, Việt Nam</p>
            </div>
            <div class="footer-section">
                <h3>Theo dõi chúng tôi</h3>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Đường dẫn nhanh</h3>
                <ul>
                    <li><a href="about.php">Giới thiệu</a></li>
                    <li><a href="activities.php">Hoạt động</a></li>
                    <li><a href="hotels.php">Khách sạn</a></li>
                    <li><a href="contact.php">Liên hệ</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Du Lịch Vũng Tàu. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
