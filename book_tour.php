<?php
require_once 'config.php';

// Lấy ID tour từ URL
$tour_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Truy vấn thông tin tour
$sql = "SELECT * FROM tours WHERE idtour = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $tour_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$tour = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Nếu không tìm thấy tour, chuyển hướng về trang danh sách
if (!$tour) {
    header('Location: tours.php');
    exit;
}

// Xử lý form đặt tour
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $date = isset($_POST['date']) ? trim($_POST['date']) : '';
    $participants = isset($_POST['participants']) ? (int)$_POST['participants'] : 0;
    $notes = isset($_POST['notes']) ? trim($_POST['notes']) : '';

    // Validate input
    if (empty($name) || empty($email) || empty($phone) || empty($date) || $participants <= 0) {
        $error_message = 'Vui lòng điền đầy đủ thông tin bắt buộc.';
    } else {
        // TODO: Thêm vào database và gửi email xác nhận
        $success_message = 'Đặt tour thành công! Chúng tôi sẽ liên hệ với bạn sớm nhất.';
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Tour - <?php echo htmlspecialchars($tour['name']); ?></title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .booking-section {
            padding: 4rem 5%;
            background-color: #f5f5f5;
        }
        .booking-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .tour-summary {
            margin-bottom: 2rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .booking-form {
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
        .form-group input,
        .form-group textarea,
        .form-group select {
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #2196F3;
            outline: none;
        }
        .required::after {
            content: " *";
            color: red;
        }
        .submit-button {
            background-color: #4CAF50;
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }
        .submit-button:hover {
            background-color: #45a049;
        }
        .success-message {
            padding: 1rem;
            background-color: #d4edda;
            color: #155724;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        .error-message {
            padding: 1rem;
            background-color: #f8d7da;
            color: #721c24;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        @media (max-width: 768px) {
            .booking-container {
                padding: 1rem;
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

    <div class="booking-section">
        <div class="booking-container">
            <h1>Đặt Tour</h1>

            <div class="tour-summary">
                <h2><?php echo htmlspecialchars($tour['name']); ?></h2>
                <p><i class="fas fa-clock"></i> Thời gian: <?php echo htmlspecialchars($tour['duration']); ?></p>
                <p><i class="fas fa-money-bill-wave"></i> Giá: <?php echo htmlspecialchars($tour['price']); ?></p>
            </div>

            <?php if ($success_message): ?>
                <div class="success-message">
                    <?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="booking-form">
                <div class="form-group">
                    <label class="required" for="name">Họ và tên</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label class="required" for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label class="required" for="phone">Số điện thoại</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>

                <div class="form-group">
                    <label class="required" for="date">Ngày khởi hành</label>
                    <input type="date" id="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="form-group">
                    <label class="required" for="participants">Số người tham gia</label>
                    <input type="number" id="participants" name="participants" required min="1" value="1">
                </div>

                <div class="form-group">
                    <label for="notes">Ghi chú</label>
                    <textarea id="notes" name="notes" rows="4"></textarea>
                </div>

                <button type="submit" class="submit-button">
                    <i class="fas fa-calendar-check"></i> Xác nhận đặt tour
                </button>
            </form>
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
