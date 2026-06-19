<?php
// استدعاء ملف API الخاص بالتقارير
$reports = json_decode(file_get_contents('reports.php'), true);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مولد التقارير</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">مولد التقارير</h1>
        <p>التقرير: <?php echo $reports['report']; ?></p>
    </div>
</body>
</html>