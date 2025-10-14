<?php
include 'config.php';
include 'functions.php';

$user_id = $_GET['user'] ?? '';
$sql = "SELECT * FROM user_progress WHERE user_id = '$user_id' ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

if (!$user || $user['day_number'] < 21) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>گواهینامه محافظ طلوع</title>
    <style>
        body { 
            font-family: 'B Nazanin', Tahoma; 
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .certificate {
            background: linear-gradient(135deg, #8B4513, #D2691E);
            padding: 30px;
            border: 20px solid #FFD700;
            border-radius: 15px;
            text-align: center;
            color: #2c3e50;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            position: relative;
            max-width: 800px;
        }
        .certificate-content {
            background: white;
            padding: 50px 30px;
            border-radius: 10px;
        }
        h1 { color: #8B4513; margin-bottom: 30px; }
        .user-name { font-size: 2em; color: #2c3e50; margin: 20px 0; }
        .achievements { text-align: right; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="certificate-content">
            <h1>🌄 گواهینامه محافظ طلوع آفتاب 🌄</h1>
            <p>به پاس تلاش‌های مستمر و موفقیت در تکمیل مأموریت ۲۱ روزه</p>
            
            <div class="user-name"><?php echo $user_id; ?></div>
            
            <p>مفتخر به دریافت عنوان</p>
            <h2>«SUNRISE SENTINEL - محافظ طلوع»</h2>
            
            <div class="achievements">
                <p>✅ شکست چرخه شب‌بیداری</p>
                <p>✅ بازیابی اعتماد خانواده</p>
                <p>✅ کنترل زندگی روزانه</p>
                <p>✅ تبدیل شدن به نگهبان روشنایی</p>
            </div>
            
            <p>امتیاز نهایی: <?php echo $user['total_points']; ?></p>
            <p>درجه: <?php echo getRank($user['total_points']); ?></p>
            
            <p style="margin-top: 30px;">تاریخ اعطا: <?php echo date('Y/m/d'); ?></p>
        </div>
    </div>
</body>
</html>