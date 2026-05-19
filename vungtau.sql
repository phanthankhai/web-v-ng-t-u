-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 16, 2024 lúc 04:00 PM
-- Phiên bản máy phục vụ: 8.4.0
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `vungtau`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `activities`
--

CREATE TABLE `activities` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `category` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `activities`
--

INSERT INTO `activities` (`title`, `description`, `image_url`, `category`) VALUES
('Bãi biển Lộc An', 'Bãi biển Lộc An nằm cách trung tâm Vũng Tàu 50km, thu hút du khách bởi vẻ đẹp hoang sơ, mộc mạc hiếm có. Đường bờ biển có rất nhiều cát, màu nước lại xanh như ngọc. Bạn có thể vừa tắm biển vừa dạo quanh khu rừng nguyên sinh nước mặn với hệ động thực vật phong phú vô cùng.\r\nBãi biển Lộc An còn tuyệt vời hơn khi bạn vừa có thể thuê thuyền ngắm cảnh ven biển, dạo hồ nước trước. Sau đó con thuyền đưa bạn ra bãi biển Lộc An. Nếu bạn đi đúng mùa thì còn có cơ hội ngắm hoa anh đào nữa đấy.', 'https://cdn.tgdd.vn/Files/2021/06/15/1360385/top-10-bai-bien-vung-tau-dep-noi-tieng-ban-nhat-dinh-phai-di-202106160012171884.jpg', 'tourism'),
('Tham quan Chùa Long Sơn', 'Chùa Long Sơn là một trong những địa điểm nổi tiếng nhất ở Vũng Tàu. Chùa này nổi tiếng với tượng Phật giáo cao nhất Việt Nam, cao 21,2 mét.', 'https://ticotravel.com.vn/wp-content/uploads/2021/05/Chua-Long-Son-Nha-Trang-3.jpg', 'tourism'),
('Thưởng thức cơm tấm tại những quán nổi tiếng', 'Vũng Tàu nổi tiếng với cơm tấm, bạn có thể ghé thăm các quán như Quán Cơm Tấm Bà Hương hoặc Quán Cơm Tấm Phước An để thưởng thức món ăn đặc sản này.', 'https://mia.vn/media/uploads/blog-du-lich/quan-com-tam-vung-tau-noi-tieng-08-1721608482.jpg', 'food'),
('Khám phá hải sản tại Bến Bình', 'Bến Bình là nơi bạn có thể thưởng thức các món hải sản tươi ngon như tôm, cua, và cá.', 'https://vietair.com.vn/Media/Images/vietair/Tin-tuc/2022/7/cho-ben-dinh-hai-san-vung-tau.jpg?p=1&w=790', 'food'),
('Lễ hội Chùa Long Sơn', 'Mỗi năm, vào ngày 19 tháng 2 (theo âm lịch), Chùa Long Sơn tổ chức lễ hội lớn để tưởng nhớ ngày thành lập chùa. Đây là dịp lý tưởng để tham gia các hoạt động tôn giáo và trải nghiệm văn hóa địa phương.', 'https://file1.dangcongsan.vn/data/0/images/2023/05/07/upload_131/dscn8150.jpg?dpi=150&quality=100&w=780', 'festival'),
('Lễ hội Cầu Nghĩa', 'Lễ hội này diễn ra vào tháng 2 hoặc tháng 3 hàng năm, với nhiều hoạt động văn hóa, nghệ thuật và các trò chơi truyền thống.', 'https://cuongdulich.com/assets/posts/1678092040-le-hoi-dinh-co.JPG', 'festival');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `about_content`
--

