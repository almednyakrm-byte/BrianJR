<?php
// استدعاء ملف API الخاص بالتسجيل
$auth = json_decode(file_get_contents('auth.php'), true);
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    // استدعاء API للتسجيل
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'auth.php');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array('username' => $username, 'password' => $password)));
    $response = curl_exec($ch);
    curl_close($ch);
    if (json_decode($response, true)['status'] == 'success') {
        $_SESSION['user'] = $username;
        header('Location: dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">تسجيل الدخول</h1>
        <form action="" method="post">
            <input type="text" name="username" placeholder="اسم المستخدم" class="block w-full p-2 mb-4 border border-gray-300 rounded">
            <input type="password" name="password" placeholder="كلمة المرور" class="block w-full p-2 mb-4 border border-gray-300 rounded">
            <button type="submit" name="login" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">تسجيل الدخول</button>
        </form>
    </div>
</body>
</html>