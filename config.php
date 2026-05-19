<?php
$servername = "localhost";
$username = "root";
$password = "";  
$dbname = "vungtau";

// Tạo kết nối
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

// Đặt charset là utf8
mysqli_set_charset($conn, "utf8");
?>
