<?php
require '../../database/db.php'; //

header('Content-Type: application/json');
$response = [];

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Get the raw POST data
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data['questionId'])) {
        $questionId = $data['questionId'];

        try {
            // preparing the DELETE statement
            $stmt = $conn->prepare("DELETE FROM questions WHERE id = ?");
            if ($stmt->execute([$questionId])) {
                $response['status'] = 'success';
                $response['message'] = "Question deleted successfully!";
            } else {
                $response['status'] = 'error';
                $response['message'] = "Error deleting question.";
            }
        } catch (PDOException $e) {
            $response['status'] = 'error';
            $response['message'] = "Database error: " . $e->getMessage();
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = "Missing question ID.";
    }
} else {
    $response['status'] = 'error';
    $response['message'] = "Invalid request method.";
}

// returning the JSON response
echo json_encode($response);
?>