CREATE TABLE `about_content` (
  `id` int NOT NULL,
  `section_name` varchar(50) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `about_content`
--

INSERT INTO `about_content` (`id`, `section_name`, `title`, `content`, `image_url`, `created_at`, `updated_at`) VALUES
(1, 'about', 'Giới thiệu về Vũng Tàu', 'Vũng Tàu là một thành phố ven biển thuộc tỉnh Bà Rịa – Vũng Tàu, nằm ở phía Nam Việt Nam, cách Thành phố Hồ Chí Minh khoảng 120  về hướng Đông Nam. Đây là một trong những điểm du lịch biển nổi tiếng của khu vực, thu hút đông đảo du khách nhờ cảnh quan thiên nhiên đẹp, bãi biển trong xanh.', 'img/6738b203a0338-gioi-thieu-tinh-ba-ria-vung-tau-13.jpg', '2024-11-11 15:06:03', '2024-11-16 14:52:24'),
(2, 'highlights', 'Những điểm nổi bật về Vũng Tàu', 'Vũng Tàu có nhiều bãi biển đẹp như Bãi Trước, Bãi Sau, Bãi Dâu. Mỗi bãi biển đều có nét đặc trưng riêng, thích hợp cho các hoạt động tắm biển và thư giãn. Các danh thắng nổi tiếng khác như Tượng Chúa Kitô Vua, Núi Lớn, Núi Nhỏ đều là những điểm đến không thể bỏ qua.', 'img/6738b203a0338-gioi-thieu-tinh-ba-ria-vung-tau-13.jpg', '2024-11-11 15:06:03', '2024-11-11 15:06:03'),
(3, 'culture-history', 'Văn hóa và lịch sử Vũng Tàu', 'Vũng Tàu có nền văn hóa đa dạng, với ảnh hưởng của các dân tộc miền Nam và sự giao thoa với văn hóa phương Tây trong thói kỳ thuộc địa Pháp. Các lễ hội truyền thống như Tết Nguyên Đán, lễ hội Dinh Cô, lễ hội Nghinh Ông là những phần không thể thiếu trong đời sống của người dân địa phương.', 'img/6738b203a0338-gioi-thieu-tinh-ba-ria-vung-tau-13.jpg', '2024-11-11 15:06:03', '2024-11-16 14:53:55'),
(4, 'traffic', 'Giao thông tại Vũng Tàu', 'Vũng Tàu nằm trên bán đảo lớn giữa hai vịnh lớn là vịnh Gành Rái và vịnh Ba Ria. Thành phố có giao thông thuận tiện, dễ dàng kết nối với các khu vực khác bằng đường bộ, đường biển và đường hàng không. Cách TP.HCM không xa, chỉ mất khoảng 2-3 giờ lái xe qua Quốc lộ 51, du khách có thể dễ dàng đến Vũng Tàu để nghỉ dưỡng cuối tuần hoặc tham quan.', 'img/6738b203a0338-gioi-thieu-tinh-ba-ria-vung-tau-13.jpg', '2024-11-11 15:06:03', '2024-11-11 15:06:03');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hotels`
--

CREATE TABLE `hotels` (
  `idHOTELS` int NOT NULL,
  `name` varchar(45) NOT NULL,
  `description` text,
  `image_url` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(45) DEFAULT NULL,
  `price` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `hotels`
--

INSERT INTO `hotels` (`idHOTELS`, `name`, `description`, `image_url`, `address`, `phone`, `price`) VALUES
(1, 'Khách sạn Imperial', 'Khách sạn 5 sao sang trọng với đầy đủ tiện nghi, nằm ngay trung tâm.', 'img/khách sạn imperial.webp', '58 Hạ Long, Vũng Tàu', '0254 123 456', '2,000,000 VND/đêm'),
(2, 'Khách sạn Pullman Vũng Tàu', 'Khách sạn 4 sao với không gian hiện đại và các dịch vụ cao cấp, gần biển.', 'img/Khách sạn Pullman Vũng Tàu.webp', '101 Thùy Vân, Vũng Tàu', '0254 789 101', '1,800,000 VND/đêm'),
(3, 'Khách sạn The Grand', 'Khách sạn 5 sao với thiết kế sang trọng, có hồ bơi vô cực và spa thư giãn.', 'img/Khách sạn The Grand.webp', '2 Quang Trung, Vũng Tàu', '0254 234 567', '3,500,000 VND/đêm'),
(4, 'Khách sạn Seaside', 'Khách sạn gần bãi biển, giá cả phải chăng nhưng vẫn đầy đủ tiện nghi cho du khách.', 'img/Khách sạn Seaside.webp', '8 Nguyễn An Ninh, Vũng Tàu', '0254 345 678', '1,200,000 VND/đêm'),
(5, 'Khách sạn Malibu', 'Khách sạn đẹp với không gian mở, phục vụ các món ăn Á-Âu.', 'img/Khách sạn Malibu.webp', '15 Hoàng Hoa Thám, Vũng Tàu', '0254 456 789', '1,500,000 VND/đêm');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tours`
--

CREATE TABLE `tours` (
  `idtour` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `price` varchar(50) NOT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `start_location` varchar(255) DEFAULT NULL,
  `end_location` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `guide` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tours`
--

INSERT INTO `tours` (`idtour`, `name`, `description`, `price`, `duration`, `start_location`, `end_location`, `image`, `guide`) VALUES
(2, 'Tour Núi Nhỏ', 'Tour leo núi Nhỏ, thăm Tượng Chúa Kitô và ngắm toàn cảnh thành phố.', '700,000 VND', '1 ngày', 'Núi Nhỏ, Vũng Tàu', 'Núi Nhỏ, Vũng Tàu', 'img/6738b203a0338-gioi-thieu-tinh-ba-ria-vung-tau-13.jpg', 'Trần Thị B'),
(3, 'Tour Vũng Tàu City', 'Tour tham quan các địa điểm nổi tiếng tại Vũng Tàu như Ngọn Hải Đăng, Bãi Trước, Chùa Thiền Viện.', '800,000 VND', '1 ngày', 'Vũng Tàu City', 'Vũng Tàu City', 'img/6738b203a0338-gioi-thieu-tinh-ba-ria-vung-tau-13.jpg', 'Lê Văn C'),
(4, 'Tour du lịch vũng tàu', 'tour du lịch vong quanh vũng tàu', '700,000 VND', '3 ngày 2 đem', 'Vũng Tàu', 'Vũng Tàu', 'img/6738b203a0338-gioi-thieu-tinh-ba-ria-vung-tau-13.jpg', 'Trần Thị B');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `about_content`
--
ALTER TABLE `about_content`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`idHOTELS`);

--
-- Chỉ mục cho bảng `tours`
--
ALTER TABLE `tours`
  ADD PRIMARY KEY (`idtour`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `about_content`
--
ALTER TABLE `about_content`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `hotels`
--
ALTER TABLE `hotels`
  MODIFY `idHOTELS` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `tours`
--
ALTER TABLE `tours`
  MODIFY `idtour` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `activities`
--
ALTER TABLE `activities`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
