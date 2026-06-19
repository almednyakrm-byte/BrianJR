<?php
// استدعاء ملف API الخاص بالاتصالات
$contacts = json_decode(file_get_contents('contacts.php'), true);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الاتصالات</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">قائمة الاتصالات</h1>
        <table class="w-full border border-gray-300">
            <thead>
                <tr>
                    <th class="border border-gray-300 p-2">اسم الاتصال</th>
                    <th class="border border-gray-300 p-2">البريد الإلكتروني</th>
                    <th class="border border-gray-300 p-2">الهاتف</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contacts as $contact) { ?>
                    <tr>
                        <td class="border border-gray-300 p-2"><?php echo $contact['name']; ?></td>
                        <td class="border border-gray-300 p-2"><?php echo $contact['email']; ?></td>
                        <td class="border border-gray-300 p-2"><?php echo $contact['phone']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>