<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    if ($action === 'add') {
        $roomNumber = $_POST['roomNumber'];
        $className = $_POST['className'];
        $coordinatorName = $_POST['coordinatorName'];

        $stmt = $conn->prepare("INSERT INTO rooms (room_number, class_name, coordinator_name) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $roomNumber, $className, $coordinatorName);
        $stmt->execute();
        echo "Record added successfully.";
    } elseif ($action === 'update') {
        $id = $_POST['id'];
        $roomNumber = $_POST['roomNumber'];
        $className = $_POST['className'];
        $coordinatorName = $_POST['coordinatorName'];

        $stmt = $conn->prepare("UPDATE rooms SET room_number = ?, class_name = ?, coordinator_name = ? WHERE id = ?");
        $stmt->bind_param("sssi", $roomNumber, $className, $coordinatorName, $id);
        $stmt->execute();
        echo "Record updated successfully.";
    } elseif ($action === 'delete') {
        // Handle multiple IDs for deletion
        $ids = json_decode($_POST['ids'], true); // Decode the JSON array of IDs
        if (!empty($ids) && is_array($ids)) {
            // Prepare the DELETE query with placeholders
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $conn->prepare("DELETE FROM rooms WHERE id IN ($placeholders)");

            // Bind parameters dynamically
            $stmt->bind_param(str_repeat('i', count($ids)), ...$ids);
            $stmt->execute();
            echo "Selected records deleted successfully.";
        } else {
            echo "No IDs provided for deletion.";
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query("SELECT * FROM rooms");
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    echo json_encode($rows);
}
?>
