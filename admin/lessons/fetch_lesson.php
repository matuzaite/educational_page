<?php
require '../../database/db.php';

header('Content-Type: application/json');

function handleError($message) {
    echo json_encode(["status" => "error", "message" => $message]);
    exit; 
}

// error handling for the database connection
if (!$conn) {
    handleError("Database connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        $stmt = $conn->prepare("SELECT title, description, link FROM lessons WHERE id = ?");
        if (!$stmt) {
            handleError("Failed to prepare statement: " . $conn->error);
        }
        $stmt->execute([$id]);
        $lesson = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($lesson) {
            echo json_encode(["status" => "success", "lesson" => $lesson]);
        } else {
            handleError("Lesson not found.");
        }
    } catch (Exception $e) {
        handleError("An error occurred: " . $e->getMessage());
    }
} else {
    handleError("No lesson ID provided.");
}
?>
