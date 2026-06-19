<?php
// استدعاء ملف API الخاص باللوحة
$dashboard = json_decode(file_get_contents('auth.php'), true);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اللوحة</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">اللوحة</h1>
        <p>مرحباً بك في اللوحة.</p>
    </div>
</body>
</html>