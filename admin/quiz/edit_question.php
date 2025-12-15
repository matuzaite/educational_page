<?php
require '../../database/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // sanitizing
    $questionId = $_POST['questionId'];
    $questionText = $_POST['questionText'];
    $optionA = $_POST['optionA'];
    $optionB = $_POST['optionB'];
    $optionC = $_POST['optionC'];
    $optionD = $_POST['optionD'];
    $correctAnswer = $_POST['correctAnswer'];

    // check if any required data is missing
    if (empty($questionId) || empty($questionText) || empty($optionA) || empty($optionB) || empty($optionC) || empty($optionD) || empty($correctAnswer)) {
        // send an error response
        echo json_encode(['status' => 'error', 'message' => 'Missing data']);
        exit;
    }

    try {
        // prepare the SQL statement to update the question in the database
        $sql = "UPDATE questions SET questionText = :questionText, optionA = :optionA, optionB = :optionB, optionC = :optionC, optionD = :optionD, correctAnswer = :correctAnswer WHERE id = :id";
        $stmt = $conn->prepare($sql);

        // bind the parameters
        $stmt->bindParam(':questionText', $questionText);
        $stmt->bindParam(':optionA', $optionA);
        $stmt->bindParam(':optionB', $optionB);
        $stmt->bindParam(':optionC', $optionC);
        $stmt->bindParam(':optionD', $optionD);
        $stmt->bindParam(':correctAnswer', $correctAnswer);
        $stmt->bindParam(':id', $questionId);

        // execute the statement
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Question updated successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update question']);
        }
    } catch (PDOException $e) {
        // catch any database connection or query errors
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    // handle the case if the request is not POST
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>
