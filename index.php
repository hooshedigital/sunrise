<?php
include 'config.php';
include 'functions.php';

// دریافت یا ایجاد کاربر
$user_id = $_SESSION['user_id'] ?? uniqid('user_');
$_SESSION['user_id'] = $user_id;

// دریافت اطلاعات کاربر
$sql = "SELECT * FROM user_progress WHERE user_id = '$user_id' ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

if (!$user) {
    $sql = "INSERT INTO user_progress (user_id) VALUES ('$user_id')";
    $conn->query($sql);
    $user = ['day_number' => 0, 'total_points' => 0, 'family_trust' => 30];
}

// دریافت زمان‌های طلوع و غروب
$missionTimes = getMissionTimes();
$currentTime = date('H:i');

// پردازش فرم
if ($_POST['submit']) {
    $day = $user['day_number'] + 1;
    $mission1 = isset($_POST['mission1']) ? 1 : 0;
    $mission2 = isset($_POST['mission2']) ? 1 : 0;
    $mission3 = isset($_POST['mission3']) ? 1 : 0;
    
    $new_points = calculatePoints($day, $mission1, $mission2, $mission3);
    $family_trust = min(100, $user['family_trust'] + 5);
    
    $sql = "INSERT INTO user_progress (user_id, day_number, total_points, family_trust, mission_1, mission_2, mission_3) 
            VALUES ('$user_id', $day, $new_points, $family_trust, $mission1, $mission2, $mission3)";
    $conn->query($sql);
    
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sunrise Sentinel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🌄 عملیات محافظ طلوع آفتاب</h1>
            <div class="sun-times">
                <div class="time-card">
                    <span class="icon">🌇</span>
                    <span class="time">غروب امروز: <?php echo $missionTimes['mission1_time']; ?></span>
                </div>
                <div class="time-card">
                    <span class="icon">🌅</span>
                    <span class="time">طلوع فردا: <?php echo $missionTimes['mission2_time']; ?></span>
                </div>
                <div class="time-card">
                    <span class="icon">⏰</span>
                    <span class="time">زمان فعلی: <?php echo $currentTime; ?></span>
                </div>
            </div>
            <div class="user-stats">
                <div class="stat">روز: <?php echo $user['day_number']; ?> از ۲۱</div>
                <div class="stat">امتیاز: <?php echo $user['total_points']; ?></div>
                <div class="stat">اعتماد خانواده: <?php echo $user['family_trust']; ?>%</div>
                <div class="rank"><?php echo getRank($user['total_points']); ?></div>
            </div>
        </header>

        <div class="missions">
            <form method="POST">
                <div class="mission-card">
                    <h3>🎯 مأموریت ۱: عملیات غروب (ساعت <?php echo $missionTimes['mission1_time']; ?>)</h3>
                    <p>• خاموشی دیجیتال • چای آرامش‌بخش • نور کم</p>
                    <label>
                        <input type="checkbox" name="mission1" value="1">
                        انجام شد (۵۰ امتیاز)
                    </label>
                </div>

                <div class="mission-card">
                    <h3>🌅 مأموریت ۲: طلوع طلایی (ساعت <?php echo $missionTimes['mission2_time']; ?>)</h3>
                    <p>• بیداری در طلوع آفتاب • دریافت نور خورشید • حرکات کششی</p>
                    <label>
                        <input type="checkbox" name="mission2" value="1">
                        انجام شد (۱۰۰ امتیاز)
                    </label>
                </div>

                <div class="mission-card">
                    <h3>❤️ مأموریت ۳: پیمان خانواده (<?php echo $missionTimes['mission3_flexible']; ?>)</h3>
                    <p>• وعده غذای خانوادگی • کمک در خانه • گزارش پیشرفت</p>
                    <label>
                        <input type="checkbox" name="mission3" value="1">
                        انجام شد (۷۵ امتیاز)
                    </label>
                </div>

                <button type="submit" name="submit" class="submit-btn">ثبت روز جدید</button>
            </form>
        </div>

        <?php if ($user['day_number'] >= 21): ?>
        <div class="certificate-link">
            <a href="certificate.php?user=<?php echo $user_id; ?>" class="certificate-btn">
                🏆 دریافت گواهینامه محافظ طلوع
            </a>
        </div>
        <?php endif; ?>

        <div class="location-info">
            <small>موقعیت جغرافیایی: تهران (<?php echo LATITUDE; ?>, <?php echo LONGITUDE; ?>)</small>
            <br>
            <small>آخرین به‌روزرسانی: <?php echo date('Y/m/d H:i'); ?></small>
        </div>
    </div>
</body>
</html>