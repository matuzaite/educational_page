<?php
require '../../database/db.php'; 

header('Content-Type: application/json'); 
$response = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lessonId = $_POST['lessonSelect']; 
    $title = $_POST['title'];
    $description = $_POST['description'];
    $link = $_POST['link'];

    // update the lesson in the database
    $stmt = $conn->prepare("UPDATE lessons SET title = ?, description = ?, link = ? WHERE id = ?");
    $stmt->execute([$title, $description, $link, $lessonId]);

    if ($stmt->rowCount() > 0) {
        $response['status'] = 'success';
        $response['message'] = 'Lesson updated successfully.';
    } else {
        $response['status'] = 'error';
        $response['message'] = 'No changes made or error during update.';
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method.';
}

echo json_encode($response); // return JSON response
?>
