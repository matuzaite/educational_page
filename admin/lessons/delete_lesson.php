<?php
require '../../database/db.php';

if (isset($_POST['lessonId'])) {
    $lessonId = intval($_POST['lessonId']); 

    // prepare the SQL statement for deletion
    $stmt = $conn->prepare("DELETE FROM lessons WHERE id = ?");
    
    if ($stmt->execute([$lessonId])) {
        echo json_encode(["status" => "success", "message" => "Lesson deleted successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error deleting lesson: " . $stmt->errorInfo()[2]]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "No lesson ID provided."]);
}

$conn = null; // close the DB connection
?>
