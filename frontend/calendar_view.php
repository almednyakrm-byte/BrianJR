<?php
// استدعاء ملف API الخاص بالتقويم
$calendar = json_decode(file_get_contents('calendar.php'), true);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عرض التقويم</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">عرض التقويم</h1>
        <p>التاريخ: <?php echo $calendar['date']; ?></p>
        <p>الوقت: <?php echo $calendar['time']; ?></p>
    </div>
</body>
</html>