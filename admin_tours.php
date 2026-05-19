<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vungtau";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Thêm tour mới
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_tour'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $start_location = $_POST['start_location'];
    $end_location = $_POST['end_location'];
    $guide = $_POST['guide'];
    $image = ''; // Biến lưu đường dẫn ảnh

    // Xử lý ảnh tải lên
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageTmpPath = $_FILES['image']['tmp_name'];
        $imageName = $_FILES['image']['name'];
        $imageType = $_FILES['image']['type'];

        // Đảm bảo thư mục uploads/ tồn tại
        $uploadDir = 'img/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Tạo tên file duy nhất cho ảnh
        $newImageName = uniqid() . '-' . $imageName;
        $imagePath = $uploadDir . $newImageName;

        // Kiểm tra loại ảnh hợp lệ
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($imageType, $allowedTypes)) {
            if (move_uploaded_file($imageTmpPath, $imagePath)) {
                $image = $imagePath; // Lưu đường dẫn ảnh
            } else {
                echo "Có lỗi khi tải ảnh lên.";
            }
        } else {
            echo "Ảnh không hợp lệ. Vui lòng tải lên ảnh JPEG, PNG, hoặc GIF.";
        }
    } else {
        echo "Vui lòng chọn ảnh để tải lên.";
    }

    // Chèn thông tin vào cơ sở dữ liệu
    $sql = "INSERT INTO tours (name, description, price, duration, start_location, end_location, guide, image) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $name, $description, $price, $duration, $start_location, $end_location, $guide, $image);
    $stmt->execute();
    echo "Cập nhật tour thành công!";
}

// Cập nhật tour
// Cập nhật tour
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_tour'])) {
    $idtour = $_POST['idtour'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $start_location = $_POST['start_location'];
    $end_location = $_POST['end_location'];
    $guide = $_POST['guide'];

    // Lấy thông tin ảnh cũ nếu có
    $image = isset($_POST['image']) ? $_POST['image'] : ''; // Đường dẫn ảnh cũ, nếu có

    // Kiểm tra nếu có ảnh mới được tải lên
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageTmpPath = $_FILES['image']['tmp_name'];
        $imageName = $_FILES['image']['name'];
        $imageType = $_FILES['image']['type'];

        // Đảm bảo thư mục uploads/ tồn tại
        $uploadDir = 'img/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Tạo tên file duy nhất cho ảnh
        $newImageName = uniqid() . '-' . $imageName;
        $imagePath = $uploadDir . $newImageName;

        // Kiểm tra loại ảnh hợp lệ
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($imageType, $allowedTypes)) {
            if (move_uploaded_file($imageTmpPath, $imagePath)) {
                $image = $imagePath; // Lưu đường dẫn ảnh mới
            } else {
                echo "Có lỗi khi tải ảnh lên.";
            }
        } else {
            echo "Ảnh không hợp lệ. Vui lòng tải lên ảnh JPEG, PNG, hoặc GIF.";
        }
    }

    // Cập nhật thông tin vào cơ sở dữ liệu
    $sql = "UPDATE tours SET name = ?, description = ?, price = ?, duration = ?, start_location = ?, end_location = ?, guide = ?, image = ? WHERE idtour = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssi", $name, $description, $price, $duration, $start_location, $end_location, $guide, $image, $idtour);
    $stmt->execute();
    echo "Cập nhật tour thành công!";
}


// Xóa tour
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM tours WHERE idtour = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
}

// Lấy danh sách các tour
$sql = "SELECT * FROM tours";
$result = $conn->query($sql);

// Xử lý hiển thị form chỉnh sửa
$edit_tour = null;
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $sql = "SELECT * FROM tours WHERE idtour = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_tour = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Tour Du Lịch</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <header>
        <div class="navbar">
            <ul>
            <li><a href="index.php">Trang chủ</a></li>
            <li><a href="admin_about.php">Quản lý nội dung</a></li>
            <li><a href="admin_activities.php">Quản lý hoạt động</a></li>
            <li><a href="admin_hotels.php">Quản lý khách sạn</a></li>
            <li><a href="admin_tours.php">Quản lý tour</a></li>
            <li><a href="logout.php?logout=true">Đăng xuất</a></li>
            </ul>
        </div>
    </header>

    <main>
        <h2>Quản Lý Tour Du Lịch</h2>

        <!-- Form thêm hoặc chỉnh sửa tour -->
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="idtour" value="<?php echo $edit_tour ? $edit_tour['idtour'] : ''; ?>">
            <div>
                <label for="name">Tên Tour</label>
                <input type="text" name="name" id="name" value="<?php echo $edit_tour ? htmlspecialchars($edit_tour['name']) : ''; ?>" required>
            </div>
            <div>
                <label for="description">Mô Tả</label>
                <textarea name="description" id="description" required><?php echo $edit_tour ? htmlspecialchars($edit_tour['description']) : ''; ?></textarea>
            </div>
            <div>
                <label for="price">Giá Tour</label>
                <input type="text" name="price" id="price" value="<?php echo $edit_tour ? htmlspecialchars($edit_tour['price']) : ''; ?>" required>
            </div>
            <div>
                <label for="duration">Thời gian</label>
                <input type="text" name="duration" id="duration" value="<?php echo $edit_tour ? htmlspecialchars($edit_tour['duration']) : ''; ?>" required>
            </div>
            <div>
                <label for="start_location">Địa điểm xuất phát</label>
                <input type="text" name="start_location" id="start_location" value="<?php echo $edit_tour ? htmlspecialchars($edit_tour['start_location']) : ''; ?>" required>
            </div>
            <div>
                <label for="end_location">Địa điểm kết thúc</label>
                <input type="text" name="end_location" id="end_location" value="<?php echo $edit_tour ? htmlspecialchars($edit_tour['end_location']) : ''; ?>" required>
            </div>
            <div>
                <label for="guide">Hướng dẫn viên</label>
                <input type="text" name="guide" id="guide" value="<?php echo $edit_tour ? htmlspecialchars($edit_tour['guide']) : ''; ?>" required>
            </div>
            <div>
                <label for="image">Chọn hình ảnh</label>
                <input type="file" name="image" accept="image/*">
                <?php if ($edit_tour && $edit_tour['image']): ?>
                    <p>Hình ảnh hiện tại: <img src="<?php echo htmlspecialchars($edit_tour['image']); ?>" width="100"></p>
                <?php endif; ?>
            </div>
            <button type="submit" name="<?php echo $edit_tour ? 'edit_tour' : 'add_tour'; ?>">
                <?php echo $edit_tour ? 'Cập nhật Tour' : 'Thêm Tour'; ?>
            </button>
        </form>

        <h3>Danh Sách Tour</h3>
        <table>
            <thead>
                <tr>
                    <th>Tên Tour</th>
                    <th>Mô Tả</th>
                    <th>Giá</th>
                    <th>Thời gian</th>
                    <th>Hình ảnh</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td><?php echo htmlspecialchars($row['price']); ?></td>
                    <td><?php echo htmlspecialchars($row['duration']); ?></td>
                    <td>
                        <?php if ($row['image']): ?>
                            <img src="<?php echo htmlspecialchars($row['image']); ?>" width="50" height="50">
                        <?php endif; ?>
                    </td>
                    <td class="action-btns">
                        <a href="admin_tours.php?edit_id=<?php echo $row['idtour']; ?>">Sửa</a>
                        <a href="admin_tours.php?delete_id=<?php echo $row['idtour']; ?>" class="delete">Xóa</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>

<?php
$conn->close();
?>
