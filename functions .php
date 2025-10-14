<?php
include 'api_functions.php';

function calculatePoints($day, $mission1, $mission2, $mission3) {
    $points = 0;
    if ($mission1) $points += 50;
    if ($mission2) $points += 100;
    if ($mission3) $points += 75;
    
    // پاداش روزانه
    if ($day >= 7) $points += 200;
    if ($day >= 14) $points += 500;
    if ($day >= 21) $points += 1000;
    
    return $points;
}

function getRank($points) {
    if ($points >= 3000) return "افسر خورشیدی ☀️";
    if ($points >= 1500) return "نگهبان طلوع 🌟";
    if ($points >= 500) return "محافظ روشنایی ✨";
    return "تازه‌کار 🌙";
}

function getSunriseTime() {
    $sunTimes = getTodaySunTimes();
    return $sunTimes['sunrise'];
}

function getSunsetTime() {
    $sunTimes = getTodaySunTimes();
    return $sunTimes['sunset'];
}

function getMissionTimes() {
    $sunTimes = getTodaySunTimes();
    $tomorrowSunset = getTomorrowSunset();
    
    return [
        'mission1_time' => $sunTimes['sunset'], // غروب امروز
        'mission2_time' => $sunTimes['sunrise'], // طلوع فردا
        'mission3_flexible' => '14:00-20:00' // زمان انعطاف‌پذیر
    ];
}
?>