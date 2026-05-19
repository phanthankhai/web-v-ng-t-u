<?php
session_start();

// Kiểm tra đăng nhập - sửa lại để phù hợp với các file khác
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Kết nối database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vungtau";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success_message = '';
$error_message = '';

// Lấy danh sách hoạt động
$sql = "SELECT * FROM activities ORDER BY id DESC";
$result = $conn->query($sql);

// Lấy hoạt động cần chỉnh sửa
$edit_activity = null;
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $sql = "SELECT * FROM activities WHERE id = '$edit_id'";
    $result_edit = $conn->query($sql);
    if ($result_edit->num_rows > 0) {
        $edit_activity = $result_edit->fetch_assoc();
    }
}

// Xử lý thêm mới hoạt động
if (isset($_POST['add'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'img/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileName = uniqid() . '-' . $_FILES['image']['name'];
        $uploadFile = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
            $image_url = $uploadFile;
            
            $sql = "INSERT INTO activities (title, description, image_url, category) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $title, $description, $image_url, $category);
            
            if ($stmt->execute()) {
                $success_message = "Thêm hoạt động thành công!";
            } else {
                $error_message = "Lỗi: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error_message = "Lỗi khi tải ảnh lên!";
        }
    } else {
        $error_message = "Vui lòng chọn ảnh!";
    }
}

// Xử lý cập nhật hoạt động
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'img/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileName = uniqid() . '-' . $_FILES['image']['name'];
        $uploadFile = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
            $image_url = $uploadFile;
            
            $sql = "UPDATE activities SET title = ?, description = ?, image_url = ?, category = ? WHERE id = '$id'";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $title, $description, $image_url, $category);
            
            if ($stmt->execute()) {
                $success_message = "Cập nhật hoạt động thành công!";
            } else {
                $error_message = "Lỗi: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error_message = "Lỗi khi tải ảnh lên!";
        }
    } else {
        $sql = "UPDATE activities SET title = ?, description = ?, category = ? WHERE id = '$id'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $title, $description, $category);
        
        if ($stmt->execute()) {
            $success_message = "Cập nhật hoạt động thành công!";
        } else {
            $error_message = "Lỗi: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Xử lý xóa hoạt động
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM activities WHERE id = '$delete_id'";
    if ($conn->query($sql) === TRUE) {
        $success_message = "Xóa hoạt động thành công!";
    } else {
        $error_message = "Lỗi: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý hoạt động</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input[type="text"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .form-group textarea {
            height: 100px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-primary {
            background: #2196F3;
            color: white;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <header>
        <div class="navbar">
            <ul>
                <li><a href="index.php">Trang chủ</a></li>
                <li><a href="admin_about.php">Quản lý nội dung</a></li>
                <li><a href="admin_activities.php" class="active">Quản lý hoạt động</a></li>
                <li><a href="admin_hotels.php">Quản lý khách sạn</a></li>
                <li><a href="admin_tours.php">Quản lý tour</a></li>
                <li><a href="logout.php?logout=true">Đăng xuất</a></li>
            </ul>
        </div>
    </header>

    <div class="admin-container">
        <h2>Quản Lý Hoạt Động</h2>

        <?php if ($success_message): ?>
            <div class="success-message"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="error-message"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Form thêm/sửa hoạt động -->
        <h3><?php echo isset($edit_activity) ? 'Chỉnh sửa hoạt động' : 'Thêm hoạt động mới'; ?></h3>
        <form method="post" action="admin_activities.php" enctype="multipart/form-data">
            <?php if (isset($edit_activity)): ?>
                <input type="hidden" name="id" value="<?= $edit_activity['id']; ?>">
                <input type="hidden" name="current_image" value="<?= $edit_activity['image_url']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="title">Tiêu đề</label>
                <input type="text" id="title" name="title" value="<?= isset($edit_activity) ? htmlspecialchars($edit_activity['title']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Mô tả</label>
                <textarea id="description" name="description" required><?= isset($edit_activity) ? htmlspecialchars($edit_activity['description']) : ''; ?></textarea>
            </div>

            <div class="form-group">
                <label for="category">Danh mục</label>
                <select id="category" name="category" required>
                    <option value="entertainment" <?= (isset($edit_activity) && $edit_activity['category'] == 'entertainment') ? 'selected' : ''; ?>>Giải trí</option>
                    <option value="sports" <?= (isset($edit_activity) && $edit_activity['category'] == 'sports') ? 'selected' : ''; ?>>Thể thao</option>
                    <option value="culture" <?= (isset($edit_activity) && $edit_activity['category'] == 'culture') ? 'selected' : ''; ?>>Văn hóa</option>
                    <option value="food" <?= (isset($edit_activity) && $edit_activity['category'] == 'food') ? 'selected' : ''; ?>>Ẩm thực</option>
                </select>
            </div>

            <div class="form-group">
                <label for="image">Hình ảnh</label>
                <input type="file" id="image" name="image" accept="image/*" <?= isset($edit_activity) ? '' : 'required'; ?>>
                <?php if (isset($edit_activity) && $edit_activity['image_url']): ?>
                    <p>Hình ảnh hiện tại: <img src="<?= htmlspecialchars($edit_activity['image_url']); ?>" width="100"></p>
                <?php endif; ?>
            </div>

            <button type="submit" name="<?= isset($edit_activity) ? 'update' : 'add'; ?>">
                <?= isset($edit_activity) ? 'Cập nhật' : 'Thêm'; ?>
            </button>
        </form>

        <h3>Danh Sách Hoạt Động</h3>
        <table>
            <tr>
                <th>Tiêu đề</th>
                <th>Mô tả</th>
                <th>Danh mục</th>
                <th>Hình ảnh</th>
                <th>Hành động</th>
            </tr>

            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $category_text = '';
                    switch($row['category']) {
                        case 'entertainment': $category_text = 'Giải trí'; break;
                        case 'sports': $category_text = 'Thể thao'; break;
                        case 'culture': $category_text = 'Văn hóa'; break;
                        case 'food': $category_text = 'Ẩm thực'; break;
                    }
                    echo "<tr>
                        <td>" . htmlspecialchars($row['title']) . "</td>
                        <td>" . htmlspecialchars($row['description']) . "</td>
                        <td>" . htmlspecialchars($category_text) . "</td>
                        <td><img src='" . htmlspecialchars($row['image_url']) . "' width='100'></td>
                        <td class='action-btns'>
                            <a href='admin_activities.php?edit_id=" . $row['id'] . "'>Sửa</a> | 
                            <a href='admin_activities.php?delete_id=" . $row['id'] . "' class='delete' onclick='return confirm(\"Bạn có chắc chắn muốn xóa?\");'>Xóa</a>
                        </td>
                    </tr>";
                }
            }
            ?>
        </table>
    </div>
</body>
</html>

<?php
$conn->close();
?>
