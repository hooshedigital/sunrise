<?php
session_start();
$servername = "localhost";
$username = "belyal_sunrise_us";
$password = "Hooshedigital9@";
$dbname = "belyal_sunrise_db";

// ایجاد اتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// بررسی اتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ایجاد جدول اگر وجود ندارد
$sql = "CREATE TABLE IF NOT EXISTS user_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(50) NOT NULL,
    day_number INT DEFAULT 0,
    total_points INT DEFAULT 0,
    family_trust INT DEFAULT 30,
    sleep_time TIME,
    wake_time TIME,
    mission_1 BOOLEAN DEFAULT FALSE,
    mission_2 BOOLEAN DEFAULT FALSE,
    mission_3 BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$conn->query($sql);

// تنظیمات موقعیت جغرافیایی (می‌توانید تغییر دهید)
define('LATITUDE', '35.6892');  // عرض جغرافیایی تهران
define('LONGITUDE', '51.3890'); // طول جغرافیایی تهران
define('TIMEZONE', 'Asia/Tehran');
?>