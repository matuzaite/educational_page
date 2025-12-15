<?php

require '../../database/db.php'; 

header('Content-Type: application/json');
$response = ['status' => 'error'];

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $questionId = $_GET['id'];

    try {
        // prepare query to fetch the question
        $stmt = $conn->prepare("SELECT id, questionText, optionA, optionB, optionC, optionD, correctAnswer FROM questions WHERE id = ?");
        $stmt->execute([$questionId]);

        // check if the question exists
        $question = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($question) {
            $response['status'] = 'success';
            $response['question'] = $question;
        } else {
            $response['message'] = 'Question not found';
        }
    } catch (PDOException $e) {
        $response['message'] = 'Database error: ' . $e->getMessage();
    }
} else {
    $response['message'] = 'Invalid or missing question ID';
}

echo json_encode($response);
?>
