<?php
// استدعاء ملف API الخاص بالتسجيل
$auth = json_decode(file_get_contents('auth.php'), true);
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الصفحة الرئيسية</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">الصفحة الرئيسية</h1>
        <p>مرحباً بك في الصفحة الرئيسية.</p>
    </div>
</body>
</html>