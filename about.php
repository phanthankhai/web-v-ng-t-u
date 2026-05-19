<?php
require_once 'config.php';

// Lấy nội dung từ database
$about_content = array();

$sql = "SELECT * FROM about_content ORDER BY id";
$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $about_content[$row['section_name']] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới thiệu - Du Lịch Vũng Tàu</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .about-section, .highlights-section, .culture-section {
            padding: 4rem 5%;
            background: #fff;
            margin-bottom: 2rem;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .about-content, .highlights-content, .culture-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            align-items: center;
        }
        .about-image img, .highlights-image img, .culture-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        @media (max-width: 768px) {
            .about-content, .highlights-content, .culture-content {
                grid-template-columns: 1fr;
            }
            .about-image img, .highlights-image img, .culture-image img {
                height: 300px;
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

    <main class="about-page">
        <!-- Phần Giới thiệu -->
        <section class="about-section">
            <div class="container">
                <h1><?php echo isset($about_content['about']['title']) ? htmlspecialchars($about_content['about']['title']) : 'Giới thiệu về Vũng Tàu'; ?></h1>
                <div class="about-content">
                    <div class="about-text">
                        <p><?php echo isset($about_content['about']['content']) ? nl2br(htmlspecialchars($about_content['about']['content'])) : 'Đang cập nhật nội dung...'; ?></p>
                    </div>
                    <div class="about-image">
                        <?php if (isset($about_content['about']['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($about_content['about']['image_url']); ?>" alt="Vũng Tàu" 
                                 onerror="this.src='img/6738b203a0338-gioi-thieu-tinh-ba-ria-vung-tau-13.jpg'">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- Phần Điểm nổi bật -->
        <section class="highlights-section">
            <div class="container">
                <h2><?php echo isset($about_content['highlights']['title']) ? htmlspecialchars($about_content['highlights']['title']) : 'Điểm nổi bật'; ?></h2>
                <div class="highlights-content">
                    <div class="highlights-text">
                        <p><?php echo isset($about_content['highlights']['content']) ? nl2br(htmlspecialchars($about_content['highlights']['content'])) : 'Đang cập nhật nội dung...'; ?></p>
                    </div>
                    <div class="highlights-image">
                        <?php if (isset($about_content['highlights']['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($about_content['highlights']['image_url']); ?>" alt="Điểm nổi bật Vũng Tàu" 
                                 onerror="this.src='img/6738b203a0338-gioi-thieu-tinh-ba-ria-vung-tau-13.jpg'">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- Phần Văn hóa và Lịch sử -->
        <section class="culture-section">
            <div class="container">
                <h2><?php echo isset($about_content['culture-history']['title']) ? htmlspecialchars($about_content['culture-history']['title']) : 'Văn hóa và Lịch sử'; ?></h2>
                <div class="culture-content">
                    <div class="culture-text">
                        <p><?php echo isset($about_content['culture-history']['content']) ? nl2br(htmlspecialchars($about_content['culture-history']['content'])) : 'Đang cập nhật nội dung...'; ?></p>
                    </div>
                    <div class="culture-image">
                        <?php if (isset($about_content['culture-history']['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($about_content['culture-history']['image_url']); ?>" alt="Văn hóa Vũng Tàu">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    </main>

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
