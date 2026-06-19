<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// تسجيل دخول
function login($username, $password) {
    // استعلام للتحقق من وجود المستخدم
    $query = "SELECT * FROM user WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        // إنشاء جلسة للمستخدم
        session_start();
        $_SESSION['username'] = $username;
        return true;
    } else {
        return false;
    }
}

// تسجيل مستخدم جديد
function register($username, $password) {
    // استعلام لإضافة مستخدم جديد
    $query = "INSERT INTO user (username, password) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $username, $password);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// تسجيل خروج
function logout() {
    // إنهاء الجلسة
    session_start();
    unset($_SESSION['username']);
    session_destroy();
}

// وظيفة لجلب البيانات
function get_data() {
    // استعلام للجلب جميع المستخدمين
    $query = "SELECT * FROM user";
    $result = $conn->query($query);
    $users = array();
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    return json_encode($users);
}

// وظيفة لإضافة مستخدم
function add_user($username, $password) {
    // استعلام لإضافة مستخدم جديد
    $query = "INSERT INTO user (username, password) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $username, $password);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// وظيفة لتحديث مستخدم
function update_user($id, $username, $password) {
    // استعلام لتحديث مستخدم
    $query = "UPDATE user SET username = ?, password = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssi", $username, $password, $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// وظيفة لحذف مستخدم
function delete_user($id) {
    // استعلام لحذف مستخدم
    $query = "DELETE FROM user WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// التعامل مع الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    echo get_data();
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    if (login($username, $password)) {
        echo json_encode(array('message' => 'Logged in successfully'));
    } else {
        echo json_encode(array('message' => 'Invalid username or password'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $id = $_PUT['id'];
    $username = $_PUT['username'];
    $password = $_PUT['password'];
    if (update_user($id, $username, $password)) {
        echo json_encode(array('message' => 'User updated successfully'));
    } else {
        echo json_encode(array('message' => 'Failed to update user'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $id = $_DELETE['id'];
    if (delete_user($id)) {
        echo json_encode(array('message' => 'User deleted successfully'));
    } else {
        echo json_encode(array('message' => 'Failed to delete user'));
    }
}
?>