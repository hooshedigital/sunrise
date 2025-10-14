<?php
function getSunTimes($date = 'today') {
    $lat = LATITUDE;
    $lng = LONGITUDE;
    
    $url = "https://api.sunrise-sunset.org/json?lat=$lat&lng=$lng&date=$date&formatted=0";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $response = curl_exec($ch);
    curl_close($ch);
    
    $data = json_decode($response, true);
    
    if ($data['status'] == 'OK') {
        // تبدیل به زمان محلی
        $sunrise = convertToLocalTime($data['results']['sunrise']);
        $sunset = convertToLocalTime($data['results']['sunset']);
        
        return [
            'sunrise' => $sunrise,
            'sunset' => $sunset
        ];
    }
    
    // فال‌بک در صورت خطا
    return [
        'sunrise' => '06:30',
        'sunset' => '18:30'
    ];
}

function convertToLocalTime($utcTime) {
    $date = new DateTime($utcTime, new DateTimeZone('UTC'));
    $date->setTimezone(new DateTimeZone(TIMEZONE));
    return $date->format('H:i');
}

function getTodaySunTimes() {
    // کش کردن برای کاهش درخواست‌های API
    if (isset($_SESSION['sun_times']) && $_SESSION['sun_times_date'] == date('Y-m-d')) {
        return $_SESSION['sun_times'];
    }
    
    $sunTimes = getSunTimes();
    $_SESSION['sun_times'] = $sunTimes;
    $_SESSION['sun_times_date'] = date('Y-m-d');
    
    return $sunTimes;
}

function getTomorrowSunset() {
    $tomorrow = date('Y-m-d', strtotime('+1 day'));
    $sunTimes = getSunTimes($tomorrow);
    return $sunTimes['sunset'];
}
?>