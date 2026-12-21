CREATE DATABASE IF NOT EXISTS clubhub
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clubhub;

DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(30) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL UNIQUE,
  full_name VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE events (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description VARCHAR(2000) NOT NULL,
  category ENUM('academic', 'sport', 'art', 'volunteer') NOT NULL,
  location VARCHAR(150) NOT NULL,
  start_at DATETIME NOT NULL,
  capacity INT UNSIGNED NOT NULL,
  price INT UNSIGNED NOT NULL DEFAULT 0,
  image VARCHAR(100) NULL,
  created_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT chk_events_capacity CHECK (capacity BETWEEN 1 AND 1000),
  CONSTRAINT chk_events_price CHECK (price BETWEEN 0 AND 1000000),
  CONSTRAINT fk_events_user FOREIGN KEY (created_by)
    REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE registrations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  pricing VARCHAR(30) NOT NULL,
  price_paid INT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT uq_registrations_event_user UNIQUE (event_id, user_id),
  CONSTRAINT fk_registrations_event FOREIGN KEY (event_id)
    REFERENCES events(id) ON DELETE RESTRICT,
  CONSTRAINT fk_registrations_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tài khoản mẫu: admin / Admin@123 ; student / Student@123 ; lan / Student@123
INSERT INTO users (username, email, full_name, password_hash, role) VALUES
('admin', 'admin@clubhub.local', 'Ban điều hành', '$2y$10$ekhtPGoeoWOnAgAWz40bJe1Fo02rbwC9Rg/jdD0GcBSBJirGUrWG6', 'admin'),
('student', 'student@clubhub.local', 'Nguyễn Văn An', '$2y$10$V3s2n5kGc34xV1u2r7dfQu81f087X39Q1VShe7Gcn.hR.WvRWt2Y2', 'user'),
('lan', 'lan@clubhub.local', 'Trần Thị Lan', '$2y$10$V3s2n5kGc34xV1u2r7dfQu81f087X39Q1VShe7Gcn.hR.WvRWt2Y2', 'user');

-- 7 sự kiện đủ 4 loại: 1 đã diễn ra, 2 miễn phí, 1 sức chứa 2 đã đủ người
INSERT INTO events (title, description, category, location, start_at, capacity, price, created_by) VALUES
('Đêm nhạc acoustic cuối kỳ', 'Đêm giao lưu âm nhạc mộc cùng các CLB văn nghệ trong trường. Thưởng thức các ca khúc trẻ trung và kết nối bạn bè.', 'art', 'Sân trường', CONCAT(DATE(DATE_ADD(NOW(), INTERVAL 3 DAY)), ' 19:00:00'), 150, 30000, 1),
('Workshop Git & GitHub cho người mới', 'Thực hành branch, pull request và giải quyết conflict trực tiếp trên dự án nhóm mẫu.', 'academic', 'Phòng Lab 3', CONCAT(DATE(DATE_ADD(NOW(), INTERVAL 5 DAY)), ' 14:00:00'), 2, 20000, 1),
('Giải bóng đá khoa CNTT', 'Giải đấu giao hữu 7 người dành cho sinh viên các khoá. Thi đấu vòng bảng và loại trực tiếp.', 'sport', 'Sân bóng KTX', CONCAT(DATE(DATE_ADD(NOW(), INTERVAL 10 DAY)), ' 16:00:00'), 40, 50000, 1),
('Ngày hội hiến máu tình nguyện', 'Chung tay vì cộng đồng cùng Đoàn trường và bệnh viện huyết học. Có giấy chứng nhận và quà lưu niệm.', 'volunteer', 'Nhà thi đấu', CONCAT(DATE(DATE_ADD(NOW(), INTERVAL 14 DAY)), ' 07:00:00'), 200, 0, 1),
('Giải cờ vua mở rộng', 'Thi đấu hệ Thụy Sĩ 5 ván dành cho mọi sinh viên yêu thích cờ vua. Miễn phí tham dự.', 'sport', 'Thư viện tầng 2', CONCAT(DATE(DATE_ADD(NOW(), INTERVAL 21 DAY)), ' 08:00:00'), 32, 0, 1),
('Hackathon 24h: Ứng dụng cho trường học', 'Lập đội 3–4 người, xây dựng sản phẩm trong 24 giờ. Có mentor đồng hành và giải thưởng hấp dẫn.', 'academic', 'Hội trường A', CONCAT(DATE(DATE_ADD(NOW(), INTERVAL 30 DAY)), ' 08:00:00'), 60, 100000, 1),
('Talkshow định hướng nghề nghiệp IT', 'Chia sẻ kinh nghiệm phỏng vấn, thực tập và lộ trình phát triển từ các anh chị cựu sinh viên.', 'academic', 'Hội trường B', CONCAT(DATE(DATE_SUB(NOW(), INTERVAL 2 DAY)), ' 09:00:00'), 100, 0, 1);

-- Event #2 (capacity = 2) đã đủ 2 người ; Event #7 (đã qua) có 1 lượt của student
INSERT INTO registrations (event_id, user_id, pricing, price_paid) VALUES
(2, 2, 'standard', 20000),
(2, 3, 'standard', 20000),
(7, 2, 'standard', 0);
