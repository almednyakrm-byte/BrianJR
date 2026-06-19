<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// وظيفة لجلب جميع المهام
function get_tasks() {
    // استعلام للجلب جميع المهام
    $query = "SELECT * FROM task";
    $result = $conn->query($query);
    $tasks = array();
    while ($row = $result->fetch_assoc()) {
        $tasks[] = $row;
    }
    return json_encode($tasks);
}

// وظيفة لإضافة مهمة جديدة
function add_task($title, $description, $due_date) {
    // استعلام لإضافة مهمة جديدة
    $query = "INSERT INTO task (title, description, due_date) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $title, $description, $due_date);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// وظيفة لتحديث مهمة
function update_task($id, $title, $description, $due_date) {
    // استعلام لتحديث مهمة
    $query = "UPDATE task SET title = ?, description = ?, due_date = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssi", $title, $description, $due_date, $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// وظيفة لحذف مهمة
function delete_task($id) {
    // استعلام لحذف مهمة
    $query = "DELETE FROM task WHERE id = ?";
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
    echo get_tasks();
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $due_date = $_POST['due_date'];
    if (add_task($title, $description, $due_date)) {
        echo json_encode(array('message' => 'Task added successfully'));
    } else {
        echo json_encode(array('message' => 'Failed to add task'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $id = $_PUT['id'];
    $title = $_PUT['title'];
    $description = $_PUT['description'];
    $due_date = $_PUT['due_date'];
    if (update_task($id, $title, $description, $due_date)) {
        echo json_encode(array('message' => 'Task updated successfully'));
    } else {
        echo json_encode(array('message' => 'Failed to update task'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $id = $_DELETE['id'];
    if (delete_task($id)) {
        echo json_encode(array('message' => 'Task deleted successfully'));
    } else {
        echo json_encode(array('message' => 'Failed to delete task'));
    }
}
?>