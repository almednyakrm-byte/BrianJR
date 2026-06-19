<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// وظيفة لجلب جميع جهات الاتصال
function get_contacts() {
    // استعلام للجلب جميع جهات الاتصال
    $query = "SELECT * FROM contact";
    $result = $conn->query($query);
    $contacts = array();
    while ($row = $result->fetch_assoc()) {
        $contacts[] = $row;
    }
    return json_encode($contacts);
}

// وظيفة لإضافة جهة اتصال جديدة
function add_contact($name, $email, $phone) {
    // استعلام لإضافة جهة اتصال جديدة
    $query = "INSERT INTO contact (name, email, phone) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $name, $email, $phone);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// وظيفة لتحديث جهة اتصال
function update_contact($id, $name, $email, $phone) {
    // استعلام لتحديث جهة اتصال
    $query = "UPDATE contact SET name = ?, email = ?, phone = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssi", $name, $email, $phone, $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// وظيفة لحذف جهة اتصال
function delete_contact($id) {
    // استعلام لحذف جهة اتصال
    $query = "DELETE FROM contact WHERE id = ?";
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
    echo get_contacts();
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    if (add_contact($name, $email, $phone)) {
        echo json_encode(array('message' => 'Contact added successfully'));
    } else {
        echo json_encode(array('message' => 'Failed to add contact'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $id = $_PUT['id'];
    $name = $_PUT['name'];
    $email = $_PUT['email'];
    $phone = $_PUT['phone'];
    if (update_contact($id, $name, $email, $phone)) {
        echo json_encode(array('message' => 'Contact updated successfully'));
    } else {
        echo json_encode(array('message' => 'Failed to update contact'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $id = $_DELETE['id'];
    if (delete_contact($id)) {
        echo json_encode(array('message' => 'Contact deleted successfully'));
    } else {
        echo json_encode(array('message' => 'Failed to delete contact'));
    }
}
?>