<?php
// استدعاء ملف API الخاص بالملف الشخصي
$profile = json_decode(file_get_contents('profile.php'), true);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الملف الشخصي</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">الملف الشخصي</h1>
        <p>اسم المستخدم: <?php echo $profile['username']; ?></p>
        <p>البريد الإلكتروني: <?php echo $profile['email']; ?></p>
    </div>
</body>
</html>