<?php
session_start();

// Kiểm tra nếu chưa đăng nhập, chuyển hướng về trang login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Kết nối cơ sở dữ liệu
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vungtau";
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Xử lý thêm hoặc cập nhật nội dung
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $section_name = $_POST['section_name'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $id = $_POST['id'] ?? null; // Nếu có id thì là chỉnh sửa, không có id thì là thêm mới

    // Kiểm tra nếu có ảnh mới
    if (isset($_FILES['image_url']) && $_FILES['image_url']['error'] === UPLOAD_ERR_OK) {
        $imageTmpPath = $_FILES['image_url']['tmp_name'];
        $imageName = $_FILES['image_url']['name'];
        $imageType = $_FILES['image_url']['type'];

        $uploadDir = 'img/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Tạo tên file duy nhất cho ảnh (tránh trùng lặp)
        $newImageName = uniqid() . '-' . $imageName;
        $imagePath = $uploadDir . $newImageName;

        // Kiểm tra nếu ảnh hợp lệ
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($imageType, $allowedTypes)) {
            if (move_uploaded_file($imageTmpPath, $imagePath)) {
                // Lưu đường dẫn ảnh vào cơ sở dữ liệu
                $image_url = $imagePath;
            } else {
                echo "Có lỗi khi tải ảnh lên.";
                $image_url = null; // Nếu lỗi tải ảnh, không thay ảnh
            }
        } else {
            echo "Ảnh không hợp lệ. Vui lòng tải lên ảnh JPEG, PNG, hoặc GIF.";
            $image_url = null;
        }
    } else {
        // Nếu không có ảnh mới, giữ lại ảnh cũ
        if (isset($_POST['image_url'])) {
            $image_url = $_POST['image_url']; // Giữ lại ảnh cũ
        } else {
            $image_url = null;
        }
    }

    // Nếu là chỉnh sửa
    if ($id) {
        // Cập nhật nội dung
        $sql = "UPDATE about_content SET section_name = ?, title = ?, content = ?, image_url = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $section_name, $title, $content, $image_url, $id);
        $stmt->execute();
    } else {
        // Nếu là thêm mới
        $sql = "INSERT INTO about_content (section_name, title, content, image_url) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $section_name, $title, $content, $image_url);
        $stmt->execute();
    }
}

// Xử lý xóa nội dung
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM about_content WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
}

// Lấy nội dung về
$sql = "SELECT * FROM about_content ORDER BY FIELD(section_name, 'about', 'highlights', 'culture-history', 'traffic')";
$result = $conn->query($sql);

// Kiểm tra nếu có ID chỉnh sửa
$edit_row = null;
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $sql = "SELECT * FROM about_content WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result_edit = $stmt->get_result();
    $edit_row = $result_edit->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Trị Nội Dung</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<header>
    <nav class="navbar">
        <ul>
            <li><a href="index.php">Trang chủ</a></li>
            <li><a href="admin_about.php">Quản lý nội dung</a></li>
            <li><a href="admin_activities.php">Quản lý hoạt động</a></li>
            <li><a href="admin_hotels.php">Quản lý khách sạn</a></li>
            <li><a href="admin_tours.php">Quản lý tour</a></li>
            <li><a href="logout.php?logout=true">Đăng xuất</a></li>
        </ul>
    </nav>
</header>

<main>
    <div class="admin-container">
        <h2>Quản Lý Nội Dung Giới Thiệu</h2>

        <!-- Form thêm nội dung -->
        <h3><?php echo $edit_row ? 'Chỉnh sửa nội dung' : 'Thêm nội dung mới'; ?></h3>
        <form method="post" action="admin_about.php" enctype="multipart/form-data">
            <?php if ($edit_row): ?>
                <input type="hidden" name="id" value="<?= $edit_row['id']; ?>">
                <input type="hidden" name="image_url" value="<?= $edit_row['image_url']; ?>">
            <?php endif; ?>
            <div class="form-group">
                <label for="section_name">Tên phần</label>
                <input type="text" id="section_name" name="section_name" value="<?= $edit_row ? htmlspecialchars($edit_row['section_name']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="title">Tiêu đề</label>
                <input type="text" id="title" name="title" value="<?= $edit_row ? htmlspecialchars($edit_row['title']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="content">Nội dung</label>
                <textarea id="content" name="content" required><?= $edit_row ? htmlspecialchars($edit_row['content']) : ''; ?></textarea>
            </div>
            <div class="form-group">
                <label for="image_url">Chọn Hình ảnh</label>
                <input type="file" id="image_url" name="image_url" accept="image/*">
                <?php if ($edit_row && $edit_row['image_url']): ?>
                    <p>Hình ảnh hiện tại: <img src="<?= htmlspecialchars($edit_row['image_url']); ?>" width="100"></p>
                <?php endif; ?>
            </div>
            <button type="submit">
                <?= $edit_row ? 'Cập nhật' : 'Thêm'; ?>
            </button>
        </form>

        <h3>Danh Sách Nội Dung</h3>
        <table>
            <tr>
                <th>Phần</th>
                <th>Tiêu đề</th>
                <th>Nội dung</th>
                <th>Hình ảnh</th>
                <th>Hành động</th>
            </tr>

            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['section_name']}</td>
                        <td>{$row['title']}</td>
                        <td>{$row['content']}</td>
                        <td><img src='{$row['image_url']}' width='100'></td>
                        <td class='action-btns'>
                            <a href='admin_about.php?edit_id={$row['id']}'>Sửa</a> | 
                            <a href='admin_about.php?delete_id={$row['id']}' class='delete' onclick='return confirm(\"Bạn có chắc chắn muốn xóa?\");'>Xóa</a>
                        </td>
                    </tr>";
                }
            }
            ?>
        </table>
    </div>
</main>

</body>
</html>

<?php
// Đóng kết nối
$conn->close();
?>
