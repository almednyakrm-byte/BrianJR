<?php
// استدعاء ملف API الخاص بالاتصال
$contact = json_decode(file_get_contents('contacts.php'), true);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل الاتصال</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">تفاصيل الاتصال</h1>
        <p>اسم الاتصال: <?php echo $contact['name']; ?></p>
        <p>البريد الإلكتروني: <?php echo $contact['email']; ?></p>
        <p>الهاتف: <?php echo $contact['phone']; ?></p>
    </div>
</body>
</html>