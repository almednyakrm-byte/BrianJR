<?php
// استدعاء ملف API الخاص بالمهام
$tasks = json_decode(file_get_contents('tasks.php'), true);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة المهام</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">قائمة المهام</h1>
        <table class="w-full border border-gray-300">
            <thead>
                <tr>
                    <th class="border border-gray-300 p-2">اسم المهمة</th>
                    <th class="border border-gray-300 p-2">الوصف</th>
                    <th class="border border-gray-300 p-2">التاريخ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task) { ?>
                    <tr>
                        <td class="border border-gray-300 p-2"><?php echo $task['name']; ?></td>
                        <td class="border border-gray-300 p-2"><?php echo $task['description']; ?></td>
                        <td class="border border-gray-300 p-2"><?php echo $task['date']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>