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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $idHOTELS = isset($_POST['idHOTELS']) ? $_POST['idHOTELS'] : null;

    $imagePath = null;
    if (isset($_FILES['image_url']) && $_FILES['image_url']['error'] === UPLOAD_ERR_OK) {
        $imageTmpPath = $_FILES['image_url']['tmp_name'];
        $imageName = $_FILES['image_url']['name'];
        $imageType = $_FILES['image_url']['type'];

        $uploadDir = 'img/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $newImageName = uniqid() . '-' . $imageName;
        $imagePath = $uploadDir . $newImageName;

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($imageType, $allowedTypes)) {
            if (!move_uploaded_file($imageTmpPath, $imagePath)) {
                echo "Có lỗi khi tải ảnh lên.";
                exit;
            }
        } else {
            echo "Ảnh không hợp lệ. Vui lòng tải lên ảnh JPEG, PNG, hoặc GIF.";
            exit;
        }
    }

    if ($idHOTELS) {
        // Cập nhật khách sạn
        if ($imagePath) {
            $sql = "UPDATE hotels SET name=?, address=?, phone=?, price=?, description=?, image_url=? WHERE idHOTELS=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssi", $name, $address, $phone, $price, $description, $imagePath, $idHOTELS);
        } else {
            $sql = "UPDATE hotels SET name=?, address=?, phone=?, price=?, description=? WHERE idHOTELS=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssi", $name, $address, $phone, $price, $description, $idHOTELS);
        }
        $stmt->execute();
        echo "Cập nhật khách sạn thành công!";
    } else {
        // Thêm khách sạn mới
        $sql = "INSERT INTO hotels (name, address, phone, price, description, image_url) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $name, $address, $phone, $price, $description, $imagePath);
        $stmt->execute();
        echo "Thêm khách sạn mới thành công!";
    }
}

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM hotels WHERE idHOTELS = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
}

$sql = "SELECT * FROM hotels ORDER BY name";
$result = $conn->query($sql);

$edit_hotel = null;
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $sql = "SELECT * FROM hotels WHERE idHOTELS = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_hotel = $result->fetch_assoc();
}
?>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Khách sạn</title>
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
    <h2>Quản lý Khách sạn</h2>

<h3><?php echo $edit_hotel ? 'Chỉnh sửa khách sạn' : 'Thêm khách sạn mới'; ?></h3>
<form method="post" action="admin_hotels.php" enctype="multipart/form-data">
    <?php if ($edit_hotel): ?>
        <input type="hidden" name="idHOTELS" value="<?php echo $edit_hotel['idHOTELS']; ?>">
    <?php endif; ?>
    <div>
        <label for="name">Tên khách sạn</label>
        <input type="text" name="name" value="<?php echo $edit_hotel ? htmlspecialchars($edit_hotel['name']) : ''; ?>" required>
    </div>
    <div>
        <label for="address">Địa chỉ</label>
        <input type="text" name="address" value="<?php echo $edit_hotel ? htmlspecialchars($edit_hotel['address']) : ''; ?>" required>
    </div>
    <div>
        <label for="phone">Số điện thoại</label>
        <input type="text" name="phone" value="<?php echo $edit_hotel ? htmlspecialchars($edit_hotel['phone']) : ''; ?>" required>
    </div>
    <div>
        <label for="price">Giá</label>
        <input type="text" name="price" value="<?php echo $edit_hotel ? htmlspecialchars($edit_hotel['price']) : ''; ?>" required>
    </div>
    <div>
        <label for="description">Mô tả</label>
        <textarea name="description" required><?php echo $edit_hotel ? htmlspecialchars($edit_hotel['description']) : ''; ?></textarea>
    </div>
    <div>
        <label for="image_url">Chọn hình ảnh</label>
        <input type="file" name="image_url" accept="img/*">
        <?php if ($edit_hotel): ?>
            <p>Hình ảnh hiện tại: <img src="<?php echo htmlspecialchars($edit_hotel['image_url']); ?>" width="100"></p>
        <?php endif; ?>
    </div>
    <button type="submit"><?php echo $edit_hotel ? 'Cập nhật khách sạn' : 'Thêm khách sạn'; ?></button>
</form>

    <h3>Danh sách khách sạn</h3>
    <table>
        <thead>
            <tr>
                <th>Tên</th>
                <th>Địa chỉ</th>
                <th>số đt</th>
                <th>Giá</th>
                <th>Mô tả</th>
                <th> ảnh </th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($hotel = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($hotel['name']); ?></td>
                    <td><?php echo htmlspecialchars($hotel['address']); ?></td>
                    <td><?php echo htmlspecialchars($hotel['phone']); ?></td>
                    <td><?php echo htmlspecialchars($hotel['price']); ?></td>
                    <td><?php echo htmlspecialchars($hotel['description']); ?></td>
                    <td>
                    <?php if (!empty($hotel['image_url'])): ?>
                    <img src="<?php echo htmlspecialchars($hotel['image_url']); ?>" width="50" height="50">
                    <?php else: ?>
                     No Image Available 
                    <?php endif; ?>
                    </td>
                    <td class="action-btns">
                        <a href="admin_hotels.php?edit_id=<?php echo $hotel['idHOTELS']; ?>">Chỉnh sửa |</a>
                        <a href="admin_hotels.php?delete_id=<?php echo $hotel['idHOTELS']; ?>" class="delete" onclick="return confirm('Bạn có chắc chắn muốn xóa?')"> Xóa</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</main>

</body>
</html>
